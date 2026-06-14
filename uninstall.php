<?php
/**
 * Uninstall CC Cookies Visitor Counter.
 *
 * @package CC_Cookies_Visitor_Counter
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

$cccvc_table = esc_sql($wpdb->prefix . 'cc_cookie_visitors');

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
$wpdb->query("DROP TABLE IF EXISTS {$cccvc_table}");
