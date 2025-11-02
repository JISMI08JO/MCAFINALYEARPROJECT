// tests/api/editCard.api.spec.js
const { test, expect } = require('@playwright/test');
const { cookieHeaderFromAuthJson } = require('./_helpers');

test('Edit card', async ({ playwright }) => {
  const cookieHeader = cookieHeaderFromAuthJson();
  const req = await playwright.request.newContext({
    baseURL: 'http://ezycardtool/',
    extraHTTPHeaders: { 'Cookie': cookieHeader }
  });

  // Replace cardId with a real ID or create a card first
  const cardId = 123;
  const res = await req.post(`/Card/Edit/${cardId}`, {
    form: {
      title: 'Automation Card - Updated',
      phone: '8888888888'
    }
  });

  expect([200, 302]).toContain(res.status());
  const text = await res.text();
  expect(text.length).toBeGreaterThan(5);
  await req.dispose();
});
