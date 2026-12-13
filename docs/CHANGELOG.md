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

## 2026-12-13 — Bot traffic, SEO and LLM discovery foundation

- Added the project specification in `docs/BOT-LLM-DISCOVERY.md` and linked it from the repository README.
- Added `raan_market` taxonomy and explicitly classified 43 Africa pages, 11 Africa articles and 2 International pages; US remains empty and unclassified published records are excluded.
- Implemented master and market XML sitemaps, repaired `/wp-sitemap.xml` through a compatibility alias and updated virtual robots.txt.
- Added global/market LLM directories, market-specific Markdown documents, JSON Feed, RSS 2.0 and Atom 1.0 endpoints with pagination and conditional caching.
- Added editorial SEO descriptions, Open Graph/Twitter metadata, Organization/WebSite/WebPage/BlogPosting/BreadcrumbList JSON-LD and noindex enforcement for discovery-excluded or unclassified records.
- Added IndexNow key verification and automatic queued URL notifications. A test submission through the save hook received HTTP 200.
- Detected 11 byte-identical root-post/Africa-page pairs; canonicalised the root posts to the Africa page copies and set noindex/nofollow without redirects. Excluded the duplicate originals from discovery resources while preserving the original `/feed/` RSS endpoint.
- Protected repository documentation from public access. Cloudflare bot policies and analytics remain unchanged/pending; AI Training has not been modified.
- Added type-specific Markdown content URLs (`/content/{market}/pages/...` and `/content/{market}/articles/...`) after detecting duplicate WordPress page/article slugs. All 56 live Markdown documents returned HTTP 200 with matching title after the correction.
- Production backend endpoints were smoke-tested; canonical sitemap URL validation and desktop/mobile visual regression remain outstanding.

### Discovery platform hardening — 13 December 2026

- Added exact duplicate detection for 11 root-level post records copied byte-for-byte to Africa market pages. Original post URLs remain available but canonicalise to their Africa page copies and carry `noindex,nofollow`; duplicate originals are excluded from discovery resources.
- Preserved the existing WordPress `/feed/` endpoint after verifying the legacy feed continues to return items. The new market-aware feeds remain deduplicated.
- Restored sitemap index helpers after a source edit boundary issue and verified XML output via WP-CLI.
- Added an explicit HTTPS URL helper because the WordPress home option remains HTTP; generated sitemap, LLM and feed links now use HTTPS.
- Live discovery collection now contains 45 unique indexable URLs (43 Africa, 2 International); US and shared collections are empty until content is approved.

## 2026-12-13 — AI training crawler policy decision

- Recorded the CTO decision to allow AI training crawlers to access public site content.
- Confirmed Cloudflare ai_training=disabled leaves its training-crawler restriction unset; AI Search and user-initiated retrieval remain separately unrestricted.
- No unrelated Cloudflare bot controls were changed.


## 2026-12-13 — SEO metadata hardening and crawler baseline

- Upgraded the discovery MU-plugin to 0.1.15.
- Added editable SEO-title overrides that do not change visible page headings.
- Suppressed Hello Elementor's excerpt-based description output when the discovery layer has an authoritative description, preventing duplicate/conflicting description tags.
- Corrected five mismatched article descriptions and added market-specific SEO descriptions and titles to both Get Started pages.
- Restored the standard meta description on the International homepage; the previous exemption had relied on a market implementation that emitted only Open Graph description.
- Queried Cloudflare GraphQL request aggregates for 6–12 December UTC and recorded verified crawler categories and the distinction between verified bots and user-agent-only claims.
- The final 45-URL regression was inconclusive because several requests timed out with zero response bytes during elevated host load; repeat after load stabilises.


## 2026-12-13 — International homepage closing CTA

- Replaced the plain white CTA card with a full-viewport navy/gold editorial split design.
- Added inline SVG global visual with connected market routes; no flattened screenshot or external image dependency.
- Retained the approved headline and supporting message.
- Added primary Get Started and secondary email CTAs plus three benefit items.
- Browser-tested nine viewport widths, both CTA navigation behaviours, and Africa desktop/mobile regression.

- Specified least-privilege Cloudflare collector authentication: Account Analytics:Read scoped to raanbusiness.com, with server-IP filtering where practical.

## 2026-12-13 — Google Search Console reporting workflow

