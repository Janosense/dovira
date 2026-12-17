<?php
/**
 * Tests for dovira\Seo\HomeLink.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\HomeLink;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/HomeLink.php';

/**
 * A link to the home page ends with a slash and stays in the page's language.
 */
final class HomeLinkTest extends TestCase {

	public function test_the_home_address_ends_with_one_slash(): void {
		Functions\when( 'pll_home_url' )->justReturn( 'https://dovira.vet' );
		$this->assertSame( 'https://dovira.vet/', HomeLink::url() );

		Functions\when( 'pll_home_url' )->justReturn( 'https://dovira.vet/' );
		$this->assertSame( 'https://dovira.vet/', HomeLink::url() );
	}

	public function test_a_russian_page_links_to_the_russian_home_page(): void {
		// Polylang's own rule: without an argument, the current language.
		Functions\when( 'pll_home_url' )->alias(
			static fn( string $lang = 'ru' ): string => 'ru' === $lang ? 'https://dovira.vet/ru/' : 'https://dovira.vet/'
		);

		$this->assertSame( 'https://dovira.vet/ru/', HomeLink::url() );
	}
}
