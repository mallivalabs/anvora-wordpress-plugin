<?php

namespace Anvora\WordPress\Security;

final class Sanitizer {
	public function text( $value ) {
		return sanitize_text_field( (string) $value );
	}

	public function boolean( $value ) {
		return (bool) rest_sanitize_boolean( $value );
	}

	public function choice( $value, array $allowed, $fallback ) {
		$value = sanitize_key( (string) $value );
		return in_array( $value, $allowed, true ) ? $value : $fallback;
	}

	public function classes( $value ) {
		$classes = preg_split( '/\s+/', trim( (string) $value ) );
		$classes = array_filter( array_map( 'sanitize_html_class', $classes ) );
		return implode( ' ', array_unique( $classes ) );
	}
}
