# Production Architecture Baseline

**Audited:** 12 December 2026  
**Website:** https://raanbusiness.com  
**Production path:** `/var/www/raanbusiness_usr55/data/www/raanbusiness.com`

## Application

The website is a WordPress application. The verified production state at baseline:

| Component | Observed configuration |
|---|---|
| WordPress | 7.1.5 |
| PHP CLI | 8.1.2 |
| Database | MySQL 8.0.46 |
| Active theme | Hello Elementor 3.5.1 |
| Page builder | Elementor 4.2.4 / Elementor Pro 4.0.4 |
| Header/footer integration | ElementsKit Lite 4.0.2 |
| Operating system | Ubuntu 22.04 |
| Hosting control panel | FastPanel |
| Edge/DNS | Cloudflare |

The PHP CLI version is not proof of the PHP version serving web requests. Verify the website's configured PHP handler before runtime upgrades or compatibility changes.

## Source boundaries

### Git-managed

The project-owned runtime source is implemented as WordPress must-use plugins under `wp-content/mu-plugins/`, with the Africa article template under `wp-content/mu-plugins/templates/`. The International market experience is implemented by `raan-international-market.php`, with its own homepage shortcode, header-template selection, market navigation and footer presentation.

Only files named `raan-*.php` and the explicitly allow-listed article template are tracked. The third-party BulletProof Security MU utility (`bps-mu-tools.php`) is not project source and remains outside this repository.

### Database-managed

The production database contains WordPress pages, posts, Elementor widget/layout data, menus, options, plugin settings and the Get Started request table. These records are not represented by the PHP source files and must be protected by database backups.

### Filesystem-managed

The uploads directory contains media and Elementor/template-kit assets. It is not Git-managed. It must be included in protected site backups and handled separately when restoring or migrating the website.

### Vendor-managed

WordPress core, third-party plugins, and installed themes are excluded from this repository. Their versions are recorded here for operational context, but vendor source should be managed by WordPress/hosting updates rather than copied into the project repository.

## Request flow

1. DNS for the apex and `www` hostnames is proxied through Cloudflare.
2. Cloudflare IP Geolocation is enabled and supplies the `CF-IPCountry` request header to the origin.
3. The `raan-cloudflare-market-routing.php` MU-plugin runs on WordPress `template_redirect`.
4. It only handles public `GET` and `HEAD` requests to the root path (`/`).
5. A valid `raan_market` cookie wins over the country header.
6. If no valid saved market exists, the country is mapped to a market and the visitor is redirected using HTTP 302.
7. The redirect is marked non-cacheable and varies by `Cookie` and `CF-IPCountry`.

The Africa market is canonical at /africa/; legacy /nigeria/ paths permanently redirect to the equivalent Africa path.

The router deliberately does not re-route requests already on a market path. The International market homepage is published at /international/; its market-specific presentation is handled by raan-international-market.php. Admin, AJAX, cron, REST, preview, WP-CLI and non-GET/HEAD requests are excluded.

## Infrastructure facts

At audit time, the Cloudflare zone `raanbusiness.com` was active, IP Geolocation and Always Use HTTPS were enabled, and the apex plus `www` records were proxied. No custom Worker scripts, Worker routes or Page Rules were present. This design therefore uses Cloudflare's existing geolocation header rather than introducing a Worker.

The WordPress `home` and `siteurl` options were observed as `http://raanbusiness.com`, despite HTTPS being enforced at Cloudflare. The market router explicitly emits HTTPS destinations. This configuration discrepancy should be reviewed separately; do not change canonical URL settings without a planned migration and full verification.

## Operational risks to keep visible

- Geo-routing relies on the request reaching the origin through Cloudflare. Direct-origin requests must not be treated as trusted Cloudflare traffic; origin access should be restricted to Cloudflare IP ranges or otherwise verified.
- The WordPress database and uploads are essential to reconstructing the complete site, although they are intentionally not stored in this public source repository.
- Third-party plugin and theme versions can change independently of this repository. Record and validate them during upgrades.

## Mandatory browser QA and release gate

This gate applies to every website change, across all markets. Do not report an update as complete or verified until the affected live page has been opened in a browser and visually inspected after the change.

- Capture and inspect desktop rendering at a representative viewport of at least 1365 × 768.
- Capture and inspect mobile rendering at 390 × 844; add a narrower phone width when responsive risk warrants it.
- Inspect the header, logo, navigation, market selector, CTA placement, footer, images, typography, spacing, stacking and fixed/floating controls.
- Check horizontal overflow, clipped content and overlapping elements.
- Exercise affected interactions, including menu open/close, market selection, CTA destinations and form validation. Never submit a real enquiry without explicit authorisation.
- Re-capture after corrections and repeat the checks. When shared code or styles change, run a visual regression check on the other market headers/routes.
- HTTP status, source, DOM and syntax checks are supplementary and cannot replace visual inspection. If browser access is unavailable, explicitly mark visual QA as blocked/outstanding and do not claim full verification.



