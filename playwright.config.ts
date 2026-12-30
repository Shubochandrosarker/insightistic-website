import { defineConfig, devices } from "@playwright/test";

const channel = process.env.MARKETING_V4_USE_EDGE === "1" ? "msedge" : undefined;

export default defineConfig({
  testDir: "./tests/e2e",
  fullyParallel: false,
  retries: 0,
  reporter: "line",
  projects: [
    {
      name: "mobile-chromium",
      use: {
        ...devices["Pixel 7"],
        channel,
      },
    },
  ],
});

