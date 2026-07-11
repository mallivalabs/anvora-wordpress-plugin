# Anvora for WordPress

Anvora for WordPress is a thin, public-safe presentation layer for Anvora entry points. WordPress renders locally stored public links; trust-critical activity remains inside Anvora.

## Architecture and trust boundary

The plugin has one shared PHP renderer used by shortcodes and six dynamic Gutenberg blocks. Settings are stored in the single `anvora_settings` option. Manual mode performs no API request. Connected setup makes one explicit administrator request to the Integration Server, imports an allowlisted public snapshot, and discards the setup token. The plugin never calls the Django API.

Locally stored data is limited to public URLs, labels, display/UTM preferences, connection state, a public widget identifier and organisation slug. Messages, enquiries, bookings, participants, identities, payments, files, notes, audit records, access tokens and private keys are never stored.

## Development

Requirements: PHP 7.4+, Composer, Node.js 20+ and npm.

```sh
composer install
npm install
composer lint
composer test
npm run lint:js
npm run lint:css
npm run build
```

For a staff-only non-production install, define `ANVORA_INTEGRATION_SERVER_URL` and `ANVORA_ENVIRONMENT` in `wp-config.php`, and provide permitted hosts through the `anvora_allowed_hosts` filter. Non-production endpoints are deliberately absent from public defaults.

## Entry points

The generic shortcode is `[anvora_button type="booking"]`. Dedicated aliases are `[anvora_enquiry]`, `[anvora_booking]`, `[anvora_join_request]`, `[anvora_services]`, `[anvora_continue]` and `[anvora_privacy_badge]`.

Blocks are registered from `blocks/*/block.json`. To add a block, add metadata, register its editor definition in `assets/js/blocks.js`, map it in `BlockRegistrar`, and route output through the shared renderer.

## Release

Run all PHP and asset checks, validate `readme.txt`, build editor assets, and package only runtime source, compiled assets, documentation, license and readme files. Exclude tests, `vendor`, `node_modules`, caches and repository metadata.
