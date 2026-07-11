# Anvora for WordPress

## Your WordPress site stays public. Sensitive client conversations stay inside Anvora.

Anvora for WordPress helps professionals and organisations add clear booking, service, enquiry and session entry points to their WordPress websites.

Visitors can discover what you offer on WordPress, then move into Anvora when they are ready to book, ask a sensitive question, view your services or enter a protected workflow.

[Install the plugin](https://github.com/mallivalabs/anvora-wordpress-plugin/releases) · [Learn more about Anvora](https://www.anvorahq.com/)

## Turn your website into a secure entry point

Many professionals already use WordPress to explain their services, publish content and receive enquiries. Standard forms and generic inboxes, however, are not always the right place for sensitive client conversations.

Anvora for WordPress lets you add clear entry points from your website into Anvora, where bookings, services and sensitive conversations can be handled in a more controlled environment.

| What you can add | How it helps |
| --- | --- |
| **Booking entry points** | Place Anvora booking buttons on service pages, landing pages or contact pages so visitors can move into your booking flow. |
| **Links to your services** | Send visitors from WordPress to your Anvora services without rebuilding your website. |
| **Private enquiry entry points** | Where enabled in Anvora, give prospective clients a clear way to ask sensitive questions before booking. |
| **Session and join-request paths** | Direct invited participants to the appropriate Anvora session entry point. |
| **Continue in Anvora** | Give existing users a clear route back to Anvora. |

WordPress remains the public entry point. Sessions, messages, approvals and sensitive client interactions remain inside Anvora.

## For services where the first conversation matters

Anvora for WordPress is designed for professionals and organisations that handle private, sensitive or high-trust conversations, including:

- Therapists and counsellors adding booking paths to service pages.
- Coaches and advisors giving prospects a private way to start a conversation.
- Mediators and consultants receiving sensitive pre-engagement questions.
- Organisations offering controlled access to protected sessions or services.
- Charities and support teams directing people into more appropriate communication spaces.

## Add Anvora with blocks or shortcodes

### 1. Configure your Anvora links

Open **Settings → Anvora** and add your booking, services, enquiry, session and continue links. You can also use a one-time setup token supplied by Anvora to import available public workspace links.

### 2. Add a Gutenberg block

Choose from six blocks in the WordPress editor:

- Anvora Enquiry
- Anvora Booking
- Anvora Request to Join
- Anvora Services
- Continue in Anvora
- Protected by Anvora Badge

The blocks support your theme's colour, typography, spacing, border and alignment controls. An optional Anvora style is available, but it is not forced onto your site.

### 3. Or use a shortcode

Add buttons to any page, post or compatible widget area:

```text
[anvora_button type="booking"]
[anvora_button type="services"]
[anvora_button type="contact"]
[anvora_button type="session"]
```

You can also use the dedicated shortcodes:

```text
[anvora_enquiry]
[anvora_booking]
[anvora_join_request]
[anvora_services]
[anvora_continue]
[anvora_privacy_badge]
```

Override a label when you need page-specific copy:

```text
[anvora_button type="booking" label="Book securely"]
```

### 4. Visitors continue in Anvora

When a visitor selects an entry point, they are sent to the configured Anvora page or workflow. WordPress does not receive or store what they submit inside Anvora.

## Privacy-first by design

Anvora for WordPress is intentionally lightweight. It stores public configuration such as Anvora links, button labels and display preferences.

- No Anvora conversation or session content is stored in WordPress.
- No booking records, enquiry content, private notes or client identities are stored by the plugin.
- No direct connection is made to Anvora's database.
- No tracking pixels, hidden analytics or remote frontend assets are added.
- Optional UTM attribution can be enabled or disabled.
- Public pages render from local WordPress settings without background Anvora requests.

Read the full [security and privacy overview](docs/security-and-privacy.md).

## Setup takes a few minutes

1. [Download the latest plugin release](https://github.com/mallivalabs/anvora-wordpress-plugin/releases).
2. Install and activate **Anvora for WordPress**.
3. Open **Settings → Anvora** and add your public Anvora links.
4. Choose your button labels, style and attribution preferences.
5. Add blocks or shortcodes, then test each entry point before publishing.

## Frequently asked questions

### Does this plugin store client messages in WordPress?

No. The plugin stores public configuration such as links, labels and display preferences. Sensitive conversations remain inside Anvora.

### Do I need an Anvora account?

Yes. You need Anvora booking, services, enquiry or session links to use the plugin meaningfully. [Learn more about Anvora](https://www.anvorahq.com/).

### Can I add different buttons to different pages?

Yes. You can place the available blocks and shortcodes on any page or post. Version 0.1 uses one configured destination per entry-point type, while labels and presentation can be adjusted for each placement.

### Can I turn off UTM attribution?

Yes. UTM tagging is visible in Settings → Anvora and can be disabled. It adds campaign parameters to outbound links for referral attribution; it does not add a tracking pixel or visitor identity.

### Does WordPress connect directly to Anvora's database?

No. Manual links require no API connection. Optional connected setup communicates only with the Anvora Integration Server and imports public configuration once.

### Is this a booking or messaging system inside WordPress?

No. WordPress is the entry point. Booking, payment, session and conversation workflows continue inside Anvora.

## Add privacy-first Anvora entry points to your WordPress site

Make it easier for visitors to move from your website into Anvora bookings, services and protected conversations.

[Install the plugin](https://github.com/mallivalabs/anvora-wordpress-plugin/releases) · [Explore Anvora](https://www.anvorahq.com/)

Developer and contribution guidance is available in [docs/development.md](docs/development.md).
