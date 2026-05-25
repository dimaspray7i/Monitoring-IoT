# Mobile QA Checklist

This checklist is for manual mobile testing of the IoT Monitoring Dashboard.
Follow the steps below on a development server (http://127.0.0.1:8000) and record results.

## Start the app
- php artisan migrate --force
- php artisan db:seed --force
- php artisan serve

## Devices (Breakpoints to test)
- 320x568 (iPhone SE)
- 375x667 (iPhone 8)
- 412x915 (Pixel 2/3)
- 768x1024 (iPad portrait)

## Pages to test
- /dashboard
- /devices
- /sensors
- /sensors/create
- /sensors/{id} (sensor detail)
- /alerts
- /activity-logs
- Authentication pages (login/register/profile)

## Test matrix (for each page & breakpoint)
1. Layout
   - Sidebar: hidden by default; mobile menu button toggles sidebar
   - No horizontal scroll (except allowed `overflow-x-auto` with visible scroll)
   - Header/padding readable, search hidden on xs
2. Navigation
   - All links tappable, menu accessible
3. Forms
   - Inputs full-width, labels readable
   - Action buttons stacked and full-width (on xs)
   - Inline validation messages visible on error
4. Tables / Lists
   - Tables scroll horizontally with `overflow-x-auto`
   - Action icons wrap; no overlap
5. Modals
   - Modal fits viewport, close via X or backdrop
   - Buttons stack on small screens
6. Toasts
   - Appear full-width on xs and right-aligned on desktop
7. Charts
   - Chart resizes correctly; remains legible
8. Interactions
   - Mark-as-read, resolve/reopen, relay toggle work (check Network tab)
9. Dark mode
   - Toggle persists; contrast acceptable
10. Accessibility
   - Focusable elements, modals trap focus, no hover-only actions

## Example results table (CSV)
Page, Breakpoint, LayoutOK, FormsOK, ListsOK, ModalsOK, ToastsOK, Notes
/sensors, 375x667, yes, yes, yes, n/a, yes, "Buttons stacked"
/sensors/1, 320x568, yes, n/a, yes, n/a, yes, "Chart minor label overlap"

## Quick selectors to inspect
- Action buttons: `.btn-primary`, `.btn-secondary`
- Modals: `resources/views/components/modal.blade.php` markup
- Toast: `resources/views/components/toast.blade.php`
- Table wrappers: `overflow-x-auto` usage in views

## Capturing screenshots
- Use Chrome DevTools Device Toolbar (Ctrl+Shift+M)
- Recommended breakpoints: 320x568, 375x667, 412x915, 768x1024
- Save screenshots in `QA/screenshots/<page>-<breakpoint>.png`

## Optional: Automated screenshots using Playwright
1. Install Playwright (Node.js required)

```bash
npm init -y
npm i -D playwright
npx playwright install
```

2. Example script (save as `QA/playwright-screenshots.js`)

```javascript
const { chromium } = require('playwright');
(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();
  const viewports = [{w:320,h:568},{w:375,h:667},{w:412,h:915},{w:768,h:1024}];
  const pages = ['/sensors','/devices','/alerts'];
  for (const p of pages) {
    for (const v of viewports) {
      await page.setViewportSize(v);
      await page.goto('http://127.0.0.1:8000' + p);
      await page.screenshot({ path: `QA/screenshots/${p.replace('/','')}-${v.w}x${v.h}.png`, fullPage: true });
    }
  }
  await browser.close();
})();
```

Run:

```bash
node QA/playwright-screenshots.js
```

## How to report issues
- Create a brief entry in `QA/ISSUES.md` with:
  - Page, breakpoint, screenshot path, description, selector causing issue, suggested fix

## Final notes
- Start with critical pages: `/dashboard`, `/sensors`, `/alerts`.
- Prioritize interaction flows (create sensor, view chart, resolve alert).
- If you want, I can scaffold the Playwright script and `QA/ISSUES.md` for you.
