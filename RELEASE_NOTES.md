# Release Notes (draft)

Version: Unreleased
Date: 2026-05-25

Highlights
- Improved UI responsiveness and perceived load time with skeleton loaders and fade animations.
- Added automated Feature tests for sensors and chart API; tests pass in CI-like local runs.

Notes for deploy
- Run `composer install` and `php artisan migrate --seed` to prepare database for testing.
- Build frontend assets: `npm install && npm run build` (optional for production preview).

Recommended next steps
- Review and commit changes; run the full test suite in CI.
- Consider adding integration tests for alert workflows and API rate-limiting under load.
