// tests/api/analytics.api.spec.js
const { test, expect } = require('@playwright/test');
const { cookieHeaderFromAuthJson } = require('./_helpers');

test('Get analytics count', async ({ playwright }) => {
  const cookieHeader = cookieHeaderFromAuthJson();
  const req = await playwright.request.newContext({
    baseURL: 'http://ezycardtool/',
    extraHTTPHeaders: { 'Cookie': cookieHeader }
  });

  const cardId = 123;
  const res = await req.get(`/Card/Analytics/${cardId}`, { failOnStatusCode: false });
  expect(res.status()).toBeGreaterThanOrEqual(200);
  const body = await res.text();
  expect(body.length).toBeGreaterThan(5);
  await req.dispose();
});
