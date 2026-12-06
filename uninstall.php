<?php
/**
 * Uninstall Juslintek Backup.
 *
 * Removes plugin options, transients and scheduled events, including the
 * legacy `gratis_backup_*` entries left by earlier pre-release builds.
 */

defined('WP_UNINSTALL_PLUGIN') || exit;
defined('ABSPATH') || exit;

global $wpdb;

$juslintek_backup_patterns = [
    'juslintek!_backup!_%',
    '!_transient!_juslintek!_backup!_%',
    '!_transient!_timeout!_juslintek!_backup!_%',
    'gratis!_backup!_%',
    '!_transient!_gratis!_backup!_%',
    '!_transient!_timeout!_gratis!_backup!_%',
];

foreach ($juslintek_backup_patterns as $juslintek_backup_pattern) {
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s ESCAPE '!'", $juslintek_backup_pattern));
}

wp_clear_scheduled_hook('juslintek_backup_scheduled');
wp_clear_scheduled_hook('gratis_backup_scheduled');
