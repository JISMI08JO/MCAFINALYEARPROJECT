// tests/api/qr.api.spec.js
const { test, expect } = require('@playwright/test');
const { cookieHeaderFromAuthJson } = require('./_helpers');

test('Generate QR for card', async ({ playwright }) => {
  const cookieHeader = cookieHeaderFromAuthJson();
  const req = await playwright.request.newContext({
    baseURL: 'http://ezycardtool/',
    extraHTTPHeaders: { 'Cookie': cookieHeader }
  });

  const cardId = 123;
  const res = await req.post(`/Card/GenerateQR/${cardId}`, { form: {} });
  expect([200, 201]).toContain(res.status());
  const txt = await res.text();
  expect(txt.length).toBeGreaterThan(5);
  await req.dispose();
});
