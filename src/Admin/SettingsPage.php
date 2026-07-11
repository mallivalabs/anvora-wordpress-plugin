<?php

namespace Anvora\WordPress\Admin;

use Anvora\WordPress\Support\Options;

final class SettingsPage {
	private $options;

	public function __construct( Options $options ) {
		$this->options = $options;
	}

	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	public function menu() {
		add_options_page(
			__( 'Anvora', 'anvora' ),
			__( 'Anvora', 'anvora' ),
			'manage_options',
			'anvora-settings',
			array( $this, 'render' )
		);
	}

	public function assets( $hook ) {
		if ( 'settings_page_anvora-settings' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'anvora-admin', plugins_url( 'assets/css/admin.css', ANVORA_PLUGIN_FILE ), array(), ANVORA_VERSION );
	}

	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'anvora' ) );
		}
		$values    = $this->options->all();
		$connected = ! empty( $values['connected'] );
		$notice    = isset( $_GET['anvora_notice'] ) ? sanitize_key( wp_unslash( $_GET['anvora_notice'] ) ) : '';
		?>
		<div class="wrap anvora-settings">
			<header class="anvora-admin-header">
				<img class="anvora-admin-logo" src="<?php echo esc_url( plugins_url( 'assets/images/anvora-logo.png', ANVORA_PLUGIN_FILE ) ); ?>" alt="<?php echo esc_attr__( 'Anvora', 'anvora' ); ?>" />
				<div><h1><?php echo esc_html__( 'Anvora for WordPress', 'anvora' ); ?></h1><p><?php echo esc_html__( 'WordPress is the front door. Sensitive work stays inside Anvora.', 'anvora' ); ?></p></div>
			</header>
			<?php $this->notice( $notice ); ?>
			<?php settings_errors( Options::NAME ); ?>
			<section class="anvora-panel">
				<h2><?php echo esc_html__( 'Connection', 'anvora' ); ?></h2>
				<?php if ( $connected ) : ?>
					<p><strong><?php echo esc_html__( 'Connected', 'anvora' ); ?></strong> &mdash; <?php echo esc_html( $values['organisation_slug'] ); ?></p>
					<p><?php echo esc_html__( 'Imported destinations are read-only. Disconnect to return to manual configuration.', 'anvora' ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="anvora_disconnect" />
						<?php wp_nonce_field( 'anvora_disconnect' ); ?>
						<?php submit_button( __( 'Disconnect locally', 'anvora' ), 'secondary', 'submit', false ); ?>
					</form>
				<?php else : ?>
					<p><?php echo esc_html__( 'Manual URLs work without a connection. An optional setup token imports public workspace links once.', 'anvora' ); ?></p>
					<form class="anvora-connect-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="anvora_connect" />
						<?php wp_nonce_field( 'anvora_connect' ); ?>
						<label for="anvora-setup-token"><?php echo esc_html__( 'One-time setup token', 'anvora' ); ?></label>
						<input class="regular-text" id="anvora-setup-token" name="setup_token" type="password" autocomplete="off" required />
						<?php submit_button( __( 'Connect and import public links', 'anvora' ), 'secondary', 'submit', false ); ?>
					</form>
				<?php endif; ?>
			</section>
			<form method="post" action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>">
				<?php settings_fields( Settings::GROUP ); ?>
				<section class="anvora-panel"><h2><?php echo esc_html__( 'Entry points', 'anvora' ); ?></h2><table class="form-table" role="presentation">
				<?php
				$rows = array(
					'booking_url'  => __( 'Booking URL', 'anvora' ),
					'services_url' => __( 'Services URL', 'anvora' ),
					'enquiry_url'  => __( 'Enquiry URL', 'anvora' ),
					'session_url'  => __( 'Session / join-request URL', 'anvora' ),
					'continue_url' => __( 'Continue / dashboard URL', 'anvora' ),
				);
				foreach ( $rows as $key => $label ) {
					$this->text_row( $key, $label, $values[ $key ], 'url', $connected );
				}
				foreach ( array( 'booking', 'services', 'enquiry', 'session', 'continue' ) as $type ) {
					$key = $type . '_label';
					$this->text_row( $key, sprintf( __( '%s label', 'anvora' ), ucfirst( $type ) ), $values[ $key ] );
				}
				?>
				</table></section>
				<section class="anvora-panel"><h2><?php echo esc_html__( 'Display and attribution', 'anvora' ); ?></h2><table class="form-table" role="presentation">
					<tr><th scope="row"><label for="button_style"><?php echo esc_html__( 'Button style', 'anvora' ); ?></label></th><td><select id="button_style" name="anvora_settings[button_style]"><?php foreach ( array( 'primary', 'secondary', 'outline' ) as $style ) : ?><option value="<?php echo esc_attr( $style ); ?>" <?php selected( $values['button_style'], $style ); ?>><?php echo esc_html( ucfirst( $style ) ); ?></option><?php endforeach; ?></select></td></tr>
					<?php $this->checkbox_row( 'new_tab', __( 'Open in a new tab', 'anvora' ), $values['new_tab'] ); ?>
					<?php $this->checkbox_row( 'utm_enabled', __( 'Enable UTM attribution', 'anvora' ), $values['utm_enabled'] ); ?>
					<?php $this->text_row( 'utm_source', __( 'UTM source', 'anvora' ), $values['utm_source'] ); ?>
					<?php $this->text_row( 'utm_medium', __( 'UTM medium', 'anvora' ), $values['utm_medium'] ); ?>
					<?php $this->text_row( 'utm_campaign', __( 'UTM campaign', 'anvora' ), $values['utm_campaign'] ); ?>
				</table></section>
				<?php submit_button( __( 'Save Anvora settings', 'anvora' ) ); ?>
			</form>
		</div>
		<?php
	}

	private function text_row( $key, $label, $value, $type = 'text', $disabled = false ) {
		?><tr><th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th><td><input class="regular-text" id="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $type ); ?>" name="anvora_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" <?php disabled( $disabled ); ?> /></td></tr><?php
	}

	private function checkbox_row( $key, $label, $checked ) {
		?><tr><th scope="row"><?php echo esc_html( $label ); ?></th><td><label><input type="checkbox" name="anvora_settings[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( $checked ); ?> /> <?php echo esc_html__( 'Enabled', 'anvora' ); ?></label></td></tr><?php
	}

	private function notice( $notice ) {
		$messages = array(
			'connected'        => array( 'success', __( 'Anvora public links were imported.', 'anvora' ) ),
			'disconnected'     => array( 'success', __( 'The local Anvora connection was removed.', 'anvora' ) ),
			'connection_error' => array( 'error', __( 'The setup token could not be verified. Request a new token and try again.', 'anvora' ) ),
		);
		if ( isset( $messages[ $notice ] ) ) {
			printf( '<div class="notice notice-%1$s"><p>%2$s</p></div>', esc_attr( $messages[ $notice ][0] ), esc_html( $messages[ $notice ][1] ) );
		}
	}
}
