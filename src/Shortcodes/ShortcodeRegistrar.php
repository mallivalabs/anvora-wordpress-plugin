<?php

namespace Anvora\WordPress\Shortcodes;

use Anvora\WordPress\Rendering\EntryPointRenderer;
use Anvora\WordPress\Rendering\PrivacyBadgeRenderer;

final class ShortcodeRegistrar {
	private $renderer;
	private $badge;

	public function __construct( EntryPointRenderer $renderer, PrivacyBadgeRenderer $badge ) {
		$this->renderer = $renderer;
		$this->badge    = $badge;
	}

	public function register() {
		add_shortcode(
			'anvora_button',
			function ( $attributes ) {
				$attributes = shortcode_atts( array( 'type' => '', 'label' => '', 'class' => '', 'new_tab' => '' ), (array) $attributes, 'anvora_button' );
				return $this->renderer->render( $attributes['type'], $attributes );
			}
		);
		$aliases = array(
			'anvora_enquiry'      => 'enquiry',
			'anvora_booking'      => 'booking',
			'anvora_join_request' => 'session',
			'anvora_services'     => 'services',
			'anvora_continue'     => 'continue',
		);
		foreach ( $aliases as $shortcode => $type ) {
			add_shortcode(
				$shortcode,
				function ( $attributes ) use ( $type, $shortcode ) {
					$attributes = shortcode_atts( array( 'label' => '', 'class' => '', 'new_tab' => '' ), (array) $attributes, $shortcode );
					return $this->renderer->render( $type, $attributes );
				}
			);
		}
		add_shortcode( 'anvora_privacy_badge', function () { return $this->badge->render(); } );
	}
}
