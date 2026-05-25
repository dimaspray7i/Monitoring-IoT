# QA Issues

Use this file to record mobile QA issues. For each issue, include a short title, page, breakpoint, screenshot path, selector(s), description, and suggested fix.

## Template
- ID: QA-001
- Page: /sensors
- Breakpoint: 375x667
- Screenshot: QA/screenshots/sensors-iphone-8-375x667.png
- Selector: .chart-container
- Severity: minor / major / critical
- Description: Chart overflows container and labels overlap axis on small screens.
- Steps to reproduce:
  1. Open /sensors/1 in device toolbar (375x667)
  2. Observe chart area
- Suggested fix: set chart container to `max-w-full` and reduce padding; ensure Chart.js `maintainAspectRatio:false` and redraw on resize.
- Notes: 

## Open Issues

- (add issues here)
