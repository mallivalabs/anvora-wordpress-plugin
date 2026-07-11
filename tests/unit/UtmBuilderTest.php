<?php

use Anvora\WordPress\Support\Options;
use Anvora\WordPress\Support\UtmBuilder;
use PHPUnit\Framework\TestCase;

final class UtmBuilderTest extends TestCase {
	protected function setUp(): void { $GLOBALS['anvora_test_options'] = array(); }

	public function test_appends_configured_utm_and_preserves_fragment(): void {
		$GLOBALS['anvora_test_options'][ Options::NAME ] = Options::defaults();
		$url = ( new UtmBuilder( new Options() ) )->append( 'https://www.anvorahq.com/p/acme?ref=1#services' );
		$this->assertStringContainsString( 'ref=1', $url );
		$this->assertStringContainsString( 'utm_source=wordpress_plugin', $url );
		$this->assertStringEndsWith( '#services', $url );
	}

	public function test_does_nothing_when_disabled(): void {
		$options = Options::defaults(); $options['utm_enabled'] = false;
		$GLOBALS['anvora_test_options'][ Options::NAME ] = $options;
		$this->assertSame( 'https://www.anvorahq.com/p/acme', ( new UtmBuilder( new Options() ) )->append( 'https://www.anvorahq.com/p/acme' ) );
	}
}
