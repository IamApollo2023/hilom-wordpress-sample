// Submits the booking form twice: once as a person, once as a bot (honeypot filled).
import { createRequire } from 'node:module';
const require = createRequire(import.meta.url);
const { chromium } = require(process.env.PLAYWRIGHT_PATH || 'playwright');
const base = process.argv[2] || 'http://localhost:4450';
const browser = await chromium.launch({ channel: 'chrome' });
const ctx = await browser.newContext();
await ctx.addCookies([{ name: 'playground_auto_login_already_happened', value: '1', url: base }]);
const page = await ctx.newPage();
async function submit(bot) {
  await page.goto(base + '/book/?service=Sound%20bath', { waitUntil: 'networkidle' });
  const pre = await page.inputValue('#hilom-service');
  await page.fill('#hilom-name', 'Test Guest');
  await page.fill('#hilom-email', 'guest@example.com');
  await page.fill('#hilom-date', '2026-12-20');
  if (bot) await page.evaluate(() => { const f = document.querySelector('input[name="hilom-website"]'); if (f) f.value = 'http://spam.example'; });
  await page.click('.wpcf7-submit');
  await page.waitForSelector('.wpcf7-response-output:not(:empty)', { timeout: 15000 });
  const msg = await page.textContent('.wpcf7-response-output');
  const cls = await page.getAttribute('form.wpcf7-form', 'class');
  return { bot, prefilledService: pre, state: cls.split(' ').filter(c => ['sent','spam','invalid','failed'].includes(c)).join(), msg: msg.trim() };
}
console.log(JSON.stringify(await submit(false)));
console.log(JSON.stringify(await submit(true)));
await browser.close();
