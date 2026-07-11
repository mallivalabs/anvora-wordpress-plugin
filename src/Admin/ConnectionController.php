<?php

namespace Anvora\WordPress\Admin;

use Anvora\WordPress\Api\SetupClient;
use Anvora\WordPress\Security\UrlValidator;
use Anvora\WordPress\Support\Options;

final class ConnectionController {
	private $client;
	private $urls;

	public function __construct( SetupClient $client, UrlValidator $urls ) {
		$this->client = $client;
		$this->urls   = $urls;
	}

	public function register() {
		add_action( 'admin_post_anvora_connect', array( $this, 'connect' ) );
		add_action( 'admin_post_anvora_disconnect', array( $this, 'disconnect' ) );
	}

	public function connect() {
		$this->authorize( 'anvora_connect' );
		$token  = isset( $_POST['setup_token'] ) ? sanitize_text_field( wp_unslash( $_POST['setup_token'] ) ) : '';
		$result = $this->client->exchange( $token, home_url( '/' ) );
		if ( is_wp_error( $result ) ) {
			$this->redirect( 'connection_error' );
		}
		$expected_environment = defined( 'ANVORA_ENVIRONMENT' ) ? sanitize_key( (string) ANVORA_ENVIRONMENT ) : 'production';
		$returned_environment = sanitize_key( isset( $result['environment'] ) ? $result['environment'] : '' );
		if ( $expected_environment !== $returned_environment ) {
			$this->redirect( 'connection_error' );
		}

		$current     = wp_parse_args( get_option( Options::NAME, array() ), Options::defaults() );
		$remote_urls = $result['display_config']['urls'];
		$mapping     = array(
			'enquiry_url'  => 'enquiry',
			'services_url' => 'services',
			'continue_url' => 'continue',
		);
		foreach ( $mapping as $option_key => $remote_key ) {
			$value = isset( $remote_urls[ $remote_key ] ) ? $this->urls->sanitize( $remote_urls[ $remote_key ] ) : '';
			if ( isset( $remote_urls[ $remote_key ] ) && '' !== $remote_urls[ $remote_key ] && '' === $value ) {
				$this->redirect( 'connection_error' );
			}
			$current[ $option_key ] = $value;
		}
		$current['connected']         = true;
		$current['widget_id']          = sanitize_text_field( $result['widget_id'] );
		$current['organisation_slug'] = sanitize_title( isset( $result['display_config']['organisation_slug'] ) ? $result['display_config']['organisation_slug'] : '' );
		$current['environment']       = $returned_environment;
		update_option( Options::NAME, $current, false );
		$this->redirect( 'connected' );
	}

	public function disconnect() {
		$this->authorize( 'anvora_disconnect' );
		$current = wp_parse_args( get_option( Options::NAME, array() ), Options::defaults() );
		foreach ( array( 'services_url', 'enquiry_url', 'continue_url', 'widget_id', 'organisation_slug', 'environment' ) as $key ) {
			$current[ $key ] = '';
		}
		$current['connected'] = false;
		update_option( Options::NAME, $current, false );
		$this->redirect( 'disconnected' );
	}

	private function authorize( $action ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage Anvora settings.', 'anvora' ) );
		}
		check_admin_referer( $action );
	}

	private function redirect( $notice ) {
		wp_safe_redirect( add_query_arg( 'anvora_notice', $notice, admin_url( 'options-general.php?page=anvora-settings' ) ) );
		exit;
	}
}
