# Security and privacy

Anvora for WordPress treats WordPress as a discovery and launch surface, not a consultation room.

## Data isolation

The plugin stores public links, labels, display preferences, UTM settings and a public connection snapshot. It does not store visitor submissions, messages, enquiry content, booking records, participant identity, session content, payment data, files, private notes or audit history.

Sensitive conversations, approvals, session governance, participant management, payments and notifications happen inside Anvora.

## Integration boundary

Manual mode makes no API calls. Optional connected setup sends a short-lived, single-use token and the WordPress site URL to the Anvora Integration Server after an administrator explicitly submits the form. The returned public snapshot is stored locally; there is no polling, cron refresh, frontend request or direct Django API access.

## Controls

Settings writes require `manage_options` and WordPress nonces. Values are sanitized before storage and escaped at output. URLs are restricted to the active Anvora environment, with non-production overrides available only through server-side configuration. Setup credentials are never stored.

## Compliance disclaimer

The plugin does not claim complete anonymity, no logging, zero knowledge, anonymous payments, HIPAA compliance, GDPR compliance or guaranteed regulatory compliance. Site owners remain responsible for their own legal and operational obligations.
