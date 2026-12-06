<?php
/**
 * Uninstall Juslintek Social Share.
 *
 * Removes plugin options and cached share counts, including legacy keys.
 */

defined('ABSPATH') || exit;
defined('WP_UNINSTALL_PLUGIN') || exit;

global $wpdb;

$juslintek_social_patterns = [
    'juslintek!_social!_%',
    '!_transient!_juslintek!_social!_%',
    '!_transient!_timeout!_juslintek!_social!_%',
    'gratis!_social!_%',
    '!_transient!_gratis!_social!_%',
    '!_transient!_timeout!_gratis!_social!_%',
];

foreach ($juslintek_social_patterns as $juslintek_social_pattern) {
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s ESCAPE '!'", $juslintek_social_pattern));
}