- Confirmed Windsor.ai's read-only Search Console connection for sc-domain:raanbusiness.com.
- Recorded the 28-day site-level performance baseline and separate Generative AI metrics; no unsupported prior-period comparison was made because the connected trial exposes only the latest 30 days.
- Audited existing sitemap records and documented the need to re-submit the repaired canonical sitemap through Search Console itself; the connector is read-only.
- Recorded the Cloudflare OAuth token-management limitation and the required dashboard-created, least-privilege analytics token.

## 2026-12-13 — Full SEO regression passed

- Re-ran every URL from the production sitemap index after origin load stabilised.
- All 45 URLs returned HTTP 200 and passed title, H1, single meta description, matching Open Graph description, self-canonical, HTML language and JSON-LD checks.
- Confirmed no duplicate titles, duplicate descriptions or noindex URLs in the sitemap.
- Confirmed the International homepage now emits its approved standard meta description.

## 2026-12-13 — Google Site Kit installed for direct WordPress integration

- Created a fresh, checksum-verified database and full document-root backup at /var/backups/raanbusiness/gsc-sitekit-prechange-20261213T081000Z/.
- Installed and activated Google's official google-site-kit plugin version 1.193.0.
- Confirmed WordPress REST API returns HTTP 200. Site Kit remains unconfigured pending administrator Google OAuth and domain-property confirmation.
- Documented use of the existing sc-domain:raanbusiness.com property, Search Console webmasters scope and canonical sitemap submission via the authorized API after consent.
- Did not configure GA4, Tag Manager, or front-end tracking.

- Post-install checks: Site Kit plugin loads; OAuth remains unauthenticated pending administrator consent. Root, Africa About, Meet the Team and International routes returned HTTP 200 on retry with metadata intact; no Google tag scripts were injected.


## 2026-12-13 — International hero first-slide visual refresh

- Restyled only the first slide of the existing International four-slide carousel with the approved global business headline, copy, CTA placement and purple visual treatment.
- Added layered city imagery using existing local Europe, Africa and Southeast Asia assets, with the existing businesswoman meeting photograph in the foreground.
- Added the Strategy & Advisory, Technology & Automation and Business Growth indicators.
- Preserved the existing carousel engine, slide order, autoplay, pause/resume, navigation controls, header, proof strip and all lower sections.
- Browser-tested nine viewport widths, all slide selectors, autoplay, CTA destinations and Africa desktop/mobile regression.

## 2026-12-13 — Africa Contact Us page visual refresh

- Added a page-scoped MU-plugin for WordPress page 1692 (`/africa/contact/`).
- Retained the existing Contact hero image and content, both office addresses, public contact details, social links, Elementor form, Abuja map and shared header/footer.
- Styled the left contact-information panel in navy/orange and the message form as an elevated white/lavender card, preserving desktop field pairs and a single-column mobile layout.
- Reduced the desktop map height while retaining the existing mobile map height.
- Preserved the form's configured recipient and sender settings pending CTO confirmation; email delivery was not tested.
- Added desktop/mobile browser verification requirements to the page specification.


## 2026-12-13 — Production canonical translation scanner

- Deployed TranslateRocket 1.8.86 with all four target languages retained offline and English as the only anonymous public language.
- Added a site-specific PHP 8.1 FastCGI handler for raanbusiness.com, providing DOMDocument, mbstring, curl and XML without changing the shared PHP runtime.
- Added the RaaDuns-owned canonical scanner, restricted to the approved 43 Africa and 2 International URLs; the United States market, legacy duplicates and archives are excluded.
- Completed the production extraction scan: 45/45 URLs returned HTTP 200, with 4,139 distinct source strings and 10,473 page occurrences.
- Verified that all 16,556 language rows are empty placeholders (4,139 per target language); no provider is configured and no translations were generated or published.
- Recorded backup, PHP handler, verification and rollback context in docs/TRANSLATEROCKET-PRODUCTION-SCANNER-20261213.md.

## 2026-12-13 — CTO-approved public translation language activation

- Published the configured French (`fr`), Arabic (`ar`), Spanish (`es`) and Portuguese (`pt`) language routes after CTO approval.
- Cleared TranslateRocket's `offline_languages` setting and changed `serve_mode` to `everyone`; retained `auto_online=0`.
- Flushed TranslateRocket's cache and verified all four `/[language]/international/` routes return HTTP 200 with the matching HTML language attribute; Arabic also returns RTL direction.
- Kept all translation providers unconfigured and did not start a translation job.
- Verified that each target language still has 4,139 empty translation records. Untranslated strings remain in English; public route activation is not completion of translation.
- Saved the pre-publication settings snapshot under `/var/backups/raanbusiness/production-translaterocket-scanner-20261213/trrocket-settings-before-publication-20261213.json`.
