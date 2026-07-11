<?php

namespace Anvora\WordPress\Admin;

use Anvora\WordPress\Security\Sanitizer;
use Anvora\WordPress\Security\UrlValidator;
use Anvora\WordPress\Support\Options;

final class Settings {
	const GROUP = 'anvora_settings_group';

	private $sanitizer;
	private $urls;

	public function __construct( Sanitizer $sanitizer, UrlValidator $urls ) {
		$this->sanitizer = $sanitizer;
		$this->urls      = $urls;
	}

	public function register() {
		register_setting(
			self::GROUP,
			Options::NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => Options::defaults(),
			)
		);
	}

	public function sanitize( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$existing = wp_parse_args( get_option( Options::NAME, array() ), Options::defaults() );
		$output   = Options::defaults();

		$url_keys = array( 'booking_url', 'services_url', 'enquiry_url', 'session_url', 'continue_url' );
		foreach ( $url_keys as $key ) {
			if ( ! empty( $existing['connected'] ) ) {
				$output[ $key ] = (string) $existing[ $key ];
				continue;
			}
			$submitted      = isset( $input[ $key ] ) ? trim( (string) $input[ $key ] ) : '';
			$output[ $key ] = $this->urls->sanitize( $submitted );
			if ( '' !== $submitted && '' === $output[ $key ] ) {
				add_settings_error(
					Options::NAME,
					'anvora_invalid_' . $key,
					sprintf(
						/* translators: %s is the human-readable setting name. */
						__( '%s was not saved because it is not an allowed Anvora URL.', 'anvora' ),
						ucwords( str_replace( '_', ' ', $key ) )
					),
					'error'
				);
			}
		}
		foreach ( array( 'booking', 'services', 'enquiry', 'session', 'continue' ) as $type ) {
			$key            = $type . '_label';
			$output[ $key ] = $this->sanitizer->text( isset( $input[ $key ] ) ? $input[ $key ] : $existing[ $key ] );
		}
		$output['button_style'] = $this->sanitizer->choice(
			isset( $input['button_style'] ) ? $input['button_style'] : '',
			array( 'primary', 'secondary', 'outline' ),
			'primary'
		);
		$output['new_tab']      = $this->sanitizer->boolean( isset( $input['new_tab'] ) ? $input['new_tab'] : false );
		$output['utm_enabled']   = $this->sanitizer->boolean( isset( $input['utm_enabled'] ) ? $input['utm_enabled'] : false );
		foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign' ) as $key ) {
			$output[ $key ] = $this->sanitizer->text( isset( $input[ $key ] ) ? $input[ $key ] : '' );
		}
		foreach ( array( 'connected', 'widget_id', 'organisation_slug', 'environment' ) as $key ) {
			$output[ $key ] = $existing[ $key ];
		}
		return $output;
	}
}
