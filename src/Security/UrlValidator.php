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
		if ( defined( 'ANVORA_ALLOWED_HOSTS' ) && is_array( ANVORA_ALLOWED_HOSTS ) ) {
			$allowed = array_merge( $allowed, ANVORA_ALLOWED_HOSTS );
		}
		$allowed = array_map( 'strtolower', array_map( 'strval', $allowed ) );
		$is_anvora_host = 'anvorahq.com' === $host || $this->ends_with( $host, '.anvorahq.com' );
		if ( ! $is_anvora_host && ! in_array( $host, $allowed, true ) && ! ( $is_local && in_array( $environment, array( 'local', 'development' ), true ) ) ) {
			return '';
		}
		return $value;
	}

	private function ends_with( $value, $suffix ) {
		$length = strlen( $suffix );
		return 0 === $length || substr( $value, -$length ) === $suffix;
	}

	public function environment() {
		if ( defined( 'ANVORA_ENVIRONMENT' ) ) {
			return sanitize_key( (string) ANVORA_ENVIRONMENT );
		}
		return function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production';
	}
}
