# Security and privacy

Anvora for WordPress treats WordPress as a discovery and launch surface, not as the place where sensitive Anvora work happens.

## What the plugin stores

- Public Anvora destination URLs.
- Button labels and display preferences.
- UTM attribution preferences.
- A public connection snapshot when optional connected setup is used.

## What the plugin does not store

- Visitor messages or enquiry content.
- Booking or payment records.
- Session content or participant identities.
- Files, private notes or audit history.
- Anvora access tokens, API secrets or private keys.

## Network behavior

Manual setup makes no API request. If an administrator chooses connected setup, the plugin makes one explicit request to the Anvora Integration Server to import public workspace links. The plugin does not poll Anvora, run background synchronization or make Anvora requests when visitors view a public page.

## WordPress controls

Settings changes require an administrator capability and WordPress nonce validation. Stored values are sanitized, rendered values are escaped, and frontend assets are bundled locally.

## Compliance disclaimer

The plugin does not claim complete anonymity, no logging, zero knowledge, anonymous payments, HIPAA compliance, GDPR compliance or guaranteed regulatory compliance. Site owners remain responsible for their own legal, professional and operational obligations.