## International regional hero carousel

`raan-international-market.php` renders the International hero as four accessible slides: global positioning, Europe, Africa and Southeast Asia. Slide backgrounds use locally stored Unsplash images under `wp-content/uploads/2026/12/raan-regional-slides/`; attribution and source URLs are recorded in `docs/INTERNATIONAL-MARKET.md`. The carousel supports manual controls, 6.5-second timed rotation, explicit pause/resume control and visibility pause. Do not implicitly pause on hover/focus or disable autoplay based on reduced-motion preference; visitors can pause explicitly. Keep the carousel and all slide content scoped to the International homepage. Regional primary CTAs pass the selected region to `/international/get-started/?region=...`.

`raan-get-started.php` accepts Europe, Africa, Southeast Asia, United States, International and Other as service-region values. It preselects a valid `region` query parameter in the form and stores the selected value in the existing service-request `region` column; this update does not require a database migration.


## International homepage services section

The `#ri-services` section in `raan-international-market.php` displays the six approved service pillars with inline SVG icons, responsive three/two/one-column card layout, and anchors to existing approach/compliance content. The following `ri-proof` band communicates the approved differentiators (practical hands-on support, local relationships, multi-jurisdictional support and a flexible alternative to large consulting engagements). Keep styles scoped to `#raan-international`; do not alter Africa/global templates for this section.


## International homepage market pathways

The `#ri-markets` section in `raan-international-market.php` renders visual cards for Europe, Africa and Southeast Asia. Regional photography reuses local files under `wp-content/uploads/2026/12/raan-regional-slides/`. Europe and Southeast Asia link to the existing International Get Started intake with a preselected `region`; Africa links to `/africa/`. The additional “other market” callout routes to the same intake with `region=Other`. The cards describe service pathways, not a representation of offices, licensed entities or confirmed partner coverage.


The International `#ri-markets` section uses a scoped full-viewport breakout from the WordPress constrained content column. Its inner `.ri-wrap` remains bounded and responsive. Desktop uses three columns, tablet two columns with a full-width final card, and mobile one column. The CSS accounts for the existing root-level `0.85` zoom only within this section; it does not change global zoom or shared page styles.


## International hands-on expansion approach section

The `#ri-process` section in `raan-international-market.php` uses a scoped full-viewport layout: a practical/results-focused explanatory panel with a decorative SVG world map, four image-led process cards (Validate, Localise, Establish, Scale), and a navy differentiator banner. Card imagery reuses local 2026/09 media-library assets. Card CTAs route to the existing `/international/get-started/` form. Desktop uses a left intro column beside a two-by-two card grid; tablet stacks the intro above two columns; mobile stacks all cards and the differentiator content. All CSS remains scoped to `#raan-international`.


## International compliance coordination section

`#ri-compliance` in `raan-international-market.php` is a scoped full-viewport navy/gold section. It uses an inline decorative SVG global connection map and four numbered workstream panels covering company establishment/local structuring coordination, registrations and licensing support, local compliance coordination, and jurisdiction-specific professional coordination. It explicitly frames Raa's role as coordinating workstreams and relevant local professionals, not directly providing regulated legal or approval services. Desktop uses a two-column layout with a 2×2 panel grid; tablet stacks the intro above the panel grid; mobile uses a single-column panel stack.


## International homepage closing CTA

The final `#raan-international .ri-cta` block in `raan-international-market.php` is a full-viewport responsive navy/gold CTA. It uses a two-column editorial layout with an inline decorative SVG globe and route paths, the approved headline and copy, a primary Get Started link, a secondary `mailto:enquiries@raanbusiness.com` link, and three benefit items. Tablet and mobile breakpoints stack the composition and CTAs. No flattened screenshot or remote image dependency is used.


## International hero first-slide presentation

The first article in the existing four-slide carousel (`.ri-carousel-slide--lead`) is styled as a purple global business hero. It uses the headline and copy approved for the global proposition, native HTML CTA links and feature markers, plus a layered image composition built from existing local media: the businesswoman meeting photo and Europe, Africa and Southeast Asia city images. The carousel JavaScript, slide count/order, 6.5-second autoplay, manual controls, pause/resume control and hidden-document pause are unchanged. Slides 2–4 are unchanged. The existing header, proof strip and lower page sections are outside this change.
