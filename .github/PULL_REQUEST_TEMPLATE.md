## Summary

This PR contains UI polish and quality improvements:

- Skeleton loading placeholders for charts and heavy lists
- Fade and staggered entrance animations for lists
- Custom desktop scrollbar and small micro-interactions
- Feature tests for sensors and chart API
- Changelog and release notes

## Changes
- See CHANGELOG.md for details.

## Checklist
- [ ] All new code is covered by tests where applicable
- [ ] Manual QA completed for desktop and mobile
- [ ] Accessibility: animations respect `prefers-reduced-motion`
- [ ] Linting passes (`php -l`, `npm run lint` if applicable)
- [ ] Database migrations seeded locally if needed for testing

## How to test
1. Pull branch
2. Run `composer install` and `php artisan migrate --seed`
3. Run `php artisan test` (Feature tests should pass)
4. Build frontend `npm ci && npm run build` and check UI flows in browser

## Notes
Small JS/CSS utilities added to `resources/views/layouts/app.blade.php` — keep `prefers-reduced-motion` support.
