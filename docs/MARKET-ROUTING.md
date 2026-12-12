# Market Routing Specification

**Decision baseline:** 12 December 2026  
**Authority:** CTO decision in the Raa Business Solutions website project.

## Market URL contract

| Display name | Canonical URL path | WordPress page |
|---|---|---|
| Africa | `/nigeria/` | Nigeria landing page (ID 1689) |
| United States | `/us/` | United States landing page (ID 1835) |
| International | `/international/` | International landing page (ID 1836) |

The Africa market must continue to use `/nigeria/` as its canonical URL until a separately approved migration changes the URL structure. Displaying “Africa” in the market selector does not rename the URL. Do not generate or use `/africa/` as a destination in this baseline.

## Preference precedence

1. A valid saved `raan_market` cookie.
2. Country information provided by Cloudflare in `CF-IPCountry`.
3. If the country header is missing or unrecognised, International is the fallback.

The selector writes one of `nigeria`, `us` or `international` to `raan_market`, with a one-year Max-Age, root path, Secure and SameSite=Lax attributes.

## Country mapping

- `US` → United States (`/us/`).
- African ISO country codes and the configured African territories → Africa (`/nigeria/`).
- All other codes, empty values and unknown values → International (`/international/`).

The mapping is IP-geolocation based and is not an exact statement of a visitor's physical location.

## Redirect rules

- Geo-routing applies only to the root path `/`.
- Only public `GET` and `HEAD` requests are eligible.
- Existing market paths and all other paths are left unchanged.
- WordPress admin, AJAX, cron, REST requests, previews and WP-CLI are excluded.
- Redirect status is 302 while the routing policy remains under validation.
- Existing query parameters are preserved.
- Redirect responses are non-cacheable and include a `Vary: Cookie, CF-IPCountry` header.
- HTTPS is used for the destination URL.

## Ownership boundaries

- Cloudflare provides country metadata.
- WordPress MU-plugin `raan-cloudflare-market-routing.php` decides the root-market redirect.
- MU-plugin `raan-market-selector.php` presents the selector, writes the saved market cookie and navigates to the selected market homepage.
- WordPress pages and market-specific templates provide the content and navigation.

## Manual verification cases

| Input | Expected root destination |
|---|---|
| Header `CF-IPCountry: US`, no cookie | `/us/` |
| Header `CF-IPCountry: NG`, no cookie | `/nigeria/` |
| Header `CF-IPCountry: ZA`, no cookie | `/nigeria/` |
| Header `CF-IPCountry: GB`, no cookie | `/international/` |
| Header `CF-IPCountry: ZA`, cookie `raan_market=us` | `/us/` |
| Header `CF-IPCountry: US`, cookie `raan_market=international` | `/international/` |
| No recognised country, no cookie | `/international/` |

Every deployment affecting this flow must also verify the market selector on desktop and mobile, direct navigation to all three market paths, and the absence of redirects on non-root requests.
