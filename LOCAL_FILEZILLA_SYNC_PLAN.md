# THESTITCH Local Sync Plan (FileZilla → XAMPP)

## Goal

Rebuild a stable local copy of production in `/Applications/XAMPP/xamppfiles/htdocs/THESTITCH` with correct files, database, and permissions.

## 1) What to download from production via FileZilla

### Required (must-have)

- `wp-content/plugins/` (all plugin folders)
- `wp-content/themes/` (all active/custom themes)
- `wp-content/uploads/` (media library files)
- `wp-content/mu-plugins/` (if exists)
- `wp-content/object-cache.php` (only if used on production)
- `wp-content/advanced-cache.php` (if exists)
- `wp-content/.litespeed_conf.dat` (if LiteSpeed is used)
- `.htaccess`
- `wp-config.php` (for reference only — do **not** copy credentials blindly)

### Optional (nice-to-have)

- `wp-content/cache/` (usually skip for local)
- custom root files (if production has them): `robots.txt`, custom PHP endpoints, integration scripts

## 2) Database export from production

- Export full SQL from production phpMyAdmin (or host panel):
  - include all tables
  - include `DROP TABLE / CREATE TABLE / INSERT`
  - save as UTF-8 SQL file

## 3) Place files locally (XAMPP)

Local path:

- `/Applications/XAMPP/xamppfiles/htdocs/THESTITCH`

Copy into local:

- overwrite `wp-content/plugins/`
- overwrite `wp-content/themes/`
- overwrite `wp-content/uploads/`
- copy any required drop-ins (`object-cache.php`, `advanced-cache.php`) only if their plugin exists locally

## 4) Import production DB locally

1. Open local phpMyAdmin.
2. Import the SQL into DB: `u989225613_xVdVL`.
3. Confirm table prefix matches `wp_` (or adjust `wp-config.php` `$table_prefix`).

## 5) Local URL fixes (important)

Update local DB values:

- `siteurl` → `http://localhost/THESTITCH`
- `home` → `http://localhost/THESTITCH`

Also search/replace serialized URLs if needed:

- from `https://thestitch.ai`
- to `http://localhost/THESTITCH`

## 6) Permission fixes for XAMPP (macOS)

Apache worker runs as `daemon`, so ensure writable folders:

- `wp-content/uploads`
- `wp-content/upgrade`
- `wp-content/plugins` (for plugin install/update)

Current local-safe dev commands (already used here):

- set writable for uploads/upgrade/plugins directories and contents

## 7) Plugin recovery order (recommended)

1. Activate **Elementor (free)** first.
2. Install/activate **Elementor Pro** from a clean ZIP that matches your production setup.
3. Activate remaining plugins one-by-one.
4. If critical error appears, identify the last activated plugin.

## 8) Final verification checklist

- [ ] Frontend loads (`http://localhost/THESTITCH/`)
- [ ] Admin loads (`/wp-admin`)
- [ ] Media upload works
- [ ] Header/footer render correctly
- [ ] Permalinks saved once in Settings → Permalinks
- [ ] No new PHP fatal errors in XAMPP `php_error_log`

## 9) Notes for this local instance

- All plugins were intentionally removed and deactivated to recover from critical errors.
- Re-syncing plugins from production + clean Elementor Pro reinstall is required for full feature parity.
