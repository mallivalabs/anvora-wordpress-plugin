<?php

require dirname( __DIR__ ) . '/vendor/autoload.php';

define( 'ANVORA_PLUGIN_FILE', dirname( __DIR__ ) . '/anvora-wordpress.php' );

$GLOBALS['anvora_test_options'] = array();
$GLOBALS['anvora_enqueued']     = array();
$GLOBALS['anvora_settings_errors'] = array();

function get_option( $name, $default = false ) { return isset( $GLOBALS['anvora_test_options'][ $name ] ) ? $GLOBALS['anvora_test_options'][ $name ] : $default; }
function update_option( $name, $value ) { $GLOBALS['anvora_test_options'][ $name ] = $value; return true; }
function wp_parse_args( $args, $defaults = array() ) { return array_merge( $defaults, is_array( $args ) ? $args : array() ); }
function sanitize_text_field( $value ) { return trim( strip_tags( (string) $value ) ); }
function sanitize_key( $value ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $value ) ); }
function sanitize_html_class( $value ) { return preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $value ); }
function sanitize_title( $value ) { return sanitize_key( str_replace( ' ', '-', $value ) ); }
function rest_sanitize_boolean( $value ) { return filter_var( $value, FILTER_VALIDATE_BOOLEAN ); }
function esc_url_raw( $value ) { return filter_var( $value, FILTER_VALIDATE_URL ) ? $value : ''; }
function esc_url( $value ) { return esc_url_raw( $value ); }
function esc_attr( $value ) { return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' ); }
function esc_html( $value ) { return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' ); }
function esc_html__( $value ) { return esc_html( $value ); }
function plugins_url( $path ) { return 'https://wordpress.example/wp-content/plugins/anvora/' . ltrim( $path, '/' ); }
function admin_url( $path = '' ) { return 'https://wordpress.example/wp-admin/' . ltrim( $path, '/' ); }
function plugin_basename( $path ) { return basename( dirname( $path ) ) . '/' . basename( $path ); }
function __( $value ) { return $value; }
function current_user_can() { return ! empty( $GLOBALS['anvora_test_admin'] ); }
function wp_enqueue_style( $handle ) { $GLOBALS['anvora_enqueued'][] = $handle; }
function wp_get_environment_type() { return 'production'; }
function apply_filters( $hook, $value ) { return $value; }
function add_settings_error( $setting, $code, $message, $type = 'error' ) { $GLOBALS['anvora_settings_errors'][] = compact( 'setting', 'code', 'message', 'type' ); }
function wp_parse_url( $value ) { return parse_url( $value ); }
function remove_query_arg( $keys, $url ) {
	$parts = parse_url( $url ); parse_str( isset( $parts['query'] ) ? $parts['query'] : '', $query );
	foreach ( (array) $keys as $key ) { unset( $query[ $key ] ); }
	$base = $parts['scheme'] . '://' . $parts['host'] . ( isset( $parts['path'] ) ? $parts['path'] : '' );
	return $query ? $base . '?' . http_build_query( $query ) : $base;
}
function add_query_arg( $args, $url ) { return $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . http_build_query( $args ); }
