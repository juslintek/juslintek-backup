# Juslintek Backup

Stream-first WordPress backup engine. More plugins: [superglobalsdevelopment.com/wordpress-plugins](https://superglobalsdevelopment.com/wordpress-plugins/).

## Features
- Chunked streaming (never loads a full backup into memory)
- Hash-while-streaming integrity verification (per-file manifests)
- Local filesystem destination (`wp-content/juslintek-backups/`)
- Backup types: database, uploads, full
- Scheduled backups via WP-Cron with retention
- On-demand backup, download and restore from the admin screen
- WP-CLI: `wp juslintek-backup ...`
- Pre-update snapshots
- MySQL/MariaDB via `mysqldump` (needs `exec()`), SQLite via PDO `VACUUM INTO`

## Documentation
See the [Juslintek Backup documentation](https://superglobalsdevelopment.com/wordpress-plugins/docs/juslintek-backup/).

## License
GPL-2.0-or-later
