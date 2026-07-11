=== Anvora for WordPress ===
Contributors: anvora
Tags: booking, services, privacy, client communication, secure contact
Requires at least: 6.6
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add Anvora booking, service and sensitive-conversation entry points to your WordPress website.

== Description ==

= Your WordPress site stays public. Sensitive client conversations stay inside Anvora. =

Anvora for WordPress helps professionals and organisations add clear booking, service, enquiry and session entry points to their WordPress websites.

Visitors can discover what you offer on WordPress, then move into Anvora when they are ready to book, ask a sensitive question, view your services or enter a protected workflow.

= Turn your website into a secure entry point =

Many professionals already use WordPress to explain their services, publish content and receive enquiries. Standard forms and generic inboxes, however, are not always the right place for sensitive client conversations.

Anvora for WordPress lets you add clear entry points from your website into Anvora, where bookings, services and sensitive conversations can be handled in a more controlled environment.

* **Add booking entry points.** Place Anvora booking buttons on service pages, landing pages or contact pages.
* **Link to your services.** Send visitors from WordPress to your Anvora services without rebuilding your website.
* **Support private enquiries where enabled.** Give prospective clients a clear way to ask sensitive questions before booking.
* **Guide invited participants.** Link visitors to the appropriate Anvora session or join-request entry point.
* **Keep sensitive work out of WordPress.** Sessions, messages, approvals and sensitive client interactions remain inside Anvora.

= For services where the first conversation matters =

Anvora for WordPress is designed for professionals and organisations that handle private, sensitive or high-trust conversations, including:

* Therapists and counsellors adding booking paths to service pages.
* Coaches and advisors giving prospects a private way to start a conversation.
* Mediators and consultants receiving sensitive pre-engagement questions.
* Organisations offering controlled access to protected sessions or services.
* Charities and support teams directing people into more appropriate communication spaces.

= Blocks and shortcodes =

Use six native Gutenberg blocks:

* Anvora Enquiry
* Anvora Booking
* Anvora Request to Join
* Anvora Services
* Continue in Anvora
* Protected by Anvora Badge

Blocks support your theme's colour, typography, spacing, border and alignment controls. An optional Anvora style is available but is not forced onto your site.

Or use the generic shortcode:

`[anvora_button type="booking"]`

Supported types are `booking`, `services`, `contact` and `session`. Dedicated shortcodes are also available:

`[anvora_enquiry]`

`[anvora_booking]`

`[anvora_join_request]`

`[anvora_services]`

`[anvora_continue]`

`[anvora_privacy_badge]`

Override a button label when needed:

`[anvora_button type="booking" label="Book securely"]`

= Privacy-first by design =

The plugin stores public configuration such as Anvora links, button labels and display preferences.

* No Anvora conversation or session content is stored in WordPress.
* No booking records, enquiry content, private notes or client identities are stored by the plugin.
* No direct connection is made to Anvora's database.
* No tracking pixels, hidden analytics or remote frontend assets are added.
* Optional UTM attribution can be enabled or disabled.
* Public pages render from local WordPress settings without background Anvora requests.

== Installation ==

1. Install and activate Anvora for WordPress.
2. Open **Settings > Anvora**.
3. Add your public Anvora links, or use a one-time setup token supplied by Anvora.
4. Choose your button labels, style and UTM preferences.
5. Add blocks or shortcodes and test every entry point before publishing.

== Frequently Asked Questions ==

= Does this plugin store client messages in WordPress? =

No. The plugin stores public configuration such as links, labels and display preferences. Sensitive conversations remain inside Anvora.

= Do I need an Anvora account? =

Yes. You need Anvora booking, services, enquiry or session links to use the plugin meaningfully. Learn more at https://www.anvorahq.com/.

= Can I add different buttons to different pages? =

Yes. You can place the available blocks and shortcodes on any page or post. Version 0.1 uses one configured destination per entry-point type, while labels and presentation can be adjusted for each placement.

= Can I turn off UTM attribution? =

Yes. UTM tagging is visible in Settings > Anvora and can be disabled. It adds campaign parameters to outbound links for referral attribution; it does not add a tracking pixel or visitor identity.

= Does WordPress connect directly to Anvora's database? =

No. Manual links require no API connection. Optional connected setup communicates only with the Anvora Integration Server and imports public configuration once.

= Is this a booking or messaging system inside WordPress? =

No. WordPress is the entry point. Booking, payment, session and conversation workflows continue inside Anvora.

= Does connected setup slow down public pages? =

No. Connected setup imports public links during an administrator action. Blocks and shortcodes then render from local WordPress settings without visitor-time Anvora requests.

== External Service ==

The plugin works with manually configured links without contacting an external API. If an administrator chooses connected setup, the plugin sends the one-time setup value and WordPress site URL to the Anvora Integration Server to retrieve public workspace links. This happens only when the administrator submits the connection form.

Anvora service: https://www.anvorahq.com/

Privacy information: https://www.anvorahq.com/privacy-policy

Terms: https://www.anvorahq.com/terms-and-conditions

== Screenshots ==

1. Anvora settings and optional one-time connection.
2. Anvora blocks in the block editor.
3. Theme-native and optional Anvora style variations.

== Privacy ==

Anvora for WordPress stores public configuration such as Anvora links, button labels and display preferences. It does not store Anvora conversations, session messages, booking records, private notes or client identities in WordPress. If UTM tagging is enabled, the plugin appends campaign parameters to outbound Anvora links for referral attribution.

== Get Started ==

Download the latest release: https://github.com/mallivalabs/anvora-wordpress-plugin/releases

Learn more about Anvora: https://www.anvorahq.com/

== Changelog ==

= 0.1.0 =

* Initial shortcode and Gutenberg block release.
* Added manual public-link settings and optional one-time setup import.
