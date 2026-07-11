<?php

use Anvora\WordPress\Rendering\EntryPointRenderer;
use Anvora\WordPress\Rendering\PrivacyBadgeRenderer;
use Anvora\WordPress\Security\Sanitizer;
use Anvora\WordPress\Support\Options;
use Anvora\WordPress\Support\UtmBuilder;
use PHPUnit\Framework\TestCase;

final class RenderingTest extends TestCase {
	protected function setUp(): void { $GLOBALS['anvora_test_options'] = array( Options::NAME => Options::defaults() ); $GLOBALS['anvora_test_admin'] = false; }

	public function test_renders_escaped_accessible_link(): void {
		$GLOBALS['anvora_test_options'][ Options::NAME ]['booking_url'] = 'https://www.anvorahq.com/p/acme/services/1';
		$renderer = new EntryPointRenderer( new Options(), new UtmBuilder( new Options() ), new Sanitizer(), new PrivacyBadgeRenderer() );
		$html = $renderer->render( 'booking', array( 'label' => '<b>Book</b>', 'new_tab' => true ) );
		$this->assertStringContainsString( '>Book</a>', $html );
		$this->assertStringNotContainsString( '<b>', $html );
		$this->assertStringContainsString( 'target="_blank"', $html );
		$this->assertStringContainsString( 'aria-label="Book"', $html );
	}

	public function test_empty_link_is_hidden_from_visitors(): void {
		$renderer = new EntryPointRenderer( new Options(), new UtmBuilder( new Options() ), new Sanitizer(), new PrivacyBadgeRenderer() );
		$this->assertSame( '', $renderer->render( 'session' ) );
	}

	public function test_privacy_badge_uses_claim_safe_copy(): void {
		$html = ( new PrivacyBadgeRenderer() )->render();
		$this->assertStringContainsString( 'Sensitive conversations and approvals happen inside Anvora', $html );
		$this->assertStringNotContainsString( 'zero knowledge', strtolower( $html ) );
	}
}
