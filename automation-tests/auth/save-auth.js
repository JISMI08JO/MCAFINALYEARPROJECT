// auth/save-auth.js
require('dotenv').config();
const { chromium } = require('playwright');

(async () => {
  const USERNAME = process.env.CI4_USERNAME;
  const PASSWORD = process.env.CI4_PASSWORD;
  const BASE = process.env.BASE_URL || 'http://ezycardtool/';

  if (!USERNAME || !PASSWORD) {
    console.error('Please set CI4_USERNAME and CI4_PASSWORD in .env');
    process.exit(1);
  }

  const browser = await chromium.launch({ headless: false }); // visible while creating auth
  const context = await browser.newContext();
  const page = await context.newPage();

  console.log('Opening', BASE);
  await page.goto(BASE);

  // fill login form (uses inputs from your view)
  await page.fill('input[name="username"]', USERNAME);
  await page.fill('input[name="password"]', PASSWORD);

  // submit and wait for navigation or DOM change
  await Promise.all([
    page.click('button:has-text("Login")'),
    page.waitForNavigation({ waitUntil: 'networkidle', timeout: 10000 }).catch(() => null),
  ]);

  // If OTP appears on same page, try to detect and optionally fail gracefully:
  if (await page.locator('input[name="otp"]').count() > 0) {
    console.log('OTP input detected. You must handle OTP before saving auth state.');
    // Option 1: wait a bit for manual OTP entry in the visible browser (you can type it) 
    console.log('You have 30 seconds to enter OTP manually in the opened browser...');
    try { await page.waitForSelector('input[name="otp"]', { timeout: 30000 }); }
    catch(e){ console.log('Timeout waiting for manual OTP. Exiting.'); await browser.close(); process.exit(1); }
    // optional click verify if needed:
    await Promise.all([
      page.click('button:has-text("Verify")').catch(()=>null),
      page.waitForNavigation({ waitUntil: 'networkidle', timeout: 10000 }).catch(() => null),
    ]);
  }

  // Save storage state (cookies + localStorage)
  await context.storageState({ path: 'auth.json' });
  console.log('Saved auth.json — reuse this to run tests already authenticated.');

  await browser.close();
})();
