# Africa Contact Us Page

**Route:** `/africa/contact/`  
**WordPress page:** 1692 (`Contact`)  
**Elementor content section:** `4fc2e9a7`  
**Implementation:** 13 December 2026

## Scope

Restyle only the Africa Contact page. Preserve the current shared Africa header, market selector, footer, hero image, page copy, office addresses, social destinations, Elementor form configuration and Abuja map. Do not change the About page or other market routes.

## Presentation

- Keep the existing photographic Contact hero and its current headline/subtitle. Use the deep navy overlay and orange accent rule to bring it into line with the approved Raa navy/orange contact design.
- Recompose the main contact content into two raised, rounded panels:
  - Left: deep navy contact-information panel with orange top-right and lower-right accents, white typography, orange office/email/phone icon tiles and existing social links.
  - Right: white/lavender message card with document icon, title divider, existing message copy, six form fields and an orange gradient Send Message button.
- Desktop: two-column layout with slightly more space for the form. Preserve the configured paired rows for Name/Company and Phone/Email; Subject and Message remain full-width.
- Mobile: single-column stack, compact typography and full-width form fields.
- Retain the existing Abuja map; reduce its excessive desktop height to a proportionate 460px, retaining a 300px mobile map.

## Content and function contract

- Abuja office address remains unchanged: Suite B7 2xl Mall beside Zenith Bank, off 3rd Avenue, Gwarinpa, Abuja.
- Lagos office address remains unchanged: Suite 7, Abraham Adesanya Estate Shopping Complex, Along Gani Dawodu Street, Ajah, Lekki, Lagos.
- Public email display remains as currently rendered: `enquiries@raanbusiness.com` and `hello@raanbusiness.com`.
- Phone remains `+234 902 587 4439`.
- Facebook, Instagram and LinkedIn destinations remain unchanged.
- Existing Elementor form widget ID: `fcf8ab4`.
- Existing form fields and required states remain unchanged: Name, Company, Phone, Email, Subject and Message.
- Existing submit label remains `Send Message`.
- Stored Elementor primary recipient is currently `business@raanoscar.com`; secondary recipient is `raadubssoftwares@gmail.com`. Both recipients and sender/reply-to settings are intentionally preserved pending CTO confirmation. Do not report actual email delivery as tested.
- Existing Abuja Google Maps embed is retained.

## Engineering

- Page-scoped implementation: `wp-content/mu-plugins/raan-africa-contact-page.php`.
- Styling is scoped to WordPress page 1692 and its existing Elementor section/widget IDs.
- No Elementor database structure, shared header/footer source, map destination or form-processing settings are changed.
- Pre-change backup: `/var/backups/raanbusiness/20261213T093928Z-africa-contact-page/`. Database, prior contact-section plugin copy and complete site archive checksums verified.

## Browser release checks

- Test desktop 1440 × 900 and mobile 390 × 844 and 375 × 812.
- Verify hero, contact details, two office addresses, social links, all six form fields, button, map, header, market selector and footer.
- Verify no horizontal document overflow, clipped text, overlapping controls, page errors or failed assets.
- Exercise blank-form validation only. Do not submit a live enquiry without approval.
