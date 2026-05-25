// Playwright screenshot script for Mobile QA
// Usage:
// 1. npm init -y
// 2. npm i -D playwright
// 3. npx playwright install
// 4. node QA/playwright-screenshots.js

const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

(async () => {
  const outDir = path.join(__dirname, 'screenshots');
  if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive: true });

  const browser = await chromium.launch();
  const page = await browser.newPage();

  const viewports = [
    { name: 'iphone-se', w: 320, h: 568 },
    { name: 'iphone-8', w: 375, h: 667 },
    { name: 'pixel-2', w: 412, h: 915 },
    { name: 'ipad-portrait', w: 768, h: 1024 }
  ];

  const pages = [
    '/',
    '/dashboard',
    '/devices',
    '/sensors',
    '/alerts',
    '/activity-logs'
  ];

  for (const p of pages) {
    for (const v of viewports) {
      await page.setViewportSize({ width: v.w, height: v.h });
      try {
        const url = `http://127.0.0.1:8000${p}`;
        await page.goto(url, { waitUntil: 'networkidle' });
        const fileName = `${p === '/' ? 'home' : p.replace(/\//g,'').replace(/[^a-z0-9\-]/gi,'_')}-${v.name}-${v.w}x${v.h}.png`;
        const outPath = path.join(outDir, fileName);
        await page.screenshot({ path: outPath, fullPage: true });
        console.log(`Saved ${outPath}`);
      } catch (e) {
        console.error(`Failed ${p} @ ${v.w}x${v.h}:`, e.message);
      }
    }
  }

  await browser.close();
  console.log('Done screenshots');
})();
