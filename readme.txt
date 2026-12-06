=== Juslintek Social Share ===
Contributors: juslintek
Tags: social sharing, share buttons, social media, sharing, social
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight social sharing buttons with no tracking and no third-party JavaScript.

== Description ==

Lightweight social sharing buttons with no tracking and no third-party JavaScript.

**Features:**

* Share to Facebook, X, LinkedIn, Pinterest and email
* Inline, floating sidebar and shortcode display
* No tracking and no third-party JS SDK
* Optional, provider-driven share counts

**Usage:**

Place buttons manually with the `[juslintek_share]` shortcode. Attributes: `url`, `title`, `networks` (comma list), `label`, `counts` ("1" or "0").

Share counts come from the `juslintek_social_share_count` filter, which receives `null`, the network and the URL and should return an integer or null. Results are cached for one hour.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Configure it from its settings screen in the WordPress admin.

== Frequently Asked Questions ==

= How do I add share counts? =

Hook the `juslintek_social_share_count` filter and return a count for the given network and URL.

= Does this plugin make external HTTP requests? =

No. This plugin runs entirely locally and does not phone home or send analytics.

= Where do I get support? =

Open an issue on the plugin's GitHub repository.

== Changelog ==

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.0.0 =
Initial public release.
