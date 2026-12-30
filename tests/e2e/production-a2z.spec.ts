import { expect, test } from "@playwright/test";
import crawlRoutes from "../fixtures/production-crawl-routes.json";

const base = (process.env.MARKETING_V4_PRODUCTION_URL || "https://www.insightistic.com").replace(/\/$/, "");
const routes = crawlRoutes as Array<{ path: string; status: number }>;

test.describe.configure({ timeout: 600_000 });

test("every crawled public route responds and fits desktop and mobile", async ({ page }) => {
  page.setDefaultNavigationTimeout(20_000);
  const failures: string[] = [];
  for (const viewport of [
    { width: 1440, height: 1000, name: "desktop" },
    { width: 390, height: 844, name: "mobile" },
  ]) {
    await page.setViewportSize({ width: viewport.width, height: viewport.height });
    for (const route of routes) {
      await test.step(`${viewport.name} ${route.path}`, async () => {
        const response = await page.goto(`${base}${route.path}`, { waitUntil: "domcontentloaded" });
        if (response?.status() !== route.status) {
          failures.push(`${viewport.name} ${route.path}: expected HTTP ${route.status}, received ${response?.status() ?? "no response"}`);
        }
        if (route.status !== 200) return;

        const layout = await page.evaluate(() => ({
          title: document.title.trim(),
          h1Count: [...document.querySelectorAll("h1")].filter((node) => node.getClientRects().length > 0).length,
          footerCount: document.querySelectorAll("footer").length,
          imagesMissingAlt: [...document.querySelectorAll("img:not([alt])")].filter((node) => node.getClientRects().length > 0).length,
          documentWidth: document.documentElement.scrollWidth,
          viewportWidth: window.innerWidth,
          visibleText: document.body.innerText,
          seoMeta: [
            'meta[name="description"]',
            'link[rel="canonical"]',
            'meta[property="og:title"]',
            'meta[property="og:description"]',
            'meta[property="og:image"]',
            'meta[property="og:image:alt"]',
            'meta[name="twitter:card"]',
            'meta[name="twitter:title"]',
            'meta[name="twitter:description"]',
            'meta[name="twitter:image"]',
            'meta[name="twitter:image:alt"]',
          ].map((selector) => ({ selector, count: document.querySelectorAll(selector).length })),
          jsonLdCount: document.querySelectorAll('script[type="application/ld+json"]').length,
        }));
        if (!layout.title) failures.push(`${viewport.name} ${route.path}: empty document title`);
        for (const item of layout.seoMeta) {
          if (item.count !== 1) failures.push(viewport.name + " " + route.path + ": expected one " + item.selector + ", found " + item.count);
        }
        if (layout.jsonLdCount < 1) failures.push(viewport.name + " " + route.path + ": structured data graph missing");
        if (layout.h1Count !== 1) failures.push(`${viewport.name} ${route.path}: expected one visible page H1, found ${layout.h1Count}`);
        if (layout.footerCount < 1) failures.push(`${viewport.name} ${route.path}: shared footer missing`);
        if (layout.imagesMissingAlt > 0) failures.push(`${viewport.name} ${route.path}: ${layout.imagesMissingAlt} visible images have no alt attribute`);
        if (layout.documentWidth > layout.viewportWidth + 1) failures.push(`${viewport.name} ${route.path}: horizontal overflow ${layout.documentWidth}px > ${layout.viewportWidth}px`);
        if (/body\.insx-theme|@media\s*\(|\.insx-a-(?:card|grid|band)\s*\{/i.test(layout.visibleText)) failures.push(`${viewport.name} ${route.path}: stylesheet text leaked into the page`);

        await page.evaluate(async () => {
          const step = Math.max(240, Math.floor(window.innerHeight * 0.75));
          const limit = document.documentElement.scrollHeight;
          for (let y = 0; y <= limit; y += step) {
            window.scrollTo(0, y);
            await new Promise<void>((resolve) => requestAnimationFrame(() => requestAnimationFrame(() => resolve())));
          }
          await new Promise((resolve) => window.setTimeout(resolve, 100));
          window.scrollTo(0, 0);
        });
        await page.waitForFunction(() => [...document.querySelectorAll(".ins-reveal")]
          .every((element) => Number.parseFloat(getComputedStyle(element).opacity) >= 0.95), null, { timeout: 3_000 });
        const unrevealed = await page.locator(".ins-reveal").evaluateAll((elements) => elements
          .filter((element) => element.getClientRects().length > 0 && Number.parseFloat(getComputedStyle(element).opacity) < 0.95)
          .map((element) => element.textContent?.trim().replace(/\s+/g, " ").slice(0, 70) || element.className));
        if (unrevealed.length) failures.push(`${viewport.name} ${route.path}: ${unrevealed.length} scroll-reveal sections remain hidden`);
      });
    }
  }
  expect(failures, `Public route audit failures (${failures.length})\n${failures.join("\n")}`).toEqual([]);
});

test("about and contact pages render the repaired templates", async ({ page }) => {
  await page.setViewportSize({ width: 1440, height: 1000 });
  await page.goto(`${base}/about/`, { waitUntil: "domcontentloaded" });
  await expect(page.locator("main.ins-about h1")).toHaveCount(1);
  await expect(page.locator("main.ins-about")).toContainText("A clearer view of the whole business");
  await expect(page.locator("main.ins-about")).not.toContainText(/body\.insx-theme|@media\s*\(/i);

  await page.goto(`${base}/contact/`, { waitUntil: "domcontentloaded" });
  await expect(page.locator("main.ins-contact .wpistic-formistic-form")).toHaveCount(1);
  await expect(page.locator("main.ins-contact form")).toHaveCount(1);
  await expect(page.locator("main.ins-contact")).not.toContainText(/body\.insx-theme|@media\s*\(/i);
  await expect(page.locator("main.ins-contact .wpistic-formistic-form")).toBeVisible();
});

test("core pages publish one consistent SEO graph and approved discovery policy", async ({ page, request }) => {
  const pages: Array<[string, RegExp]> = [
    ["/", /AI Business Intelligence for Teams/i],
    ["/about/", /About Insightistic/i],
    ["/contact/", /Contact Insightistic/i],
    ["/features/", /Insightistic Features/i],
    ["/agency/", /Client Analytics/i],
    ["/integrations/", /Business Integrations/i],
    ["/pricing/", /Insightistic Pricing/i],
    ["/woocommerce-analytics/", /WooCommerce Revenue & Order Analytics \| Insightistic/i],
  ];

  for (const [route, title] of pages) {
    await page.goto(`${base}${route}`, { waitUntil: "domcontentloaded" });
    await expect(page).toHaveTitle(title);
    await expect(page.locator('meta[name="description"]')).toHaveCount(1);
    await expect(page.locator('link[rel="canonical"]')).toHaveCount(1);
    await expect(page.locator('meta[property="og:title"]')).toHaveCount(1);
    await expect(page.locator('meta[property="og:description"]')).toHaveCount(1);
    await expect(page.locator('meta[property="og:image:alt"]')).toHaveAttribute("content", /business analytics/i);
    await expect(page.locator('meta[name="twitter:description"]')).toHaveCount(1);
    const imageUrl = await page.locator('meta[property="og:image"]').getAttribute("content");
    expect(imageUrl).toContain("insightistic-share-v4-2026-12-28.png");
    expect((await request.get(imageUrl!)).status()).toBe(200);
    const graph = (await page.locator('script[type="application/ld+json"]').allTextContents()).join("\n");
    expect(graph).toContain("Organization");
    expect(graph).toContain("WebPage");
  }

  const robots = await request.get(`${base}/robots.txt`);
  expect(robots.status()).toBe(200);
  const policy = await robots.text();
  expect(policy.match(/^Content-Signal:/gim) || []).toHaveLength(1);
  expect(policy).toContain("Content-Signal: search=yes, ai-train=yes, ai-input=yes");
  expect(policy).toContain("Sitemap: https://www.insightistic.com/sitemap.xml");

  const sitemap = await request.get(`${base}/sitemap.xml`);
  expect(sitemap.status()).toBe(200);
  expect(await sitemap.text()).toContain("https://www.insightistic.com/");
});

