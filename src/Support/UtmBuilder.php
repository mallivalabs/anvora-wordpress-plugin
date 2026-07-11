<?php

namespace Anvora\WordPress\Support;

final class UtmBuilder {
	private $options;

	public function __construct( Options $options ) {
		$this->options = $options;
	}

	public function append( $url ) {
		if ( ! $this->options->get( 'utm_enabled', true ) ) {
			return $url;
		}
		$fragment = '';
		$position = strpos( $url, '#' );
		if ( false !== $position ) {
			$fragment = substr( $url, $position );
			$url      = substr( $url, 0, $position );
		}
		$url = remove_query_arg( array( 'utm_source', 'utm_medium', 'utm_campaign' ), $url );
		$url = add_query_arg(
			array(
				'utm_source'   => sanitize_text_field( $this->options->get( 'utm_source', 'wordpress_plugin' ) ),
				'utm_medium'   => sanitize_text_field( $this->options->get( 'utm_medium', 'integration' ) ),
				'utm_campaign' => sanitize_text_field( $this->options->get( 'utm_campaign', 'anvora_wordpress' ) ),
			),
			$url
		);
		return $url . $fragment;
	}
}
