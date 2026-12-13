# Africa About — Contact and Quote Section

**Route:** `/africa/about/`  
**WordPress page:** 1691 (`About`)  
**Elementor section:** `511a5fa`  
**Implementation date:** 13 December 2026

## Scope

This change redesigns only the final Contact / Request a Quote section immediately before the Africa footer. It does not modify the About page header, preceding content, Meet the Team section, footer template, shared market header, or other market routes.

## Presentation

- Desktop: two-column contact panel and quote form.
- Tablet and mobile: stacked panels with full-width form controls.
- Brand palette: navy `#102b4c`, orange `#f39a1e`, light neutral background.
- Contact-panel image: existing Media Library attachment 102, `Hero-Skyline-1024x768.jpg`.
- All CSS is scoped to page ID 1691 and Elementor section ID `511a5fa`.

## Elementor content and form contract

The existing Elementor form widget ID `4a4f7fa` is retained. Existing field IDs `name`, `email` and `message` are preserved; email remains the only required field as in the prior configuration. The submit label is updated to “Request a Quote”. Field placeholders are made more descriptive and all three controls stack vertically.

The primary notification recipient is aligned to `enquiries@raanbusiness.com`. The existing secondary notification recipient, `raadubssoftwares@gmail.com`, is retained. Sender identity, subjects, reply-to settings, validation messages, and Elementor form processing are otherwise preserved.

The left contact panel displays `enquiries@raanbusiness.com` and the existing telephone number `+234 902 587 4439`. The “Reach Out For Support” CTA retains its existing Contact page destination. The existing floating WhatsApp control is temporarily hidden only while this section is visible, preventing it from obscuring the message field; it reappears when the visitor scrolls away. Form placeholders are “Enter your name”, “Enter your email address” and “Tell us about your business needs...”.

## Engineering

- Page-specific CSS: `wp-content/mu-plugins/raan-africa-about-contact-section.php`.
- Contact content and Elementor widget settings remain database-managed.
- No global CSS, theme/vendor files, page template, or other market pages are modified.
- Production backup: `/var/backups/raanbusiness/20261213T083059Z-africa-about-contact/` (database export and complete site-files archive; SHA-256 manifest verified).

## Release validation

After deployment, verify PHP syntax, HTTP 200, desktop at 1440 × 900, mobile at 390 × 844 and 375 × 812, no horizontal overflow, form fields and button markup, contact and quote destinations, and unchanged About footer/header. Do not submit a live enquiry as part of visual QA.
