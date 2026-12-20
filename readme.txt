=== Design Cart Xmas ===
Contributors: designcart, pawelnosko
Tags: christmas, xmas, popup, card, holiday
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Christmas card popup with an animated origami scene, snow and parallax.

== Description ==

Design Cart Xmas adds a festive Christmas card popup to your website. It shows a full origami scene with paper trees, gifts, a reindeer, mountains, snow and parallax animation.

Features:

* Enable or disable the Christmas card
* Show it on all pages or on the home page only
* Opening frequency: once (default) or always
* Opening delay in milliseconds
* Content for each language: kicker, title, wishes text and CTA button text
* CTA action: close the popup or open a URL (separate URL for each language)
* Typography for the title, wishes text and CTA button: font family, size, weight, color, alignment and uppercase
* Multilingual support for Polylang and WPML; uses the site language when no multilingual plugin is active

The admin panel uses the Design Cart DC Interface (super_form).

Author: Paweł Nosko — https://www.designcart.pl/pawel-nosko.html
Company: Design Cart — https://www.designcart.pl/

== Installation ==

1. Upload the `design-cart-xmas` folder to `/wp-content/plugins/`.
2. Activate the plugin on the Plugins screen.
3. Open the **Design Cart Xmas** menu in the admin sidebar and use the dashboard tiles or the Settings screen.

== Frequently Asked Questions ==

= How does the "Once" option work? =

The choice is stored in the browser localStorage with a cookie fallback, so the card opens once per browser.

= How do I change the content language? =

The Content tab includes a language switcher. Languages are detected automatically from Polylang or WPML. Without a multilingual plugin the site language is used.

== Changelog ==

= 1.0.2 =
* Plugin Check compliance fixes.
* Unique storage key per site for the "once" option.

= 1.0.1 =
* Unique storage key per site for the "once" option.

= 1.0.0 =
* Initial release.
