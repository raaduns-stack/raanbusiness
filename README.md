# Raa Business Solutions — Website Source

This repository is the version-controlled source for the **custom RaaDuns code** deployed to [raanbusiness.com](https://raanbusiness.com).

## Scope

The repository intentionally tracks only project-owned code and engineering documentation:

- RaaDuns WordPress must-use plugins in `wp-content/mu-plugins/`.
- Their explicitly owned PHP template in `wp-content/mu-plugins/templates/`.
- Architecture, routing, release and backup documentation.

It does **not** contain WordPress core, third-party plugins or themes, uploads, database exports, production credentials, server configuration, generated caches or user-submitted data. WordPress content, Elementor page-builder data, menus and settings are stored in the production database and are backed up separately.

## Current production stack

- WordPress 7.1.5
- PHP CLI 8.1.2 (server-side PHP handler should be checked separately before runtime-specific changes)
- MySQL 8.0.46
- Active theme: Hello Elementor 3.5.1
- Page builder: Elementor / Elementor Pro, with ElementsKit
- Hosting: Ubuntu 22.04 on the Contabo VPS managed through FastPanel
- Edge/DNS: Cloudflare

## Market routing

The homepage is routed using Cloudflare's `CF-IPCountry` request header and the visitor's saved `raan_market` cookie. Manual selection takes priority over country detection.

| Market | URL |
|---|---|
| Africa | `/nigeria/` (retained as the canonical path by CTO decision) |
| United States | `/us/` |
| International | `/international/` |

Only requests to the root path are geo-routed. See [Market routing](docs/MARKET-ROUTING.md).

## Engineering rules

1. Treat this repository as the source of truth for custom PHP source.
2. Do not put credentials, database dumps, customer data or uploaded media in Git.
3. Back up the full site and database before production changes.
4. Validate PHP syntax and the affected WordPress/browser flows before deployment.
5. Make the smallest isolated change possible. Do not edit vendor files in WordPress core, themes or plugins to implement project features.
6. Do not deploy directly from an unreviewed working tree. Record the change in Git and verify the production result.
7. CTO approval governs architectural or scope decisions.

## Repository status

This baseline captures the live custom MU-plugin source as inspected on 12 December 2026. It is a source-control baseline, not a full WordPress migration package or automated CI/CD deployment pipeline.

See [Architecture](docs/ARCHITECTURE.md), [Operations](docs/OPERATIONS.md) and [Market routing](docs/MARKET-ROUTING.md).
