<?php
/**
 * Tests for the breadcrumb row of a page (template-parts/breadcrumbs.php).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/HomeLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Trail.php';

/**
 * The row a visitor reads is the trail of the page, and a page without one has no row.
 */
final class BreadcrumbsTest extends TestCase {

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
	}

	public function test_the_row_is_the_trail_of_the_page(): void {
		$this->assertSame(
			[
				[ 'Home', 'https://dovira.vet/' ],
				[ 'News', 'https://dovira.vet/news/' ],
				[ 'Чому собака кашляє', '' ],
			],
			$this->row()
		);
	}

	public function test_a_page_without_a_trail_and_the_home_page_print_no_row(): void {
		Functions\when( 'is_singular' )->justReturn( false );
		$this->assertSame( '', $this->html() );

		Functions\when( 'is_front_page' )->justReturn( true );
		$this->assertSame( '', $this->html() );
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
