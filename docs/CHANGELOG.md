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


## 2026-12-12 — International regional hero carousel

- Replaced the single-message background slideshow with four complete slides: International expansion, Europe, Africa and Southeast Asia.
- Added region-specific copy, local skyline photography, capability points and regional CTAs.
- Added accessible previous/next and direct slide controls, 8.5-second rotation, hover/focus and hidden-tab pause, and reduced-motion handling.
- Added regional preselection to the existing Get Started form and expanded its accepted service-region values without a database migration.
- Corrected International URL helper path handling so hero links resolve to the intended page.
- Browser-tested desktop and two mobile widths, all slide controls and destinations, regional form preselection, and mobile navigation. No enquiry submitted.


## 2026-12-12 — Carousel autoplay correction

- Reduced slide interval to 6.5 seconds.
- Added explicit pause/resume control and retained background-tab pause.
- Removed hover/focus and reduced-motion conditions that could make the carousel appear stuck in manual-only mode.
- Verified automatic advance on desktop and mobile with reduced-motion emulation; verified pause and resume behaviour on desktop.


## 2026-12-12 — International homepage services section

- Redesigned the six service cards with the approved centered heading, navy/gold styling, custom SVG icons and concise descriptions.
- Added the curved gold-accent navy differentiator band: Practical & Hands-on, Local Relationships, Multi-Jurisdictional and Cost-Effective.
- Preserved the separate four-stage customer journey and existing service anchors.
- Browser-tested desktop (1440px), mobile (390px and 375px), card count, responsive columns, SVG icons, links, overflow and JavaScript/network errors.


## 2026-12-12 — International market pathways section

- Replaced the two-panel market pathway block with three image-led cards for Europe, Africa and Southeast Asia.
- Added concise regional copy, service tags, gold regional SVG symbols and navy overlays.
- Routed Europe and Southeast Asia to preselected Get Started form regions and Africa to `/africa/`.
- Added a worldwide-other-jurisdictions callout routed to the existing form with `region=Other`.
- Browser-tested desktop, tablet and two mobile widths, regional images, links, form preselection, overflow and JavaScript/network errors.


## 2026-12-12 — Full-width responsive market pathways

- Expanded the International market pathways section to the full viewport width rather than the constrained WordPress content column.
- Set responsive desktop, tablet and mobile card layouts with balanced gutters.
- Kept the viewport breakout scoped to the International section; no global zoom or shared market CSS changes.
- Browser-tested eight viewport widths from 320px through 1728px; verified no horizontal overflow, JavaScript errors or failed requests.


## 2026-12-12 — International hands-on expansion approach

- Replaced the plain four-step row with a full-width editorial section and world-map visual.
- Added image-led Validate, Localise, Establish and Scale cards using existing local media assets.
- Added a navy differentiator banner covering senior expertise, execution-focused support and flexible engagement, with the approved Big Four-overhead positioning.
- Connected all stage CTAs to the existing International Get Started form.
- Browser-tested seven viewport widths, image loading, CTAs, overflow and JavaScript/network errors; Africa regression-tested desktop and mobile.


## 2026-12-13 — International compliance coordination section

- Redesigned `#ri-compliance` as a full-viewport navy/gold editorial section.
- Added a decorative SVG global-connection map and four numbered workstream panels.
- Clarified the service boundary: Raa coordinates jurisdictional workstreams and relevant local professionals; it does not claim to directly provide legal advice, approvals or licensed professional services.
- Added responsive desktop, tablet and mobile layouts.
- Browser-tested seven viewport widths and verified Africa desktop/mobile regression.
