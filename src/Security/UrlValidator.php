<?php

namespace Anvora\WordPress\Security;

final class UrlValidator {
	public function sanitize( $value ) {
		$value = esc_url_raw( trim( (string) $value ), array( 'https', 'http' ) );
		if ( '' === $value ) {
			return '';
		}

		$parts = wp_parse_url( $value );
		if ( ! is_array( $parts ) || empty( $parts['host'] ) || empty( $parts['scheme'] ) ) {
			return '';
		}
		if ( isset( $parts['user'] ) || isset( $parts['pass'] ) ) {
			return '';
		}

		$environment = $this->environment();
		$host        = strtolower( $parts['host'] );
		$is_local    = in_array( $host, array( 'localhost', '127.0.0.1' ), true );
		if ( 'https' !== strtolower( $parts['scheme'] ) && ! ( $is_local && in_array( $environment, array( 'local', 'development' ), true ) ) ) {
			return '';
		}

		$allowed = (array) apply_filters(
			'anvora_allowed_hosts',
			array( 'www.anvorahq.com', 'app.anvorahq.com', 'session.anvorahq.com' )
		);
		$allowed = array_map( 'strtolower', array_map( 'strval', $allowed ) );
		if ( ! in_array( $host, $allowed, true ) && ! ( $is_local && in_array( $environment, array( 'local', 'development' ), true ) ) ) {
			return '';
		}
		return $value;
	}

	public function environment() {
		if ( defined( 'ANVORA_ENVIRONMENT' ) ) {
			return sanitize_key( (string) ANVORA_ENVIRONMENT );
		}
		return function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production';
	}
}
