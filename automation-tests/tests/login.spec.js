const { test, expect } = require('@playwright/test');

test('Open Home Page', async ({ page }) => {
  await page.goto('/');
});
