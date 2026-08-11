# ⚡ Ultra Cache Cleaner

**The all-in-one WordPress cache cleaner.** One dashboard, every cache layer, zero guesswork.

[![License: GPL v2](https://img.shields.io/badge/license-GPL%20v2-blue.svg)](LICENSE)
[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759b.svg)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)](https://php.net)
[![Version](https://img.shields.io/badge/version-1.0.0-success.svg)](#)

Most cache plugins clean one layer and call it a day. Ultra Cache Cleaner goes further: object cache, transients, database bloat, filesystem cache, OPcache, APCu, PHP sessions, and rewrite rules — all from a single modern dashboard, with one-click "Super Clean" or granular per-layer control.

---

## 📋 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [Installation](#-installation)
- [Usage](#-usage)
- [Requirements](#-requirements)
- [FAQ](#-faq)
- [Contributing](#-contributing)
- [License](#-license)

---

## ✨ Features

| Layer | What it does |
|---|---|
| 🚀 **Super Clean** | Runs every cleanup step below in a single click |
| 🗂️ **Object Cache** | Flushes internal cache or external stores (Memcached/Redis) |
| 📦 **Transients** | Deletes expired transients and orphaned timeout records |
| 🗃️ **Database** | Clears revisions, auto-drafts, trash, spam comments, orphaned meta — then optimizes every table |
| 📁 **Filesystem Cache** | Purges common cache directories (`/cache/`, `/et-cache/`, `/wfcache/`, etc.) |
| ⚙️ **OPcache** | Resets compiled PHP bytecode |
| 💨 **APCu** | Clears the APCu user cache |
| 🔒 **Sessions** | Removes stale PHP session files |
| 🔗 **Rewrite Rules** | Rebuilds permalink structure |
| 🎨 **Browser Buster** | Bumps asset versioning for cache-busting |

Plus:

- ⏰ **Daily auto-clean scheduler** — pick a time, WP-Cron handles the rest
- 📋 **Activity log** — full history of every cleanup run
- 🧭 **Admin bar shortcut** — clean cache from anywhere in wp-admin
- 📊 **Dashboard widget** — cache status at a glance

## 🖼️ Screenshots

| Dashboard | Advanced Clean |
|---|---|
| One-click Super Clean with live cache status | Trigger any single layer independently |

## 📥 Installation

1. Download this repository as a ZIP (**Code → Download ZIP**).
2. In WordPress admin: **Plugins → Add New → Upload Plugin**.
3. Select the ZIP and click **Install Now**, then **Activate**.
4. Open **Ultra Cache** from the admin sidebar.

## 🚀 Usage

- **Dashboard** — live cache status + one-click Super Clean.
- **Advanced Clean** — run any single cleanup layer on its own.
- **Auto Schedule** — enable and set a daily auto-clean time.
- **Activity Logs** — review the history of every cleanup run.

## ✅ Requirements

- PHP **7.4+**
- WordPress **5.8+**

## ❓ FAQ

**Is the database cleanup safe?**
It permanently deletes trashed posts and spam/trashed comments as part of the standard cleanup. Review your trash first if you need to recover anything — this step is irreversible by design.

**Why do OPcache/APCu show "Inactive"?**
Those controls only take effect if the corresponding PHP extension is installed and enabled on your server. If your host doesn't provide them, the badge reports "Inactive" and the action safely no-ops.

**Does it work with Redis/Memcached?**
Yes — the Object Cache action flushes whatever object cache backend WordPress is currently using, external or internal.

## 🤝 Contributing

Issues and pull requests are welcome. If you're filing a bug, please include your PHP/WordPress version and steps to reproduce.

## 📄 License

Released under the [GPL v2 or later](LICENSE).

---

Made by [Byot36](https://github.com/Byot3711)
