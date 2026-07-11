<?php

use Anvora\WordPress\Plugin;
use PHPUnit\Framework\TestCase;

final class PluginLinksTest extends TestCase {
	public function test_adds_settings_action_link(): void {
		$plugin = new Plugin( ANVORA_PLUGIN_FILE );
		$links  = $plugin->settings_link( array( '<a href="#">Deactivate</a>' ) );
		$this->assertStringContainsString( 'options-general.php?page=anvora-settings', $links[0] );
	}

	public function test_adds_documentation_link_only_to_anvora_row(): void {
		$plugin = new Plugin( ANVORA_PLUGIN_FILE );
		$links  = $plugin->documentation_link( array(), plugin_basename( ANVORA_PLUGIN_FILE ) );
		$this->assertStringContainsString( 'anvora-wordpress-plugin#readme', $links[0] );
		$this->assertSame( array(), $plugin->documentation_link( array(), 'other/plugin.php' ) );
	}
}
