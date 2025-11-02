// tests/secure/dashboard.spec.js
const { test, expect } = require('@playwright/test');

test.use({ storageState: 'auth.json' }); // reuse auth state saved by auth/save-auth.js

test('dashboard opens for authenticated user', async ({ page }) => {
  // navigate to a page that requires auth
  await page.goto('/Dashboard'); // adjust if your path is different
  // attempt to verify we are on dashboard - change selector to match your UI
  // Try URL-based assertion first
  try {
    await expect(page).toHaveURL(/dashboard|Dashboard|\/Dashboard/i, { timeout: 5000 });
  } catch {
    // fallback: assert a dashboard text or some element
    await expect(page.locator('text=Dashboard').first()).toBeVisible({ timeout: 5000 });
  }
});
