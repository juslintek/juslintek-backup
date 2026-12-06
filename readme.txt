=== Juslintek Backup ===
Contributors: juslintek
Tags: backup, restore, migration, database backup, download
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Stream-first WordPress backup engine. Chunked, hashed, never loads full backups into memory.

== Description ==

Juslintek Backup creates database and uploads backups in chunks and records a hash for every file, so large sites can be backed up without loading a whole backup into memory. Backups can be run on demand, on a WP-Cron schedule, from WP-CLI, or automatically before plugin and theme updates.

**Features:**

* Database, uploads and full backups
* Scheduled backups with configurable frequency and retention
* One-click backup download
* Restore with path-traversal protection and manifest hash verification
* Pre-update snapshots
* WP-CLI commands (`wp juslintek-backup ...`)

**Database backup methods and server requirements**

* MySQL / MariaDB: the plugin runs `mysqldump` through PHP `exec()`. The database password is passed to the process in the `MYSQL_PWD` environment variable, not on the command line, and all arguments are shell-escaped. If `exec()` is disabled on your host, the database dump is skipped gracefully and no command is run.
* SQLite (for example the SQLite Database Integration plugin): the plugin uses PDO with the `pdo_sqlite` driver to make a consistent copy with `VACUUM INTO` and to verify it with `PRAGMA integrity_check`.

**Where files are stored**

Backups are written only to your own server:

* `wp-content/juslintek-backups/` for backup archives
* `wp-content/juslintek-backup-manifests/` for per-backup manifests with file hashes

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Configure it from its settings screen in the WordPress admin.

== Frequently Asked Questions ==

= Does this plugin make external HTTP requests? =

No. It runs entirely locally and does not send analytics or contact external services.

= Does it need exec() or mysqldump? =

Only for MySQL / MariaDB database dumps. Without `exec()` or `mysqldump` the database part is skipped. SQLite sites need the `pdo_sqlite` PHP extension instead.

= Where do I get support? =

Open an issue on the plugin's GitHub repository: https://github.com/juslintek/juslintek-backup

== Changelog ==

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.0.0 =
Initial public release.
