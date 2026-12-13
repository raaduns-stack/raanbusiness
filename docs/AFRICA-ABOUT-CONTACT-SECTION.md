# Africa About — Contact and Quote Section

**Route:** `/africa/about/`  
**WordPress page:** 1691 (`About`)  
**Elementor section:** `511a5fa`  
**Design reference:** CTO-supplied `Raa Business Solutions Contact Mockup(1).webp`  
**Implementation date:** 13 December 2026

## Scope

This update reproduces the supplied contact/quote composition in the final section immediately before the Africa footer. It does not change the shared site header, market selector, previous About sections, Meet the Team portraits, footer template or other market pages.

## Desktop presentation

- Pale lavender/white outer field with a fine white frame and rounded corners.
- Two-column composition, with the contact panel slightly wider than the quote card.
- Left panel: deep navy base, existing white Raa logo at the upper left, orange curved upper-right accent and orange lower-right diagonal accent.
- Night-time city skyline image blended into the lower-right of the navy panel with a navy fade.
- Contact content: orange uppercase kicker and rule, “Let's Talk About Your Business” headline with orange second line, supporting copy, orange email/telephone icon tiles and outlined support CTA with arrow.
- Right panel: raised white-to-lavender quote card with a document icon and divider, “Request a Quote” heading, supporting copy, full-width form fields and orange gradient submit button.

## Mobile presentation

- Single-column stack: navy contact card followed by quote card.
- Use the existing site header logo; do not repeat the logo or desktop skyline image inside the compact contact card.
- Retain the small orange upper corner accent on the contact card.
- Use compact typography, contact rows, controls and spacing to match the approved phone mockup.
- Keep every input and the submit button full-width with no horizontal page overflow.
- Hide the floating WhatsApp control only while this contact section is visible; show it again when visitors scroll away.

## Assets

- Existing Raa logo shape: `/wp-content/uploads/2026/09/3-1.png`, colour-treated in CSS with an orange initial and white wordmark to match the reference.
- Night-time skyscraper background: `/wp-content/uploads/2026/12/raan-africa-contact-skyline.webp`.
- All CSS and the floating-chat visibility guard are scoped to WordPress page 1691 and Elementor section 511a5fa.

## Contact and form contract

- Visible email: `enquiries@raanbusiness.com`.
- Telephone: `+234 902 587 4439`.
- Support CTA destination: `https://raanbusiness.com/contact/`.
- Existing Elementor form widget ID: `4a4f7fa`.
- Existing field IDs: `name`, `email`, `message`.
- Email remains the only required field, as previously configured.
- Submit label: `Request a Quote`.
- Primary notification recipient: `enquiries@raanbusiness.com`.
- Secondary notification recipient retained: `raadubssoftwares@gmail.com`.
- Existing sender identity, email subjects, reply-to configuration, validation and Elementor form processing remain unchanged.

## Browser verification

- Desktop at 1440 × 900: contact panel 629 × 737 px; quote card 605 × 658 px.
- Mobile at 390 × 844: contact card 342 × 319 px; quote card 342 × 384 px.
- Mobile at 375 × 812: tested with no document-width overflow.
- Both logo and skyline assets return HTTP 200.
- Existing header and footer render; one quote form remains on the page; all three original fields remain present.
- Market selector opens/closes on desktop and mobile. No page JavaScript errors or failed image requests were recorded.
- WhatsApp control hides during contact-section visibility and returns after leaving the section.
- No live enquiry was submitted during visual QA.

## Engineering and backup

- Page-scoped implementation: `wp-content/mu-plugins/raan-africa-about-contact-section.php`.
- Elementor content remains database-managed.
- Backup before the reference-matching refinement:
  `/var/backups/raanbusiness/20261213T090646Z-africa-contact-reference-refinement/`
- Database, previous plugin and complete site-files archive checksums were verified.
