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

## 2026-12-12 — Browser QA gate and International responsive corrections

- Added a mandatory real-browser desktop/mobile visual QA gate to the architecture and International market specifications.
- Corrected the International header's mobile logo sizing/order and applied the dark/orange brand mark on its light header surface.
- Extended mobile navigation placement so the market selector and Get Started action are available in the International menu, while preserving Africa behaviour.
- Re-tested International homepage and Get Started at 1440 × 1000, 390 × 844 and 375 × 812; checked Africa at desktop and mobile sizes. All tested routes returned HTTP 200, with no document-level horizontal overflow or browser JavaScript errors.
- Verified desktop/mobile menu and market-selector interactions, CTA routing and blank-form validation. No live enquiry was submitted; email delivery remains untested.

## 2026-12-12 — International photographic hero and header alignment

- Aligned the International header with the Africa navy utility/navigation structure while preserving the International menu, selector and Get Started routing.
- Rebuilt the International homepage hero as a full-width photographic composition with a dedicated four-image International business slideshow, navy readability overlay and execution-support panel.
- Added reduced-motion handling for the hero slideshow.
- Browser-tested International at desktop and two mobile widths; verified slideshow transitions, no overflow, no browser errors, and mobile navigation actions. Rechecked International Get Started and Africa regression routes. No live enquiry submitted.
