<?php
/**
 * Plugin Name: Anvora for WordPress
 * Plugin URI: https://www.anvorahq.com/
 * Description: Add Anvora booking, services, enquiry, and session entry points to WordPress.
 * Version: 0.1.0
 * Author: Anvora
 * Author URI: https://www.anvorahq.com/
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Text Domain: anvora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ANVORA_VERSION', '0.1.0' );
define( 'ANVORA_PLUGIN_FILE', __FILE__ );

spl_autoload_register(
	static function ( $class ) {
		$prefix = 'Anvora\\WordPress\\';
		if ( 0 !== strpos( $class, $prefix ) ) {
			return;
		}
		$relative = substr( $class, strlen( $prefix ) );
		$file     = __DIR__ . '/src/' . str_replace( '\\', '/', $relative ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		load_plugin_textdomain( 'anvora', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
		( new \Anvora\WordPress\Plugin( __FILE__ ) )->boot();
	}
);
