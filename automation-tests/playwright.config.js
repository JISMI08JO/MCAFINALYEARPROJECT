// @ts-check
const { defineConfig } = require('@playwright/test');

module.exports = defineConfig({
  testDir: './tests',
  timeout: 30 * 1000, // 30 seconds
  use: {
    baseURL: 'http://ezycardtool/',
    headless: false, // set true if you want to run without seeing browser
    viewport: { width: 1280, height: 720 },
    ignoreHTTPSErrors: true,
    video: 'on-first-retry',
    reporter: [
  ['list'],
  ['allure-playwright']
],

  },
});
