<?php
/**
 * Tests for dovira\SiteSearch\PricePageLink.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\PricePageLink;
use dovira\SiteSearch\Title;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultLink.php';

/**
 * Which page a price row links to.
 */
final class PricePageLinkTest extends TestCase {

	/** The page 500 and its Russian copy 600. */
	private const TITLES = [ 500 => 'Стерилізація <кішки>', 600 => 'Стерилизация кошки' ];

	protected function setUp(): void {
		parent::setUp();

		Functions\stubEscapeFunctions();
		$this->page( 'publish', 'templates/price-page.php' );
		Functions\when( 'pll_get_post_language' )->alias( static fn( int $id ): string => 600 === $id ? 'ru' : 'uk' );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ): int => 'ru' === $lang ? 600 : 500 );
		Functions\when( 'dovira_translate_string' )->alias( static fn( string $text ): string => 'More' === $text ? 'Детальніше' : $text );
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => "https://dovira.vet/p$id/" );
	}

	private function page( string $status, string $template ): void {
		Functions\when( 'get_post' )->alias(
			static fn( int $id ): object => (object) [ 'ID' => $id, 'post_title' => self::TITLES[ $id ], 'post_status' => $status ]
		);
		Functions\when( 'get_page_template_slug' )->justReturn( $template );
	}

	public function test_a_row_links_to_the_page_in_its_language(): void {
		$this->assertSame(
			'<a href="https://dovira.vet/p500/" class="price-page-link" data-result-kind="price_page" data-result-post="500">Детальніше <span aria-hidden="true">→</span></a>',
			PricePageLink::of( 500, 'uk' )->html()
		);

		$ru = PricePageLink::of( 600, 'ru' );
		$this->assertSame( [ 'https://dovira.vet/p600/', 'Стерилизация кошки' ], [ $ru->url, $ru->title ] );
		$this->assertEquals( new Title( self::TITLES[500], self::TITLES[600] ), $ru->titles );
	}

	public function test_a_row_links_to_nothing_else(): void {
		$this->assertNull( PricePageLink::of( 0, 'uk' ), 'No page is named.' );
		$this->assertNull( PricePageLink::of( 500, 'ru' ), 'A copied row still names the Ukrainian page.' );

		$this->page( 'draft', 'templates/price-page.php' );
		$this->assertNull( PricePageLink::of( 500, 'uk' ), 'The page is not published.' );

		$this->page( 'publish', '' );
		$this->assertNull( PricePageLink::of( 500, 'uk' ), 'The page left the template.' );
	}
}
