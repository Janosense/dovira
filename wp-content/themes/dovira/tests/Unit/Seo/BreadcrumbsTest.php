<?php
/**
 * Tests for the breadcrumb row of a page (template-parts/breadcrumbs.php) and
 * for dovira\Seo\Breadcrumbs, which gives Yoast the same trail.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\Breadcrumbs;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/HomeLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Trail.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Breadcrumbs.php';

/**
 * The row a visitor reads and the list the markup carries are one trail, and a
 * page without a trail has no row and keeps Yoast's own list.
 */
final class BreadcrumbsTest extends TestCase {

	/** The chain Yoast works out by itself. */
	private const YOAST = [
		[ 'text' => 'Головна', 'url' => 'https://dovira.vet/' ],
		[ 'text' => 'Yoast', 'url' => 'https://dovira.vet/?p=1827' ],
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\stubEscapeFunctions();
		Functions\when( 'pll_home_url' )->justReturn( 'https://dovira.vet/' );
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'dovira_page_url' )->justReturn( 'https://dovira.vet/news/' );
		Functions\when( 'get_the_title' )->justReturn( 'Чому собака кашляє' );
		Functions\when( 'get_post_ancestors' )->justReturn( [] );
		Functions\when( 'get_queried_object_id' )->justReturn( 1827 );
		Functions\when( 'get_post_type' )->justReturn( 'post' );
		Functions\when( 'is_front_page' )->justReturn( false );
		Functions\when( 'is_search' )->justReturn( false );
		Functions\when( 'is_page' )->justReturn( false );
		Functions\when( 'is_singular' )->justReturn( true );
		Functions\when( 'is_paged' )->justReturn( false );
	}

	public function test_the_markup_is_given_the_trail_printed_on_the_page(): void {
		$row = $this->row();

		$this->assertSame(
			[
				[ 'Home', 'https://dovira.vet/' ],
				[ 'News', 'https://dovira.vet/news/' ],
				[ 'Чому собака кашляє', '' ],
			],
			$row
		);
		$this->assertSame( $row, $this->markup() );
	}

	public function test_on_a_paged_address_the_markup_keeps_the_open_page(): void {
		Functions\when( 'is_paged' )->justReturn( true );

		// Yoast drops the last item of a paged address (its Schema\Breadcrumb).
		$this->assertSame( $this->row(), array_slice( $this->markup(), 0, -1 ) );
	}

	public function test_a_page_without_a_trail_prints_no_row_and_keeps_yoasts_list(): void {
		Functions\when( 'is_singular' )->justReturn( false );

		$this->assertSame( '', $this->html() );
		$this->assertSame( self::YOAST, Breadcrumbs::links( self::YOAST ) );
	}

	public function test_the_home_page_prints_no_row_and_is_alone_in_the_markup(): void {
		Functions\when( 'is_front_page' )->justReturn( true );

		$this->assertSame( '', $this->html() );
		$this->assertSame( [ [ 'Home', '' ] ], $this->markup() );
	}

	/**
	 * What Yoast is given, in the shape of `row()`.
	 *
	 * @return list<array{0: string, 1: string}>
	 */
	private function markup(): array {
		return array_map( static fn( array $link ): array => [ $link['text'], $link['url'] ], Breadcrumbs::links( self::YOAST ) );
	}

	/**
	 * The names of the row with their addresses, '' for one that is no link.
	 *
	 * @return list<array{0: string, 1: string}>
	 */
	private function row(): array {
		preg_match_all( '#<(?:a href="([^"]*)"|span) class="breadcrumbs__(?:link|current)">([^<]*)<#', $this->html(), $found, PREG_SET_ORDER );

		return array_map( static fn( array $item ): array => [ $item[2], $item[1] ], $found );
	}

	private function html(): string {
		$args = [];
		ob_start();
		require dirname( __DIR__, 3 ) . '/template-parts/breadcrumbs.php';

		return (string) ob_get_clean();
	}
}
