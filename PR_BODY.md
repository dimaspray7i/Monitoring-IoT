## PR: UI polish — skeleton loaders, animations, tests

### Summary
This PR improves perceived performance and UX by adding skeleton loaders, fade reveals, and staggered list animations for heavy views (sensors, devices, alerts, activity logs). It also adds basic Feature tests for sensors and the chart API, and includes changelog and release notes.

### How to test
1. Run `composer install` and `php artisan migrate --seed`.
2. Run `php artisan test` — Feature tests should pass.
3. Build front-end assets and open the app in browser; verify sensor detail shows skeleton until chart loads and list pages animate on load.

### Files of interest
- `resources/views/components/skeleton.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/sensors/*`, `resources/views/devices/index.blade.php`, `resources/views/alerts/index.blade.php`, `resources/views/activity-logs/index.blade.php`
- `tests/Feature/SensorCrudTest.php`, `tests/Feature/ChartApiTest.php`

### Notes
- Animations respect `prefers-reduced-motion`.
- CI should run `php artisan test` and optionally `npm run build`.
