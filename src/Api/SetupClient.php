<?php

namespace Anvora\WordPress\Api;

final class SetupClient {
	public function exchange( $token, $site_url ) {
		$base = defined( 'ANVORA_INTEGRATION_SERVER_URL' )
			? (string) ANVORA_INTEGRATION_SERVER_URL
			: 'https://integrations.anvorahq.com';
		$base = (string) apply_filters( 'anvora_integration_server_url', $base );
		$base = esc_url_raw( untrailingslashit( $base ), array( 'https', 'http' ) );
		if ( '' === $base ) {
			return new \WP_Error( 'anvora_invalid_server', __( 'The Anvora Integration Server is not configured.', 'anvora' ) );
		}

		$response = wp_remote_post(
			$base . '/api/v1/integrations/widgets/exchange',
			array(
				'timeout' => 10,
				'headers' => array(
					'Content-Type'     => 'application/json',
					'X-Anvr-Encrypted' => '0',
				),
				'body'    => wp_json_encode(
					array(
						'bootstrap_token' => sanitize_text_field( $token ),
						'site_url'        => esc_url_raw( $site_url ),
					)
				),
			)
		);
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return new \WP_Error( 'anvora_exchange_failed', __( 'Anvora could not verify this setup token.', 'anvora' ) );
		}
		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if (
			! is_array( $data )
			|| 'wordpress' !== ( isset( $data['provider_key'] ) ? $data['provider_key'] : '' )
			|| empty( $data['widget_id'] )
			|| ! isset( $data['display_config']['urls'] )
		) {
			return new \WP_Error( 'anvora_invalid_response', __( 'Anvora returned an invalid setup response.', 'anvora' ) );
		}
		return $data;
	}
}
