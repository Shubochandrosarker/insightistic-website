import { expect, test } from "@playwright/test";
import fs from "node:fs";
import path from "node:path";

/** Date-neutral promotion with persistent dismissal. */
const PARTIAL = fs.readFileSync(
  path.resolve("insightistic-marketing/template-parts/global/promo-bar.php"),
  "utf8",
);
const SCRIPT = path.resolve("insightistic-marketing/assets/js/promo-bar.js");
const ORIGIN = "https://insightistic.test";
const CSS = fs.readFileSync(
  path.resolve("insightistic-marketing/assets/css/promo-bar.css"),
  "utf8",
);

/** The partial is PHP; strip the tags down to the markup the browser receives. */
function barMarkup(): string {
  return `<!doctype html>
  <html><head><style>${CSS}</style></head><body>
    <div id="ins-promo-bar" class="ins-promo-bar" hidden role="region">
      <div class="ins-promo-bar__inner">
        <span class="ins-promo-bar__badge">LIFETIME DEAL</span>
        <a class="ins-promo-bar__cta" href="https://appsumo.com/">Get the Lifetime Deal</a>
        <button type="button" class="ins-promo-bar__close" data-promo-dismiss aria-label="Dismiss">×</button>
      </div>
    </div>
  </body></html>`;
}

/** localStorage shim is unnecessary now that we serve a real origin. */
async function primeVisitedAt(page: import("@playwright/test").Page, seenAt: number | null, dismissed = false) {
  await page.addInitScript(
    ([seen, wasDismissed]) => {
      if (seen !== null) window.localStorage.setItem("ins_promo_first_seen", String(seen));
      if (wasDismissed) window.localStorage.setItem("ins_promo_dismissed", "1");
    },
    [seenAt, dismissed],
  );

  // Serve a real https origin: localStorage is unavailable on about:blank,
  // and the bar's whole memory (first sight, dismissal) depends on it.
  await page.route(`${ORIGIN}/**`, (route) =>
    route.fulfill({ status: 200, contentType: "text/html", body: barMarkup() }),
  );

  await page.goto(`${ORIGIN}/`);
  await page.addScriptTag({ path: SCRIPT });
}

test("the offer remains usable without a visitor deadline", async ({ page }) => {
  await primeVisitedAt(page, null);
  await expect(page.locator("#ins-promo-bar")).toBeVisible();
  await expect(page.locator(".ins-promo-bar__cta")).toBeVisible();
  expect(PARTIAL).not.toContain("data-promo-countdown");
  expect(await page.evaluate(() => localStorage.getItem("ins_promo_first_seen"))).toBeNull();
});

test("dismissing hides the bar and is remembered", async ({ page }) => {
  await primeVisitedAt(page, Date.now());
  await page.setContent(barMarkup());
  await page.addScriptTag({ path: SCRIPT });

  await page.locator("[data-promo-dismiss]").click();

  await expect(page.locator("#ins-promo-bar")).toBeHidden();

  const stored = await page.evaluate(() => (window as any).localStorage.getItem("ins_promo_dismissed"));
  expect(stored).toBe("1");
});

test("a returning visitor who dismissed never sees the bar again", async ({ page }) => {
  await primeVisitedAt(page, Date.now(), true);
  await page.setContent(barMarkup());
  await page.addScriptTag({ path: SCRIPT });

  await expect(page.locator("#ins-promo-bar")).toBeHidden();
});

test("the partial carries the website tracking slug and the offer copy", async () => {
  expect(PARTIAL).toContain("insightistic_promo_url");
  expect(PARTIAL).toContain("LIFETIME DEAL");
  expect(PARTIAL).toContain("Explore current Insightistic lifetime offers");
  expect(PARTIAL).toContain("Get the Lifetime Deal");

  const helpers = fs.readFileSync(
    path.resolve("insightistic-marketing/inc/helpers.php"),
    "utf8",
  );
  // The product slug base; each platform appends its own token from the map.
  expect(helpers).toContain("insightistic-ai-business-intelligence");
  // Confirmed against the official AppSumo embed snippet (2026-11-25): the deal
  // lives under /pl/, not /products/.
  expect(helpers).toContain("https://appsumo.com/pl/");
});

test("the per-platform link map carries all thirteen tokens", async () => {
  const helpers = fs.readFileSync(
    path.resolve("insightistic-marketing/inc/helpers.php"),
    "utf8",
  );

  const tokens: [string, string][] = [
    ["custom", "at3l106SYo"],
    ["w", "-w"],
    ["ld", "-ld"],
    ["x", "-x"],
    ["ne", "-ne"],
    ["yo", "-yo"],
    ["ti", "-ti"],
    ["in", "-in"],
    ["po", "-po"],
    ["bl", "-bl"],
    ["rd", "-rd"],
    ["qr", "-qr"],
    ["me", "-me"],
  ];

  for (const [platform, token] of tokens) {
    expect(helpers, `missing platform ${platform}`).toContain(`'${platform}'`);
    expect(helpers, `missing token ${token}`).toContain(`'${token}'`);
  }

  // The helper takes a platform and defaults to the website slug.
  expect(helpers).toContain("function insightistic_promo_url( string $platform = 'w' ): string");
});

test("the bar respects prefers-reduced-motion", async () => {
  expect(CSS).toContain("prefers-reduced-motion: reduce");
});
