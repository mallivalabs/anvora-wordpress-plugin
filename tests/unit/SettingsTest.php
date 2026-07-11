<?php

use Anvora\WordPress\Admin\Settings;
use Anvora\WordPress\Security\Sanitizer;
use Anvora\WordPress\Security\UrlValidator;
use Anvora\WordPress\Support\Options;
use PHPUnit\Framework\TestCase;

final class SettingsTest extends TestCase {
	protected function setUp(): void { $GLOBALS['anvora_test_options'] = array(); $GLOBALS['anvora_settings_errors'] = array(); }

	public function test_sanitizes_choices_urls_and_text(): void {
		$settings = new Settings( new Sanitizer(), new UrlValidator() );
		$result = $settings->sanitize( array( 'booking_url' => 'javascript:alert(1)', 'booking_label' => '<b>Book</b>', 'button_style' => 'bad' ) );
		$this->assertSame( '', $result['booking_url'] );
		$this->assertSame( 'Book', $result['booking_label'] );
		$this->assertSame( 'primary', $result['button_style'] );
		$this->assertArrayNotHasKey( 'access_token', $result );
		$this->assertNotEmpty( $GLOBALS['anvora_settings_errors'] );
	}

	public function test_saves_manual_anvora_urls(): void {
		$settings = new Settings( new Sanitizer(), new UrlValidator() );
		$result = $settings->sanitize(
			array(
				'booking_url'  => 'https://www.anvorahq.com/p/acme/services/service-1',
				'services_url' => 'https://test-www.anvorahq.com/p/acme',
			)
		);
		$this->assertSame( 'https://www.anvorahq.com/p/acme/services/service-1', $result['booking_url'] );
		$this->assertSame( 'https://test-www.anvorahq.com/p/acme', $result['services_url'] );
	}

	public function test_connected_destinations_are_read_only(): void {
		$current = Options::defaults(); $current['connected'] = true; $current['booking_url'] = 'https://www.anvorahq.com/p/acme/services/1';
		$GLOBALS['anvora_test_options'][ Options::NAME ] = $current;
		$result = ( new Settings( new Sanitizer(), new UrlValidator() ) )->sanitize( array( 'booking_url' => 'https://www.anvorahq.com/p/other' ) );
		$this->assertSame( $current['booking_url'], $result['booking_url'] );
	}
}
