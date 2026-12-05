import { expect, test } from "@playwright/test";

const base = process.env.EDITORIAL_FIXTURE_URL;
test.skip(!base, "Set EDITORIAL_FIXTURE_URL to the disposable WordPress fixture.");

test.beforeEach(async ({ page }) => {
  const origin = new URL(base!).origin;
  await page.route("**/*", (route) =>
    new URL(route.request().url()).origin === origin ? route.continue() : route.abort()
  );
});

for (const viewport of [{ width: 390, height: 844 }, { width: 1440, height: 1000 }]) {
  test("article layout, anchors, disclosures, and metadata at " + viewport.width, async ({ page }) => {
    await page.setViewportSize(viewport);
    await page.emulateMedia({ reducedMotion: "reduce" });
    const response = await page.goto(base + "/editorial-fixture/");
    expect(response?.status()).toBe(200);
    await expect(page.locator("main h1")).toHaveCount(1);
    const breadcrumbs = page.getByRole("navigation", { name: "Breadcrumb" });
    await expect(breadcrumbs.getByRole("link", { name: "Blog" })).toHaveAttribute("href", base + "/blog/");
    await expect(breadcrumbs.locator('[aria-current="page"]')).toHaveText("An editorial article with affiliate and product choices");
    const canonical = page.locator('head link[rel="canonical"]');
    await expect(canonical).toHaveCount(1);
    await expect(canonical).toHaveAttribute("href", base + "/editorial-fixture/");
    const contents = page.getByRole("navigation", { name: "Article contents" });
    await expect(contents.getByRole("link", { name: "A & B" })).toHaveAttribute("href", "#existing-anchor");
    const repeated = contents.getByRole("link", { name: "Repeat", exact: true });
    await expect(repeated.nth(0)).toHaveAttribute("href", "#section-repeat-2");
    await expect(repeated.nth(1)).toHaveAttribute("href", "#section-repeat-3");
    await expect(contents.getByRole("link", { name: "Do not include me" })).toHaveCount(0);
    await contents.getByRole("link", { name: "Guía en español" }).click();
    await expect.poll(() => new URL(page.url()).hash).toBe("#espa%C3%B1ol");
    await expect(page.locator("#español")).toBeInViewport();
    const toc = page.locator("summary");
    await toc.focus();
    await page.keyboard.press("Enter");
    await expect(contents).not.toBeVisible();
    expect(await page.locator("html").evaluate((root) => getComputedStyle(root).scrollBehavior)).toBe("auto");
    await expect(page.getByRole("navigation", { name: "Article topics" }).getByRole("link", { name: "Reconciliation" })).toBeVisible();
    const aside = page.getByRole("complementary", { name: "Tools for this topic" });
    await expect(aside.getByText("We may earn a commission", { exact: false })).toBeVisible();
    const sponsor = aside.getByRole("link", { name: "Fixture Host" });
    await expect(sponsor).toHaveAttribute("href", "https://affiliate.example.test/visit?source=blog&currency=EUR");
    await expect(sponsor).toHaveAttribute("rel", /sponsored/);
    await expect(aside.getByRole("link", { name: "Appistic" })).toHaveAttribute("href", "https://appistic.com/");
    await expect(aside.getByText("Bad destination")).toHaveCount(0);
    expect(await page.locator("html").evaluate((root) => root.scrollWidth <= root.clientWidth)).toBe(true);
  });
}

test("companion routes, empty/restricted articles, and 404 metadata", async ({ page }) => {
  for (const [path, title] of [["/blog/", "Blog"], ["/knowledgebase/", "Knowledgebase"]]) {
    const response = await page.goto(base + path);
    expect(response?.status()).toBe(200);
    await expect(page.getByRole("heading", { name: title, level: 1 })).toHaveCount(1);
    await expect(page.locator('head link[rel="canonical"]')).toHaveAttribute("href", base + path);
    if (path === "/blog/") {
      await expect(page.getByRole("link", { name: "An editorial article with affiliate and product choices" }).first()).toBeVisible();
    } else {
      await expect(page.getByRole("heading", { name: "Connect WordPress and WooCommerce" })).toBeVisible();
    }
  }
  await page.goto(base + "/editorial-no-affiliate/");
  await expect(page.getByRole("complementary", { name: "Tools for this topic" })).toHaveCount(0);
  await expect(page.getByRole("navigation", { name: "Article contents" })).toHaveCount(0);
  await page.goto(base + "/editorial-private/");
  await expect(page.getByText("Restricted secret section")).toHaveCount(0);
  await expect(page.getByText("Private article intro")).toHaveCount(0);
  await expect(page.getByRole("complementary", { name: "Tools for this topic" })).toHaveCount(0);
  const notFound = await page.goto(base + "/editorial-unknown-route/");
  expect(notFound?.status()).toBe(404);
  await expect(page.locator('head link[rel="canonical"]')).toHaveCount(0);
});
