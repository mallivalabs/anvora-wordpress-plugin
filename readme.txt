=== Anvora for WordPress ===
Contributors: anvora
Tags: booking, services, privacy, client communication, secure contact
Requires at least: 6.6
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add Anvora booking, service and secure conversation entry points to your WordPress website.

== Description ==

Anvora for WordPress helps professionals and organisations add Anvora-powered booking, service and secure conversation links using shortcodes and Gutenberg blocks.

WordPress acts as the public entry point. Sensitive communication, approvals, bookings, payments and session activity remain inside Anvora.

= Key features =

* Add enquiry, booking, services, join-request and continue buttons.
* Use shortcodes or six native Gutenberg blocks.
* Match your theme with native block design controls.
* Add optional UTM parameters without visitor identifiers.
* Configure public links manually or import them once with an Anvora setup token.

= External service =

The plugin works with manually configured links without making API requests. If an administrator chooses connected setup, the plugin sends the one-time setup token and WordPress site URL to the Anvora Integration Server to retrieve public workspace links. This happens once in WordPress admin. Public pages do not make background or visitor-time requests to Anvora.

Anvora: https://www.anvorahq.com/
Privacy information: https://www.anvorahq.com/privacy-policy
Terms: https://www.anvorahq.com/terms-and-conditions

== Installation ==

1. Install and activate Anvora for WordPress.
2. Open Settings > Anvora.
3. Add your public Anvora links, or paste a one-time setup token supplied by Anvora.
4. Choose labels, style and UTM preferences.
5. Insert an Anvora block or shortcode on a page or post.

== Frequently Asked Questions ==

= Does this plugin store Anvora client messages in WordPress? =

No. It stores only public configuration such as links, labels and display preferences. Sensitive conversations remain inside Anvora.

= Does this plugin require an Anvora account? =

Yes. You need public Anvora links to use the plugin meaningfully.

= Does the plugin process payments or send workflow email? =

No. Payment and workflow notifications happen inside Anvora.

= Does connected setup slow down my website? =

No. The setup exchange happens once in WordPress admin. Blocks and shortcodes render from local public settings with no frontend API request.

== Screenshots ==

1. Anvora settings and optional one-time connection.
2. Anvora blocks in the block editor.
3. Theme-native and optional Anvora style variations.

== Privacy ==

Anvora for WordPress stores public configuration such as Anvora links, button labels and display preferences. It does not store Anvora conversations, session messages, booking records, private notes or client identities in WordPress. If UTM tagging is enabled, the plugin appends campaign parameters to outbound Anvora links for referral attribution.

== Changelog ==

= 0.1.0 =

* Initial shortcode and Gutenberg block release.
* Added manual public-link settings and optional one-time setup import.
