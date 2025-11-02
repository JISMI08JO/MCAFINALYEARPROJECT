// tests/api/deleteCard.api.spec.js
const { test, expect } = require('@playwright/test');
const { cookieHeaderFromAuthJson } = require('./_helpers');

test('Delete card', async ({ playwright }) => {
  const cookieHeader = cookieHeaderFromAuthJson();
  const req = await playwright.request.newContext({
    baseURL: 'http://ezycardtool/',
    extraHTTPHeaders: { 'Cookie': cookieHeader }
  });

  const cardId = 123;
  const res = await req.post(`/Card/Delete/${cardId}`, { form: { confirm: 1 } });
  expect([200, 302]).toContain(res.status());
  const text = await res.text();
  expect(text.length).toBeGreaterThan(5);
  await req.dispose();
});
