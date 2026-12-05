import { expect, test } from "@playwright/test";

const base = process.env.CONTACT_STUDIO_FIXTURE_URL;
test.skip(!base, "Set CONTACT_STUDIO_FIXTURE_URL to an isolated staging-only WordPress URL.");

test.beforeEach(async ({ page }) => {
  const allowed = new URL(base!).origin;
  await page.route("**/*", route =>
    new URL(route.request().url()).origin === allowed ? route.continue() : route.abort(),
  );
});

test("staging Contact stays local and validates the real form at mobile width", async ({ page }) => {
  await page.setViewportSize({ width: 390, height: 844 });
  await page.emulateMedia({ reducedMotion: "reduce" });
  const response = await page.goto(base + "/contact/");
  expect(response?.status()).toBe(200);
  expect(response?.headers()["x-robots-tag"]).toContain("noindex");
  expect(new URL(page.url()).origin).toBe(new URL(base!).origin);
  await expect(page.locator("main h1")).toHaveCount(1);
  await expect(page.getByRole("heading", { name: /let’s talk about your business/i })).toBeVisible();
  await expect(page.locator('head link[rel="canonical"]')).toHaveAttribute("href", base + "/contact/");
  await expect(page.getByRole("link", { name: "Back to Insightistic home" })).toHaveAttribute("href", base + "/");
  await expect(page.getByRole("link", { name: /Open the Knowledgebase/ })).toHaveAttribute("href", base + "/knowledgebase/");
  expect(await page.locator(".ins-contact-studio__orb").evaluate(x => getComputedStyle(x).animationName)).toBe("none");
  expect(await page.locator("html").evaluate(x => x.scrollWidth <= x.clientWidth)).toBe(true);
  const form = page.locator("form[data-ins-contact-preview]");
  const button = form.getByRole("button", { name: "Validate preview message" });
  await button.click();
  await expect(form.locator(":invalid").first()).toBeVisible();
  await page.getByRole("link", { name: /Sales & partnerships/ }).click();
  await expect(form.getByRole("combobox")).toHaveValue("sales");
  await form.getByLabel("Your name").fill("Staging Reviewer");
  await form.getByLabel("Email").fill("reviewer@example.test");
  await form.getByLabel("Your message").fill("Testing that the staged contact form validates without sending.");
  const received = page.waitForResponse(x => x.url() === base+"/wp-admin/admin-post.php" && x.request().method() === "POST");
  await button.click();
  const submitted = await received;
  expect(submitted.status()).toBe(200);
  expect(await submitted.json()).toEqual({success:true,data:{message:"Preview validated. Nothing was sent or saved."}});
  await expect(form.getByRole("status")).toHaveText("Preview validated. Nothing was sent or saved.");
  expect(new URL(page.url()).pathname).toBe("/contact/");
});

test("preview endpoint rejects forged requests and bad topic without recording anything", async ({page,request}) => {
  const invalid = await request.post(base + "/wp-admin/admin-post.php", { form: { action:"insightistic_contact_preview" } });
  expect(invalid.status()).toBe(403);
  await page.goto(base + "/contact/");
  const nonce = await page.locator("input[name=preview_nonce]").inputValue();
  const malformed = await request.post(base + "/wp-admin/admin-post.php", { form:{action:"insightistic_contact_preview",preview_nonce:nonce,name:"Staging Reviewer",email:"bad",topic:"unknown",message:"tiny"} });
  expect(malformed.status()).toBe(422);
  expect((await malformed.json()).data.fields).toEqual(["email","topic","message"]);
});
