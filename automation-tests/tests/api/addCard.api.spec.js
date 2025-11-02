// tests/api/addCard.api.spec.js
const { test, expect } = require('@playwright/test');
const { cookieHeaderFromAuthJson } = require('./_helpers');

test('Add new card (form submit)', async ({ playwright }) => {
  const cookieHeader = cookieHeaderFromAuthJson();
  const req = await playwright.request.newContext({
    baseURL: 'http://ezycardtool/',
    extraHTTPHeaders: { 'Cookie': cookieHeader }
  });

  // CHANGE postPath and form fields to match your controller
  const postPath = '/Card/Create';

  const res = await req.post(postPath, {
    form: {
      title: 'Automation Card - Test',
      description: 'Created by Playwright API test',
      phone: '9999999999',
      email: 'project-wa@imaginewebtech.com'
    }
  });

  expect([200, 302]).toContain(res.status());
  const body = await res.text();
  expect(body.length).toBeGreaterThan(10);
  await req.dispose();
});
