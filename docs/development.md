# Developing Anvora for WordPress

This document covers local development and release work for the open-source WordPress connector plugin. User installation and usage guidance belongs in the repository `README.md` and WordPress.org `readme.txt`. Server-side connector contracts belong in the `anvora-integrations` framework documentation.

## Requirements

- PHP 7.4 or newer. PHP 8.3 or newer is recommended.
- Composer.
- Node.js 20 or newer and npm.
- A local WordPress installation for activation and editor testing.

## Install development dependencies

```sh
composer install
npm install
```

## Checks

```sh
composer lint
composer test
npm run lint:js
npm run lint:css
npm run build
```

CI additionally checks PHP 7.4 and 8.3 syntax, block metadata, WordPress.org readme metadata and release-package contents.

## Rendering architecture

Shortcodes and dynamic Gutenberg blocks use the same server-side PHP entry-point renderer. This keeps URL selection, UTM handling, escaping, accessibility attributes and empty-link behavior consistent.

The six block definitions live under `blocks/`. Editor registration lives in `assets/js/blocks.js`; frontend output remains server-rendered. Frontend assets are local and loaded only when an Anvora component is rendered.

## Adding or changing a block

1. Add or update the block's `block.json` metadata.
2. Register its editor name and controls in `assets/js/blocks.js`.
3. Map the block to an entry-point type in `BlockRegistrar`.
4. Keep frontend output in the shared PHP renderer.
5. Add registration, editor-control and rendering tests.

## Staff-only environments

Public plugin defaults know only the production Integration Server. Internal test installations may set `ANVORA_INTEGRATION_SERVER_URL`, `ANVORA_ENVIRONMENT` and `ANVORA_ALLOWED_HOSTS` in `wp-config.php`. Do not commit non-production hostnames or setup credentials.

## Release packaging

Before creating a release:

1. Run PHP tests and coding-standard checks.
2. Run JavaScript and CSS linting and build the editor asset.
3. Validate all six `block.json` files and `readme.txt`.
4. Confirm the plugin version and stable tag match.
5. Confirm no setup token, private credential or non-production hostname is present.
6. Package runtime PHP, block metadata, local assets, translations, public documentation, license and readmes.

Tests, development dependencies, caches, repository metadata and local build tooling are excluded from release archives.
