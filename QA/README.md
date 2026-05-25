# QA Guide — Mobile & Automated Screenshots

This README explains how to run manual QA and automated Playwright screenshot generation for the IoT Monitoring Dashboard.

Prerequisites
- PHP 8.x, Composer, MySQL (for Laravel dev server)
- Node.js (16+ recommended) and npm

Manual QA (quick start)
1. Start the app:
```bash
cp .env.example .env
composer install
php artisan key:generate
# configure .env DB credentials
php artisan migrate --force
php artisan db:seed --force
php artisan serve
```
2. Open `http://127.0.0.1:8000` and run the mobile checklist in `QA/MOBILE_CHECKLIST.md` using Chrome/Edge DevTools device toolbar.
3. Save screenshots to `QA/screenshots/` and record issues in `QA/ISSUES.md`.

Automated screenshots (Playwright)
1. Install dependencies:
```bash
npm install
npm run qa:playwright:install
```
2. Run the screenshot script (ensure Laravel server running):
```bash
npm run qa:screenshots
```
3. Screenshots saved to `QA/screenshots/`.

Troubleshooting
- Playwright installation fails: ensure Node.js and npm are installed, then run `npx playwright install` manually.
- Script cannot access server: ensure `php artisan serve` is running on `127.0.0.1:8000` or update `QA/playwright-screenshots.js` base URL.
- Permission errors writing `QA/screenshots`: create the folder manually and adjust permissions.

Reporting issues
- Add entries to `QA/ISSUES.md` with selector, breakpoint, screenshot path, severity, and suggested fixes.

Want me to run the Playwright script here? I cannot run it in this environment due to terminal restrictions, but I can help run or interpret results if you paste logs or screenshots.
