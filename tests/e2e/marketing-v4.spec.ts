import { expect, test } from "@playwright/test";

const base = process.env.MARKETING_V4_FIXTURE_URL;
test.skip(!base, "Use an isolated WordPress fixture with the candidate and both campaign templates.");

test.beforeEach(async ({ page }) => {
  const origin = new URL(base!).origin;
  await page.route("**/*", (route) =>
    new URL(route.request().url()).origin === origin ? route.continue() : route.abort()
  );
});

const layouts = [
  { width: 320, height: 568 },
  { width: 390, height: 844 },
  { width: 1440, height: 900 },
];
const routes: Array<[string, number]> = [
  ["/", 200], ["/features/", 200], ["/integrations/", 200], ["/agency/", 200], ["/pricing/", 200],
  ["/ltd/", 200], ["/about/", 200], ["/contact/", 200], ["/knowledgebase/", 200], ["/blog/", 200],
  ["/editorial-fixture/", 200], ["/tag/reconciliation/", 200], ["/?s=editorial", 200],
  ["/privacy-policy/", 200], ["/editorial-general/", 200], ["/not-a-real-page-qa/", 404],
  ["/developers/", 200], ["/giveaway/", 200], ["/blackfriday/", 200],
];

for (const viewport of layouts) {
  test("marketing theme, content and fit at " + viewport.width, async ({ page }) => {
    await page.setViewportSize(viewport);
    await page.emulateMedia({ reducedMotion: "reduce" });
    const errors: string[] = [];
    page.on("pageerror", (error) => errors.push(error.message));
    for (const theme of ["paper", "ink"] as const) {
      await page.goto(base + "/features/");
      await page.evaluate((value) => localStorage.setItem("insightistic_v4_theme", value), theme);
      for (const [route, status] of routes) {
        await test.step(theme + " " + route, async () => {
          const response = await page.goto(base + route);
          expect(response?.status()).toBe(status);
          await expect(page.locator("html")).toHaveAttribute("data-theme", theme);
          await expect(page.locator("body")).toHaveCSS("background-color", theme === "paper" ? "rgb(241, 238, 230)" : "rgb(10, 18, 36)");
          await expect(page.getByRole("heading", { level: 1 }).first()).toBeVisible();
          await expect(page.getByRole("button", { name: /Display preferences|Toggle dark or light theme/ })).toBeVisible();
          await expect(page.locator("dialog[open]")).toHaveCount(0);
          if (route === "/agency/") {
            await expect(page.locator("main.ins-agency")).toBeVisible();
          }
          if (route === "/pricing/") {
            await expect(page.locator("main .ins-plan").first()).toBeVisible();
            const annual = page.locator('.ins-pricing-toggle button[data-period="yearly"]').first();
            const paidAmount = page.locator(".ins-plan__amount[data-yearly]").first();
            const yearly = await paidAmount.getAttribute("data-yearly");
            await annual.click();
            await expect(annual).toHaveAttribute("aria-pressed", "true");
            await expect(paidAmount).toHaveText(yearly!);
          }
          if (route === "/contact/") {
            await expect(page.locator("main.ins-contact .wpistic-formistic-form")).toHaveCount(1);
            await expect(page.locator("main.ins-contact")).not.toContainText("body.insx-theme");
            const directions = page.locator(".ins-contact .ins-panel-card p").first();
            await expect(directions).toHaveCSS("color", theme === "paper" ? "rgb(92, 102, 90)" : "rgb(166, 186, 215)");
            const form = page.locator(".wpistic-formistic-form").first();
            await expect(form).toBeVisible();
            await expect(form).toHaveAttribute("method", "post");
            await expect(form).toHaveAttribute("action", base + "/wp-admin/admin-post.php");
            await expect(form.locator('input[type="email"]')).toBeVisible();
            await expect(form.locator('button[type="submit"]')).toBeVisible();
          }
          if (route === "/about/") {
            await expect(page.locator("main.ins-about")).toContainText("A clearer view of the whole business");
            await expect(page.locator("main.ins-about")).not.toContainText(/body\.insx-theme|@media\s*\(/i);
            await expect(page.locator("main.ins-about h1")).toHaveCount(1);
          }
          if (route === "/blackfriday/") {
            await expect(page.locator("#measurement-preferences")).toContainText("Optional tracking");
            await expect(page.locator('link[rel="canonical"]')).toHaveAttribute("href", "https://www.insightistic.com/blackfriday/");
          }
          await expect(page.locator(".ins-v4-progress")).toBeHidden();
          await expect(page.locator("body")).not.toContainText(/Fatal error:|Warning: |Deprecated: /);
          const scrollWidth = await page.evaluate(() => ({
            document: document.documentElement.scrollWidth,
            viewport: window.innerWidth,
          }));
          expect(scrollWidth.document).toBeLessThanOrEqual(scrollWidth.viewport + 1);
        });
      }
    }
    expect(errors).toEqual([]);
  });

  test("dialog keyboard, system motion and cross-page preferences at " + viewport.width, async ({ page }) => {
    await page.setViewportSize(viewport);
    await page.emulateMedia({ reducedMotion: "reduce" });
    await page.goto(base + "/features/");
    const trigger = page.getByRole("button", { name: "Display preferences" });
    await trigger.focus();
    await page.keyboard.press("Enter");
    const dialog = page.getByRole("dialog", { name: "Display preferences" });
    const close = dialog.getByRole("button", { name: "Close display preferences" });
    await expect(close).toBeFocused();
    await expect(dialog).toHaveCSS("animation-name", "none");
    await expect(page.locator("html")).toHaveCSS("overflow", "hidden");
    for (let count = 0; count < 6; count++) {
      await page.keyboard.press("Tab");
      expect(await dialog.evaluate((element) => element.contains(document.activeElement) || document.activeElement === document.body)).toBe(true);
    }
    await dialog.getByRole("radio", { name: "Ink" }).check();
    await dialog.getByRole("checkbox", { name: "Reduce motion" }).check();
    await page.keyboard.press("Escape");
    await expect(dialog).toBeHidden();
    await expect(trigger).toBeFocused();
    await expect(page.locator("html")).toHaveCSS("scroll-behavior", "auto");

    await page.goto(base + "/developers/");
    await expect(page.locator("html")).toHaveAttribute("data-theme", "ink");
    await expect(page.locator("html")).toHaveAttribute("data-motion", "off");
    await trigger.click();
    await expect(dialog.getByRole("radio", { name: "Ink" })).toBeChecked();
    const box = await dialog.boundingBox();
    expect(box?.x).toBeGreaterThanOrEqual(0);
    expect(box!.x + box!.width).toBeLessThanOrEqual(viewport.width + 1);
    expect(box!.y + box!.height).toBeLessThanOrEqual(viewport.height + 1);
    await page.mouse.click(2, 2);
    await expect(dialog).toBeHidden();
    await expect(trigger).toBeFocused();
    await expect(page.getByRole("link", { name: "Open your workspace" })).toHaveAttribute("href", "https://app.insightistic.com/login");
    await expect(page.locator('link[rel="canonical"]')).toHaveAttribute("href", "https://www.insightistic.com/developers/");
  });
}

test("homepage and core product pages publish one complete SEO graph", async ({ page, request }) => {
  test.skip(!base, "Use an isolated WordPress fixture with the candidate SEO layer.");
  const pagesToCheck: Array<[string, string]> = [
    ["/", "AI Business Intelligence for Teams"],
    ["/about/", "About Insightistic"],
    ["/contact/", "Contact Insightistic"],
    ["/features/", "Insightistic Features"],
    ["/agency/", "Client Analytics"],
    ["/integrations/", "Business Integrations"],
  ];

  for (const [route, expectedTitle] of pagesToCheck) {
    await page.goto(new URL(route, base!).toString());
    await expect(page).toHaveTitle(new RegExp(expectedTitle, "i"));
    await expect(page.locator('meta[name="description"]')).toHaveCount(1);
    await expect(page.locator('link[rel="canonical"]')).toHaveCount(1);
    await expect(page.locator('meta[property="og:title"]')).toHaveCount(1);
    await expect(page.locator('meta[property="og:description"]')).toHaveCount(1);
    await expect(page.locator('meta[name="twitter:description"]')).toHaveCount(1);
    await expect(page.locator('meta[property="og:image:alt"]')).toHaveAttribute("content", /business analytics/i);
    const imageUrl = await page.locator('meta[property="og:image"]').getAttribute("content");
    expect(imageUrl).toContain("insightistic-share-v4-2026-12-28.png");
    expect((await request.get(imageUrl!)).status()).toBe(200);
    const jsonLd = await page.locator('script[type="application/ld+json"]').allTextContents();
    expect(jsonLd.join("\n")).toContain("Organization");
    expect(jsonLd.join("\n")).toContain("WebPage");
  }

  const robots = await request.get(new URL("/robots.txt", base).toString());
  expect(robots.status()).toBe(200);
  const policy = await robots.text();
    expect(policy.match(/^Content-Signal:/gim) || []).toHaveLength(1);
  expect(policy).toContain("Content-Signal: search=yes, ai-train=yes, ai-input=yes");
  expect(policy).toContain("Sitemap: https://www.insightistic.com/sitemap.xml");
});

