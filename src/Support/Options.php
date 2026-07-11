<?php

namespace Anvora\WordPress\Support;

final class Options {
	const NAME = 'anvora_settings';

	public static function defaults() {
		return array(
			'booking_url'       => '',
			'services_url'      => '',
			'enquiry_url'       => '',
			'session_url'       => '',
			'continue_url'      => '',
			'booking_label'     => 'Book securely',
			'services_label'    => 'View services',
			'enquiry_label'     => 'Enquire securely',
			'session_label'     => 'Request to join',
			'continue_label'    => 'Continue in Anvora',
			'button_style'      => 'primary',
			'new_tab'           => true,
			'utm_enabled'       => true,
			'utm_source'        => 'wordpress_plugin',
			'utm_medium'        => 'integration',
			'utm_campaign'      => 'anvora_wordpress',
			'connected'         => false,
			'widget_id'         => '',
			'organisation_slug' => '',
			'environment'       => '',
		);
	}

	public function all() {
		$value = get_option( self::NAME, array() );
		return wp_parse_args( is_array( $value ) ? $value : array(), self::defaults() );
	}

	public function get( $key, $fallback = null ) {
		$options = $this->all();
		return array_key_exists( $key, $options ) ? $options[ $key ] : $fallback;
	}
}
