// tests/api/login.api.spec.js
const { test, expect } = require('@playwright/test');
const { cookieHeaderFromAuthJson } = require('./_helpers');

test('verify authenticated session (using auth.json)', async ({ playwright }) => {
  const cookieHeader = cookieHeaderFromAuthJson();
  const req = await playwright.request.newContext({
    baseURL: 'http://ezycardtool/',
    extraHTTPHeaders: { 'Cookie': cookieHeader }
  });

  const res = await req.get('/Dashboard', { failOnStatusCode: false });
  expect([200, 302]).toContain(res.status());
  const text = await res.text();
  expect(text.toLowerCase().slice(0,200)).toBeTruthy(); // quick sanity
  await req.dispose();
});
