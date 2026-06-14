<?php
/**
 * Plugin Name:       CC Cookies Visitor Counter
 * Plugin URI:        https://cclin.cc/
 * Description:       Count daily unique visitors with a browser cookie UUID and display total or today counts with shortcodes.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      8.3
 * Author:            cclin
 * Author URI:        https://cclin.cc/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       cc-cookies-visitor-counter
 * Domain Path:       /languages
 *
 * @package CC_Cookies_Visitor_Counter
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CCCVC_VERSION', '1.0.0');
define('CCCVC_PLUGIN_FILE', __FILE__);
define('CCCVC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CCCVC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CCCVC_COOKIE_NAME', 'cc_cvc_visitor_id');

register_activation_hook(__FILE__, 'cccvc_create_table');
add_action('wp_enqueue_scripts', 'cccvc_enqueue_scripts');
add_action('wp_ajax_cccvc_count_browser_visitor', 'cccvc_ajax_count_browser_visitor');
add_action('wp_ajax_nopriv_cccvc_count_browser_visitor', 'cccvc_ajax_count_browser_visitor');
add_shortcode('cc_visitor_count', 'cccvc_shortcode_total');
add_shortcode('cc_visitor_today', 'cccvc_shortcode_today');

/**
 * Create the visitor table on activation.
 */
function cccvc_create_table() {
    global $wpdb;

    $table = $wpdb->prefix . 'cc_cookie_visitors';
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        visitor_id VARCHAR(64) NOT NULL,
        visit_date DATE NOT NULL,
        visit_time DATETIME NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY visitor_date (visitor_id, visit_date)
    ) $charset;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}

/**
 * Enqueue the browser-side visitor counter.
 */
function cccvc_enqueue_scripts() {
    if (is_admin()) {
        return;
    }

    wp_enqueue_script(
        'cc-cookies-visitor-counter',
        CCCVC_PLUGIN_URL . 'assets/js/browser-counter.js',
        array(),
        CCCVC_VERSION,
        true
    );

    wp_localize_script(
        'cc-cookies-visitor-counter',
        'cccvcCounter',
        array(
            'ajaxUrl'    => admin_url('admin-ajax.php'),
            'nonce'      => wp_create_nonce('cccvc_count_visitor'),
            'cookieName' => CCCVC_COOKIE_NAME,
            'action'     => 'cccvc_count_browser_visitor',
        )
    );
}

/**
 * Insert a daily visit for one browser visitor.
 *
 * @param string $visitor_id UUID stored in the visitor cookie.
 * @return bool
 */
function cccvc_insert_visit($visitor_id) {
    if (!wp_is_uuid($visitor_id)) return false;

    global $wpdb;

    $table = esc_sql($wpdb->prefix . 'cc_cookie_visitors');
    $today = current_time('Y-m-d');
    $now = current_time('mysql');

    // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    $exists = (int) $wpdb->get_var(
        $wpdb->prepare(
            "SELECT id FROM $table WHERE visitor_id = %s AND visit_date = %s LIMIT 1",
            $visitor_id,
            $today
        )
    );
    // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

    if ($exists) return true;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
    return false !== $wpdb->insert(
        $table,
        array(
            'visitor_id' => $visitor_id,
            'visit_date' => $today,
            'visit_time' => $now,
        ),
        array('%s', '%s', '%s')
    );
}

/**
 * AJAX endpoint used by the browser to record a daily visit.
 */
function cccvc_ajax_count_browser_visitor() {
    check_ajax_referer('cccvc_count_visitor', 'nonce');

    $visitor_id = isset($_POST['visitor_id'])
        ? sanitize_text_field(wp_unslash($_POST['visitor_id']))
        : '';

    if (!wp_is_uuid($visitor_id)) {
        wp_send_json_error(
            array(
                'message' => __('Invalid visitor id.', 'cc-cookies-visitor-counter'),
            ),
            400
        );
    }

    cccvc_insert_visit($visitor_id);

    wp_send_json_success(array(
        'total' => cccvc_get_total_count(),
        'today' => cccvc_get_today_count(),
    ));
}

/**
 * Render total visitor count shortcode.
 *
 * @return string
 */
function cccvc_shortcode_total() {
    return '<span class="cccvc-total-count">' . esc_html(number_format(cccvc_get_total_count())) . '</span>';
}

/**
 * Render today visitor count shortcode.
 *
 * @return string
 */
function cccvc_shortcode_today() {
    return '<span class="cccvc-today-count">' . esc_html(number_format(cccvc_get_today_count())) . '</span>';
}

/**
 * Get total daily visitor records.
 *
 * @return int
 */
function cccvc_get_total_count() {
    global $wpdb;

    $table = esc_sql($wpdb->prefix . 'cc_cookie_visitors');

    // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    return (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
    // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/**
 * Get today's unique visitor count.
 *
 * @return int
 */
function cccvc_get_today_count() {
    global $wpdb;

    $table = esc_sql($wpdb->prefix . 'cc_cookie_visitors');
    $today = current_time('Y-m-d');

    // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    return (int) $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE visit_date = %s",
            $today
        )
    );
    // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}
