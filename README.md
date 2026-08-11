# Ultra Cache Cleaner Pro

All-in-one WordPress cache cleaner plugin with a modern admin UI. Clears every cache layer a WordPress site typically accumulates — object cache, transients, database bloat, filesystem cache, OPcache, APCu, PHP sessions, and rewrite rules — from a single dashboard, plus optional daily auto-clean scheduling.

## Features

- **One-click Super Clean** — runs every cleanup layer in a single pass
- **Granular controls** — trigger any individual cleanup step on its own (Advanced tab)
- **Object cache flush** — supports both internal WordPress cache and external stores (Memcached/Redis)
- **Database cleanup** — removes post revisions, auto-drafts, trashed posts, spam/trash comments, and orphaned meta, then optimizes all tables
- **Transient cleanup** — deletes expired transients and their orphaned timeout records
- **Filesystem cache purge** — clears common cache directories (`/cache/`, `/et-cache/`, `/wfcache/`, etc.)
- **OPcache & APCu reset** — resets PHP-level caches when the extensions are available
- **Session cleanup** — removes stale PHP session files
- **Rewrite rules flush** — rebuilds permalink rules
- **Browser cache busting** — bumps an asset version number for cache-busting purposes
- **Daily auto-clean scheduler** — configurable time, runs via WP-Cron
- **Activity log** — keeps a running history of every cleanup action
- **Admin bar shortcut** — one click from anywhere in wp-admin
- **Dashboard widget** — quick cache status overview on the main WP dashboard

## Installation

1. Download the latest release ZIP.
2. In your WordPress admin, go to **Plugins → Add New → Upload Plugin**.
3. Select the ZIP file and click **Install Now**.
4. Activate the plugin.
5. Open **Ultra Cache** from the admin menu to get started.

## Usage

- **Dashboard tab** — shows current cache status and the one-click Super Clean button.
- **Advanced Clean tab** — run any single cleanup step individually.
- **Auto Schedule tab** — enable and configure a daily automatic cleanup time.
- **Activity Logs tab** — review the history of cleanup runs.

## Requirements

- PHP 7.4 or higher
- WordPress 5.8 or higher

## Notes

- Database cleanup permanently deletes trashed posts and spam/trash comments — review your trash before running it if you need to recover anything.
- OPcache and APCu controls only take effect if those PHP extensions are installed and enabled on your server; otherwise they report as inactive with no effect.

## License

GPL v2 or later — see [LICENSE](LICENSE).

## Author

Byot36
