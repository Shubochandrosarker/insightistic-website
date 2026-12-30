import { expect, test } from "@playwright/test";

const base = (process.env.MARKETING_V4_PRODUCTION_URL || "https://www.insightistic.com").replace(/\/$/, "");
const plans = ["starter", "growth", "agency", "agency_pro"];

for (const viewport of [{ width: 1440, height: 1000 }, { width: 390, height: 844 }]) {
  test(`homepage pricing preserves selected plan and cadence (${viewport.width}px)`, async ({ page }) => {
    await page.setViewportSize(viewport);
    const response = await page.goto(base + "/#pricing", { waitUntil: "domcontentloaded" });
    expect(response?.status()).toBe(200);
    const prices = page.locator("#priceGrid .price-card");
    await expect(prices).toHaveCount(plans.length);
    const assertHrefs = async (yearly: boolean) => {
      for (const plan of plans) {
        const directCard = page.locator(`#priceGrid [data-plan="${plan}"]`);
        await expect(directCard.locator("a.btn")).toHaveAttribute("href", `https://app.insightistic.com/register?plan=${plan}${yearly ? "&interval=yearly" : ""}`);
        await expect(directCard.locator(".price-unit")).toHaveText(yearly ? "/yr" : "/mo");
      }
    };
    await assertHrefs(false);
    await page.locator('#pricing [data-billing-period="annual"]').click();
    await assertHrefs(true);
    await page.locator('#pricing [data-billing-period="monthly"]').click();
    await assertHrefs(false);
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(viewport.width + 1);
  });
}