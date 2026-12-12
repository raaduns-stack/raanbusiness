# Market Routing Specification

**Decision baseline:** 12 December 2026  
**Authority:** CTO-approved Africa URL migration, three-market routing policy and International market scope C.

## Market URL contract

| Display name | Canonical URL path | WordPress page |
|---|---|---|
| Africa | /africa/ | Africa landing page (ID 1689; slug migrated from nigeria) |
| United States | /us/ | Page ID 1835 currently in Trash; route remains reserved |
| International | /international/ | Published International landing page (ID 1836) |

The Africa market's canonical URL is /africa/. The previous /nigeria/ path is legacy-only and must permanently redirect to the equivalent /africa/ path, preserving the remaining path and query string.

The International Get Started intake page is a child of the International landing page (ID 1859) at /international/get-started/.

## Preference precedence

1. A valid saved raan_market cookie (africa, us or international).
2. Country information provided by Cloudflare in CF-IPCountry.
3. If the country header is missing or unrecognised, International is the fallback.

The selector writes one of africa, us or international to raan_market, with a one-year Max-Age, root path, Secure and SameSite=Lax attributes. Manual selection takes priority over IP geolocation.

## Country mapping

- US → United States (/us/).
- African ISO country codes and configured African territories → Africa (/africa/).
- All other codes, empty values and unknown values → International (/international/).

The mapping is IP-geolocation based and is not an exact statement of a visitor's physical location.

## Redirect rules

- Geo-routing applies only to the root path (/).
- Only public GET and HEAD requests are eligible.
- Existing market paths and all other paths are left unchanged.
- Legacy /nigeria/ URLs receive a permanent 301 to the matching /africa/ URL.
- WordPress admin, AJAX, cron, REST requests, previews and WP-CLI are excluded.
- Root market redirect status is 302 while routing remains under validation.
- Query parameters are preserved.
- Root redirect responses are non-cacheable and vary by Cookie and CF-IPCountry.
- HTTPS is used for destinations.

## Market implementation ownership

- Cloudflare provides country metadata.
- raan-cloudflare-market-routing.php decides the root-market redirect and legacy Africa URL redirect.
- raan-market-selector.php presents the selector, writes the saved market cookie and navigates to the selected market homepage.
- raan-international-market.php renders the International landing page, selects the dedicated ElementsKit header (template ID 1856), and provides an International-specific footer.
- International Primary Menu is independent of the Africa navigation menu.
- raan-get-started.php provides the shared secure intake form and routes successful submissions back to the market-specific Get Started page.
- WordPress pages and market-specific templates provide the content and navigation.

## Manual verification cases

| Input | Expected root destination |
|---|---|
| Header CF-IPCountry: US, no cookie | /us/ |
| Header CF-IPCountry: NG, no cookie | /africa/ |
| Header CF-IPCountry: ZA, no cookie | /africa/ |
| Header CF-IPCountry: GB, no cookie | /international/ |
| Header CF-IPCountry: ZA, cookie raan_market=us | /us/ |
| Header CF-IPCountry: US, cookie raan_market=international | /international/ |
| Header CF-IPCountry: US, cookie raan_market=africa | /africa/ |
| No recognised country, no cookie | /international/ |

Also verify /nigeria/ → /africa/, /nigeria/get-started/ → /africa/get-started/, direct navigation to /international/ and /international/get-started/, direct navigation to all three market paths, and no redirects on unrelated paths.

The International landing page is published. The US page (ID 1835) remains in Trash; its route is reserved and its content is not considered live until separately restored and approved.
