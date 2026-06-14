=== CC Cookies Visitor Counter ===
Contributors: cclin
Tags: visitor counter, analytics, statistics, shortcode, cookies
Requires at least: 6.8
Tested up to: 6.8.3
Requires PHP: 8.3
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Count daily unique visitors with a browser cookie UUID and display total or today counts with simple shortcodes.

== Description ==

CC Cookies Visitor Counter is a lightweight visitor counter for WordPress sites that need a simple daily unique visitor count without a third-party analytics service.

The plugin stores a random browser UUID in a first-party cookie and records one visit per visitor per day. It does not identify real people, collect names, or connect data to WordPress user accounts.

= Key Features =

* Count one visit per browser UUID per day.
* Display total daily visitor records with `[cc_visitor_count]`.
* Display today's unique visitor count with `[cc_visitor_today]`.
* Browser-side counting works independently from where the shortcode is displayed.
* No third-party services or remote scripts.
* Lightweight database table with a unique visitor/date index.

= Privacy Notes =

This plugin creates a first-party cookie named `cc_cvc_visitor_id` that stores a random UUID for visitor counting. The cookie is used only to avoid counting the same browser more than once per day.

The plugin stores the UUID, visit date, and visit time in the WordPress database. It does not store IP addresses, user agent strings, referrers, or personal profile data.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`.
2. Activate the plugin through the Plugins screen in WordPress.
3. Add `[cc_visitor_count]` where you want to display the total count.
4. Add `[cc_visitor_today]` where you want to display today's count.

== Frequently Asked Questions ==

= Does the cookie reset every day? =

No. The cookie lasts for one year. The database uses visitor UUID plus date as a unique key, so the same browser can be counted again on the next day.

= Does clearing cookies increase the count? =

Yes. Clearing cookies causes the browser to receive a new visitor UUID, so the next visit is counted as a new visitor.

= Does the shortcode need to be in the footer for counting to work? =

No. The shortcode only displays counts. Counting is handled by a frontend script loaded through WordPress.

= Does this track page views? =

No. This plugin counts daily unique visitors. Page view tracking should be implemented separately if needed.

= Does this require user login? =

No. It uses a first-party browser cookie and works for logged-in and logged-out visitors.

== Screenshots ==

1. Visitor counts displayed with shortcodes in a theme footer.

== Changelog ==

= 1.0.0 =
* Initial WordPress.org-ready release.
* Added daily unique visitor table.
* Added frontend browser UUID counting through AJAX.
* Added total and today count shortcodes.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
