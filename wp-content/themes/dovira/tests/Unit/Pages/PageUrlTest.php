<?php
/**
 * Tests for inc/utils/pages.php: a breadcrumb's section page is the one in
 * the language of the request.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Pages;

use Brain\Monkey\Functions;
use dovira\Tests\TestCase;

/**
 * `dovira_page_url()` finds the page by its Ukrainian slug and gives the
 * address of its copy in the current language, or nothing.
 */
final class PageUrlTest extends TestCase {

	/** The Ukrainian «Послуги» page. */
	private const UK_ID = 12;

	/** Its Russian copy. */
	private const RU_ID = 1630;

	protected function setUp(): void {
		parent::setUp();

		require_once dirname( __DIR__, 3 ) . '/inc/utils/pages.php';

		Functions\when( 'get_page_by_path' )->alias(
			static fn( string $slug ) => 'services' === $slug ? (object) [ 'ID' => self::UK_ID ] : null
		);
		Functions\when( 'get_permalink' )->alias(
			static fn( int $id ) => self::RU_ID === $id ? 'https://dovira.vet/ru/uslugi/' : 'https://dovira.vet/services/'
		);
		Functions\when( 'get_post_status' )->justReturn( 'publish' );
	}

	public function test_a_russian_request_gets_the_russian_copy(): void {
		Functions\expect( 'pll_get_post' )->once()->with( self::UK_ID )->andReturn( self::RU_ID );

		$this->assertSame( 'https://dovira.vet/ru/uslugi/', dovira_page_url( 'services' ) );
	}

	public function test_no_page_at_the_slug_gives_nothing(): void {
		Functions\expect( 'pll_get_post' )->never();

		$this->assertSame( '', dovira_page_url( 'team' ) );
	}

	public function test_a_missing_copy_in_this_language_gives_nothing(): void {
		Functions\when( 'pll_get_post' )->justReturn( false );

		$this->assertSame( '', dovira_page_url( 'services' ) );
	}

	public function test_an_unpublished_copy_in_this_language_gives_nothing(): void {
		Functions\when( 'pll_get_post' )->justReturn( self::RU_ID );
		Functions\when( 'get_post_status' )->justReturn( 'draft' );

		$this->assertSame( '', dovira_page_url( 'services' ) );
	}
}
