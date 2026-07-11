<?php

namespace Anvora\WordPress\Blocks;

use Anvora\WordPress\Rendering\EntryPointRenderer;
use Anvora\WordPress\Rendering\PrivacyBadgeRenderer;

final class BlockRegistrar {
	private $renderer;
	private $badge;
	private $root;

	public function __construct( EntryPointRenderer $renderer, PrivacyBadgeRenderer $badge, $root ) {
		$this->renderer = $renderer;
		$this->badge    = $badge;
		$this->root     = $root;
	}

	public function register() {
		wp_register_script(
			'anvora-block-editor',
			plugins_url( 'assets/js/blocks.js', ANVORA_PLUGIN_FILE ),
			array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n', 'wp-server-side-render' ),
			ANVORA_VERSION,
			true
		);
		wp_register_style( 'anvora-block-editor', plugins_url( 'assets/css/editor.css', ANVORA_PLUGIN_FILE ), array(), ANVORA_VERSION );

		$types = array( 'enquiry', 'booking', 'join-request', 'services', 'continue', 'privacy-badge' );
		foreach ( $types as $type ) {
			register_block_type(
				$this->root . '/blocks/' . $type,
				array(
					'render_callback' => function ( $attributes ) use ( $type ) {
						$wrapper = get_block_wrapper_attributes( array( 'class' => 'anvora-block anvora-block--' . $type ) );
						if ( 'privacy-badge' === $type ) {
							wp_enqueue_style( 'anvora-frontend' );
							return $this->badge->render( $wrapper );
						}
						$entry_type = 'join-request' === $type ? 'session' : $type;
						return $this->renderer->render( $entry_type, $attributes, $wrapper );
					},
				)
			);
		}
	}
}
