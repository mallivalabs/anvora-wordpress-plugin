<?php

namespace Anvora\WordPress\Rendering;

final class PrivacyBadgeRenderer {
	public function render( $wrapper_attributes = '' ) {
		wp_enqueue_style( 'anvora-frontend' );
		$attributes = $wrapper_attributes ? ' ' . $wrapper_attributes : ' class="anvora-privacy-badge"';
		$logo = plugins_url( 'assets/images/anvora-logo.png', ANVORA_PLUGIN_FILE );
		return '<aside' . $attributes . '><img class="anvora-badge-mark" src="' . esc_url( $logo ) . '" alt="" aria-hidden="true" /><span><strong>'
			. esc_html__( 'Protected by Anvora', 'anvora' )
			. '</strong><span>'
			. esc_html__( 'This site uses Anvora to help start privacy-first enquiries, bookings, and join requests. Sensitive conversations and approvals happen inside Anvora.', 'anvora' )
			. '</span></span></aside>';
	}
}
