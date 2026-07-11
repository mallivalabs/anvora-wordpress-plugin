<?php

namespace Anvora\WordPress\Rendering;

use Anvora\WordPress\Security\Sanitizer;
use Anvora\WordPress\Support\Options;
use Anvora\WordPress\Support\UtmBuilder;

final class EntryPointRenderer {
	private $options;
	private $utm;
	private $sanitizer;
	private $badge;

	public function __construct( Options $options, UtmBuilder $utm, Sanitizer $sanitizer, PrivacyBadgeRenderer $badge ) {
		$this->options   = $options;
		$this->utm       = $utm;
		$this->sanitizer = $sanitizer;
		$this->badge     = $badge;
	}

	public function render( $type, array $attributes = array(), $wrapper_attributes = '' ) {
		$type = $this->normalise_type( $type );
		if ( '' === $type ) {
			return '';
		}
		$url = (string) $this->options->get( $type . '_url', '' );
		if ( '' === $url ) {
			return $this->fallback( $type, $wrapper_attributes );
		}

		wp_enqueue_style( 'anvora-frontend' );
		$label   = isset( $attributes['label'] ) && '' !== $attributes['label'] ? $attributes['label'] : $this->options->get( $type . '_label', '' );
		$label   = $this->sanitizer->text( $label );
		$variant = $this->sanitizer->choice(
			isset( $attributes['variant'] ) ? $attributes['variant'] : $this->options->get( 'button_style', 'primary' ),
			array( 'primary', 'secondary', 'outline' ),
			'primary'
		);
		$classes = $this->sanitizer->classes( isset( $attributes['class'] ) ? $attributes['class'] : '' );
		$new_tab = array_key_exists( 'newTab', $attributes )
			? rest_sanitize_boolean( $attributes['newTab'] )
			: ( array_key_exists( 'new_tab', $attributes ) && '' !== $attributes['new_tab']
				? rest_sanitize_boolean( $attributes['new_tab'] )
				: (bool) $this->options->get( 'new_tab', true ) );

		$link_classes = trim( 'wp-element-button anvora-button anvora-button--' . $variant . ' ' . $classes );
		$link         = '<a class="' . esc_attr( $link_classes ) . '" href="' . esc_url( $this->utm->append( $url ) ) . '"';
		if ( $new_tab ) {
			$link .= ' target="_blank" rel="noopener noreferrer"';
		}
		$link .= ' aria-label="' . esc_attr( $label ) . '">' . esc_html( $label ) . '</a>';

		if ( $wrapper_attributes ) {
			$html = '<div ' . $wrapper_attributes . '>' . $link . '</div>';
		} else {
			$html = '<div class="anvora-entry anvora-entry--' . esc_attr( $type ) . '">' . $link . '</div>';
		}
		if ( ! empty( $attributes['showBadge'] ) || ! empty( $attributes['show_badge'] ) ) {
			$html .= $this->badge->render();
		}
		return $html;
	}

	private function normalise_type( $type ) {
		$aliases = array( 'contact' => 'enquiry' );
		$type    = sanitize_key( (string) $type );
		$type    = isset( $aliases[ $type ] ) ? $aliases[ $type ] : $type;
		return in_array( $type, array( 'booking', 'services', 'enquiry', 'session', 'continue' ), true ) ? $type : '';
	}

	private function fallback( $type, $wrapper_attributes ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '';
		}
		$message = sprintf( __( 'Configure the Anvora %s URL to display this entry point.', 'anvora' ), $type );
		if ( $wrapper_attributes ) {
			return '<div ' . $wrapper_attributes . '><p class="anvora-editor-notice">' . esc_html( $message ) . '</p></div>';
		}
		return '<p class="anvora-admin-only-notice">' . esc_html( $message ) . '</p>';
	}
}
