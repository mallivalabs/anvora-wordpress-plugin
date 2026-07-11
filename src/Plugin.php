<?php

namespace Anvora\WordPress;

use Anvora\WordPress\Admin\ConnectionController;
use Anvora\WordPress\Admin\Settings;
use Anvora\WordPress\Admin\SettingsPage;
use Anvora\WordPress\Api\SetupClient;
use Anvora\WordPress\Blocks\BlockRegistrar;
use Anvora\WordPress\Rendering\EntryPointRenderer;
use Anvora\WordPress\Rendering\PrivacyBadgeRenderer;
use Anvora\WordPress\Security\Sanitizer;
use Anvora\WordPress\Security\UrlValidator;
use Anvora\WordPress\Shortcodes\ShortcodeRegistrar;
use Anvora\WordPress\Support\Options;
use Anvora\WordPress\Support\UtmBuilder;

final class Plugin {
	private $file;

	public function __construct( $file ) {
		$this->file = $file;
	}

	public function boot() {
		$options   = new Options();
		$sanitizer = new Sanitizer();
		$urls      = new UrlValidator();
		$badge     = new PrivacyBadgeRenderer();
		$renderer  = new EntryPointRenderer( $options, new UtmBuilder( $options ), $sanitizer, $badge );

		$settings = new Settings( $sanitizer, $urls );
		add_action( 'admin_init', array( $settings, 'register' ) );
		( new SettingsPage( $options ) )->register();
		( new ConnectionController( new SetupClient(), $urls ) )->register();
		( new ShortcodeRegistrar( $renderer, $badge ) )->register();
		add_filter( 'plugin_action_links_' . plugin_basename( $this->file ), array( $this, 'settings_link' ) );
		add_filter( 'plugin_row_meta', array( $this, 'documentation_link' ), 10, 2 );
		add_action(
			'init',
			function () use ( $renderer, $badge ) {
				$this->register_assets();
				( new BlockRegistrar( $renderer, $badge, dirname( $this->file ) ) )->register();
			}
		);
		add_action( 'admin_init', array( $this, 'privacy_policy' ) );
	}

	public function register_assets() {
		wp_register_style( 'anvora-frontend', plugins_url( 'assets/css/frontend.css', $this->file ), array(), ANVORA_VERSION );
	}

	public function settings_link( $links ) {
		array_unshift(
			$links,
			'<a href="' . esc_url( admin_url( 'options-general.php?page=anvora-settings' ) ) . '">' . esc_html__( 'Settings', 'anvora' ) . '</a>'
		);
		return $links;
	}

	public function documentation_link( $links, $plugin_file ) {
		if ( plugin_basename( $this->file ) !== $plugin_file ) {
			return $links;
		}
		$links[] = '<a href="' . esc_url( 'https://github.com/mallivalabs/anvora-wordpress-plugin#readme' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Documentation', 'anvora' ) . '</a>';
		return $links;
	}

	public function privacy_policy() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		wp_add_privacy_policy_content(
			__( 'Anvora for WordPress', 'anvora' ),
			wp_kses_post( '<p>' . __( 'Anvora for WordPress stores public configuration such as Anvora links, button labels and display preferences. It does not store Anvora conversations, session messages, booking records, private notes or client identities in WordPress. If UTM tagging is enabled, the plugin appends campaign parameters to outbound Anvora links for referral attribution. An administrator may make a one-time request to the Anvora Integration Server to import public workspace links.', 'anvora' ) . '</p>' )
		);
	}
}
