# Source Control, Deployment and Backup Operations

## Source control

- Canonical repository: https://github.com/raaduns-stack/raanbusiness
- Default branch: `main`
- The repository is currently public. Never commit secrets, credentials, database exports, personal data, customer requests, or private server configuration.
- Commit only project-owned RaaDuns MU-plugin source, explicitly owned templates, and engineering documentation.
- WordPress core, vendor plugins/themes, uploads, caches, generated assets and database contents are excluded.

This repository baseline is a source-code baseline. It does not make WordPress database content or uploads reproducible from Git alone.

## Change workflow

1. Read the relevant source and this documentation before editing.
2. Record the current production state and make a protected backup before any production modification.
3. Make the smallest change in the relevant project-owned MU-plugin or template.
4. Run `php -l` against every changed PHP file.
5. Run the relevant WordPress CLI tests and HTTP/browser checks.
6. Record the change in Git with a clear commit message.
7. Deploy only the reviewed commit to the production path.
8. Verify the affected desktop/mobile pages and related routes on the live site.
9. Keep the backup until the change has passed verification.

No automated CI/CD deployment pipeline is configured by this baseline.

## Production environment

- Host: `mail.quicrefill.com`
- OS: Ubuntu 22.04
- Website root: `/var/www/raanbusiness_usr55/data/www/raanbusiness.com`
- WordPress content root: `wp-content`
- Custom MU-plugin directory: `wp-content/mu-plugins`

Use the WordPress site account for deployment file ownership. Do not change FastPanel-managed web-server configuration directly as part of routine site-source changes.

### Git checkout placement

The working tree is the WordPress document root, but the Git metadata is deliberately stored outside the public web root to prevent repository information from being served over HTTP:

- Git directory: `/var/www/raanbusiness_usr55/data/raanbusiness.git`
- Working tree: `/var/www/raanbusiness_usr55/data/www/raanbusiness.com`
- Git helper: `/var/www/raanbusiness_usr55/data/raanbusiness-git`

Run Git operations as the site account through the helper, for example:

```sh
sudo -u raanbusiness_usr55 /var/www/raanbusiness_usr55/data/raanbusiness-git status --short --branch
sudo -u raanbusiness_usr55 /var/www/raanbusiness_usr55/data/raanbusiness-git log -1 --oneline
```

Do not create a `.git` directory or pointer file inside the public document root. Verify that `/.git/config`, `/.git/HEAD` and `/.git/index` are not publicly accessible after any repository-layout change.

## Backups

Protected backups belong outside the public document root, under `/var/backups/raanbusiness/`. A production baseline should contain:

- A complete WordPress document-root/files archive.
- A WordPress database export.
- A timestamped manifest.
- SHA-256 checksums for the exported files.

Backups must be stored with restrictive permissions and must never be committed to GitHub. The database and uploads are necessary to restore the complete site; neither is included in this source repository.

## Verification commands

From the production document root:

```sh
php -l wp-content/mu-plugins/raan-cloudflare-market-routing.php
wp --skip-plugins eval 'echo raan_cloudflare_resolve_market(), PHP_EOL;'
```

Use the test values and route expectations in [Market routing](MARKET-ROUTING.md). Do not run destructive database or filesystem operations as part of routine validation.
