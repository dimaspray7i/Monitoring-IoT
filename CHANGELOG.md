# Changelog

All notable changes to this project are documented in this file.

## [Unreleased] - 2026-05-25

- UI polish
  - Added reusable skeleton component for loading placeholders.
  - Implemented skeleton placeholders and graceful fade reveal for charts and heavy list pages (devices, sensors, alerts, activity logs).
  - Added subtle hover scale to primary buttons and custom scrollbar styles for desktop.
  - Implemented staggered list entrance animations for improved perceived performance.

- Tests
  - Added Feature tests: `SensorCrudTest` and `ChartApiTest`.
  - Fixed test authentication and ownership setup; Feature suite now passes locally.

- Other
  - Small layout and JS utilities added in `resources/views/layouts/app.blade.php`.
  - Accessibility/animation respects `prefers-reduced-motion`.

## Prior

- Initial project scaffolding, APIs, controllers, and views.
