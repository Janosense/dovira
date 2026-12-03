<?php
/**
 * Tests for dovira\SearchStats\Repository::not_found().
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SearchStats;

use dovira\SearchStats\Repository;
use dovira\SearchStats\TopQuery;
use dovira\Tests\TestCase;
use dovira\Tests\WpdbDouble;

require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Schema.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/TopQuery.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Repository.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/RecordController.php';

/**
 * The query of the weekly «шукали й не знайшли» list and its rows shaped into
 * TopQuery objects. Which queries MariaDB keeps under HAVING is a guide item
 * (docs/TESTING.md → Rules).
 */
final class RepositoryNotFoundTest extends TestCase {

	private const WEEK = [ '2026-09-13 21:00:00', '2026-09-20 21:00:00' ];

	private WpdbDouble $wpdb;

	protected function setUp(): void {
		parent::setUp();

		$this->wpdb      = new WpdbDouble( 'wp_' );
		$GLOBALS['wpdb'] = $this->wpdb;
	}

	protected function tearDown(): void {
		unset( $GLOBALS['wpdb'] );
		parent::tearDown();
	}

	/**
	 * The header search of the period only; a query is kept only when its
	 * largest results count is 0, so one search that found something drops
	 * it; most searched first, then the latest; at most twenty.
	 */
	public function test_the_query_of_the_week(): void {
		Repository::not_found( ...self::WEEK );

		$this->assertSame(
			[
				"SELECT query_text, COUNT(*) AS n, MAX(created_at) AS last_at FROM wp_dovira_search_queries WHERE level = 'site' AND created_at >= '2026-09-13 21:00:00' AND created_at < '2026-09-20 21:00:00' GROUP BY query_text HAVING MAX(results) = 0 ORDER BY n DESC, last_at DESC LIMIT 20",
			],
			$this->wpdb->selected
		);
	}

	public function test_rows_become_queries_that_found_nothing_in_the_order_given(): void {
		$this->wpdb->results = [
			[
				(object) [ 'query_text' => 'груминг', 'n' => '4', 'last_at' => '2026-09-19 09:00:00' ],
				(object) [ 'query_text' => 'кастрація кроля', 'n' => '1', 'last_at' => '2026-09-20 18:00:00' ],
			],
		];

		$this->assertEquals(
			[
				new TopQuery( 'груминг', 0, 4, true ),
				new TopQuery( 'кастрація кроля', 0, 1, true ),
			],
			Repository::not_found( ...self::WEEK )
		);
	}

	public function test_no_rows_give_an_empty_list(): void {
		$this->wpdb->results = [ [], null ];

		$this->assertSame( [], Repository::not_found( ...self::WEEK ), 'no rows' );
		$this->assertSame( [], Repository::not_found( ...self::WEEK ), 'a null answer' );
	}
}
