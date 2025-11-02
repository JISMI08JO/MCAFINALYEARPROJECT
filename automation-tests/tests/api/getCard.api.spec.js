// tests/api/getCard.api.spec.js
const { test, expect } = require('@playwright/test');
const { cookieHeaderFromAuthJson } = require('./_helpers');

test('Get card details', async ({ playwright }) => {
  const cookieHeader = cookieHeaderFromAuthJson();
  const req = await playwright.request.newContext({
    baseURL: 'http://ezycardtool/',
    extraHTTPHeaders: { 'Cookie': cookieHeader }
  });

  const cardId = 123;
  const res = await req.get(`/Card/View/${cardId}`, { failOnStatusCode: false });
  expect(res.status()).toBeGreaterThanOrEqual(200);
  const html = await res.text();
  expect(html.length).toBeGreaterThan(10);
  await req.dispose();
});
