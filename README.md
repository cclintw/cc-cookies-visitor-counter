# CC Cookies Visitor Counter

CC Cookies Visitor Counter is a lightweight WordPress plugin that counts daily unique visitors with a first-party browser cookie UUID.

## Shortcodes

- `[cc_visitor_count]` displays total daily visitor records.
- `[cc_visitor_today]` displays today's unique visitor count.

## Privacy

The plugin stores:

- visitor UUID
- visit date
- visit time

It does not store IP addresses, user agent strings, referrers, or profile data.

## Development Notes

The frontend script creates or reads the `cc_cvc_visitor_id` cookie and records visits through `admin-ajax.php`.
