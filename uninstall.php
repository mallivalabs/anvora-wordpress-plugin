<?php
/** Remove all locally stored Anvora plugin configuration. */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'anvora_settings' );
