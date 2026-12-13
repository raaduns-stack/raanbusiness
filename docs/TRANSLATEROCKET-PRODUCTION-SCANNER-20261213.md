# Production Automated Translation Text Scanner Deployment

**Date:** 13 December 2026  
**Status:** Deployed and verified  
**Scope:** Automatic source-text extraction only. No translated language has been published.

## Deployment summary

TranslateRocket 1.8.86 and the RaaDuns canonical scanner are deployed on the production WordPress site.

The scanner uses the Raa Discovery Platform's canonical market inventory. Its allowlist is restricted to:

- Africa: 43 canonical URLs.
- International: 2 canonical URLs.
- United States: excluded.
- Legacy duplicates and public archives: excluded.

The scanner obtains its URL list from `raan_discovery_get_ids()` and confirms each record with the discovery indexability rules before requesting it.

## Production PHP handler

TranslateRocket requires `DOMDocument`. The original production Apache PHP handler did not load the DOM extension, so the first collection request failed. The site-specific handler was changed to the existing PHP 8.1 FastCGI runtime used by staging.

- Runtime: PHP 8.1.34, CGI/FastCGI.
- Interpreter: `/opt/php81/bin/php-cgi`.
- Verified extensions: DOM (`DOMDocument`), mbstring, curl and XML.
- Site wrapper: `/var/www/raanbusiness_usr55/data/php-bin/raanbusiness.com/php`.
- Apache handler: `mod_fcgid`, `SuexecUserGroup`, `FcgidWrapper` and `SetHandler fcgid-script`.
- The change is scoped to the `raanbusiness.com` Apache virtual host. Shared PHP packages and other websites were not modified.

The production Apache virtual-host backup is stored at:

`/var/backups/raanbusiness/production-translaterocket-scanner-20261213/server-config-before-fcgi/raanbusiness.com.conf`

## Scanner behaviour

Project-owned MU plugin:

`wp-content/mu-plugins/raan-translaterocket-canonical-scanner.php`

The plugin provides the WP-CLI command:

```sh
wp raan-translations scan --market=all --dry-run
wp raan-translations scan --market=all
```

Optional flags include `--market=africa`, `--market=international` and `--limit=N`.

The scanner sends signed TranslateRocket guest-scan requests only to approved canonical URLs. It also queues re-scans when approved pages are saved, their market assignment changes, global Elementor templates are saved, or navigation menus change. The queue is processed through WordPress cron.

The scanner does not translate text. It stores source strings and creates empty language placeholders for the configured target languages.

## Production scan results

The production scan completed on 13 December 2026.

| Measure | Verified result |
|---|---:|
| Canonical URLs selected | 45 |
| URLs scanned successfully | 45 |
| Failed requests | 0 |
| Africa URLs | 43 |
| International URLs | 2 |
| Distinct source strings | 4,139 |
| Page-level string occurrences | 10,473 |
| Translation placeholder rows | 16,556 |

Each configured target language has 4,139 placeholder rows:

| Language | Rows | Non-empty translations | Nonzero status | Provider assigned |
|---|---:|---:|---:|---:|
| French (fr) | 4,139 | 0 | 0 | 0 |
| Arabic (ar) | 4,139 | 0 | 0 | 0 |
| Spanish (es) | 4,139 | 0 | 0 | 0 |
| Portuguese (pt) | 4,139 | 0 | 0 | 0 |

The 16,556 rows are four empty placeholders per source string. They are not machine translations.

## Public-language safeguards

Production TranslateRocket settings:

- Source language: English.
- Target languages: French, Arabic, Spanish and Portuguese.
- All four target languages remain offline.
- `serve_mode=admins`.
- `auto_online=0`.
- `auto_redirect=0`.
- `collect_from_visitors=0`.
- Active translation provider: none.
- Provider API keys: blank.
- Public language list for anonymous visitors: English only.

Verified Africa and International pages return HTTP 200. Requests to the four offline language prefixes resolve back to the corresponding English URL. No target language has been published and no language switcher was enabled through this deployment.

## Backup

A production database export, full document-root archive, pre-deployment plugin inventory and checksums are stored under:

`/var/backups/raanbusiness/production-translaterocket-scanner-20261213/`

The database and archive checksum verification passed. The backup directory is protected from public access.

## Source control

The canonical scanner is committed to the `main` branch of `raaduns-stack/raanbusiness`. The production MU plugin is project-owned; TranslateRocket remains a vendor plugin and is not part of the source repository.

## Operational rule

Publishing or enabling any target language is a separate CTO decision. Source extraction, new-string collection and translation publication must remain separate operations.
