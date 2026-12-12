# Engineering Baseline Changelog

- CTO-approved Africa URL migration: canonical market path is now `/africa/`; the previous `/nigeria/` path is retained only as a permanent redirect. Country-based routing and the three-market cookie contract remain in place.

## 2026-12-12 — International market foundation

- Published the International landing page at /international/ with the approved market-entry consultancy and growth-partner positioning.
- Added independent International navigation, a dedicated header template and a market-specific footer.
- Added the International Get Started page and made the shared intake flow return to the market from which the request originated.
- Kept Africa routing and its existing header/footer implementation isolated.

## 2026-12-12 — Initial repository baseline

- Captured the live custom RaaDuns WordPress MU-plugin code and the Nigeria Insights PHP template.
- Added repository scope, architecture, routing and operations documentation.
- Earlier baseline recorded Africa at `/nigeria/`; that URL decision was superseded by the approved `/africa/` migration documented above.
- Recorded Cloudflare country-header plus WordPress preference-cookie routing.
- No WordPress core, vendor source, media uploads, database records, credentials or server secrets were added to Git.
