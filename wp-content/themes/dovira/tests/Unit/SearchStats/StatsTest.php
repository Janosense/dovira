<?php
/**
 * Tests for dovira\SearchStats\Stats.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SearchStats;

use Brain\Monkey\Functions;
use DateTimeZone;
use dovira\SearchStats\SearchStats;
use dovira\SearchStats\Stats;
use dovira\SearchStats\TopQuery;
use dovira\Tests\TestCase;
use dovira\Tests\WpdbDouble;

require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Schema.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Periods.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/TopQuery.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Repository.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/RecordController.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/SearchStats.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Stats.php';

/**
 * The six lists: one query per level and period, in a fixed order, with the
 * bounds the clock gives, and each list holding the rows of its own query.
 */
final class StatsTest extends TestCase {

	/** 2026-09-23 12:00:00 UTC, 15:00 in Kyiv, a Wednesday. */
	private const NOW = 1790164800;

	/** 2026-09-21 12:00:00 UTC, 15:00 in Kyiv, a Monday. */
	private const MONDAY = 1789992000;

	private const NOT_FOUND = "SELECT query_text, COUNT(*) AS n, MAX(created_at) AS last_at FROM wp_dovira_search_queries WHERE level = 'site' AND created_at >= '2026-09-13 21:00:00' AND created_at < '2026-09-20 21:00:00' GROUP BY query_text HAVING MAX(results) = 0 ORDER BY n DESC, last_at DESC LIMIT 20";

	private WpdbDouble $wpdb;

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'wp_timezone' )->justReturn( new DateTimeZone( 'Europe/Kyiv' ) );

		$this->wpdb      = new WpdbDouble( 'wp_' );
		$GLOBALS['wpdb'] = $this->wpdb;
	}

	protected function tearDown(): void {
		unset( $GLOBALS['wpdb'] );
		parent::tearDown();
	}

	public function test_six_queries_in_order_with_the_clocks_bounds(): void {
		$this->wpdb->results = array_map(
			fn( string $text ): array => [ $this->row( $text ) ],
			[ 'one', 'two', 'three', 'four', 'five', 'six' ]
		);

		$stats = Stats::build( self::NOW );

		$yesterday    = [ '2026-09-21 21:00:00', '2026-09-22 21:00:00', 5 ];
		$last_28_days = [ '2026-08-25 21:00:00', '2026-09-22 21:00:00', 5 ];

		$this->assertSame(
			[
				[ 'site', ...$yesterday ],
				[ 'site', ...$last_28_days ],
				[ 'services', ...$yesterday ],
				[ 'services', ...$last_28_days ],
				[ 'service', ...$yesterday ],
				[ 'service', ...$last_28_days ],
			],
			array_map( static fn( array $call ): array => $call[1], $this->wpdb->prepared )
		);

		$texts = static fn( array $list ): array => array_map( static fn( TopQuery $top ): string => $top->query, $list );

		$this->assertSame( [ 'one' ], $texts( $stats->site_yesterday ) );
		$this->assertSame( [ 'two' ], $texts( $stats->site_28_days ) );
		$this->assertSame( [ 'three' ], $texts( $stats->services_yesterday ) );
		$this->assertSame( [ 'four' ], $texts( $stats->services_28_days ) );
		$this->assertSame( [ 'five' ], $texts( $stats->service_yesterday ) );
		$this->assertSame( [ 'six' ], $texts( $stats->service_28_days ) );
	}

	public function test_each_list_holds_the_rows_of_its_query(): void {
		$this->wpdb->results = [
			[ $this->row( 'вакцинація', '0', '7', '3' ), $this->row( 'груминг', '0', '2', '0' ) ],
			[],
			[ $this->row( 'узі', '12', '4', null ) ],
		];

		$stats = Stats::build( self::NOW );

		$this->assertEquals(
			[ new TopQuery( 'вакцинація', 0, 7, false ), new TopQuery( 'груминг', 0, 2, true ) ],
			$stats->site_yesterday
		);
		$this->assertSame( [], $stats->site_28_days );
		$this->assertEquals( [ new TopQuery( 'узі', 12, 4, false ) ], $stats->services_yesterday );
	}

	public function test_an_empty_table_gives_six_empty_lists(): void {
		$stats = Stats::build( self::NOW );

		$this->assertEquals( new SearchStats( [], [], [], [], [], [], [] ), $stats );
		$this->assertCount( 6, $this->wpdb->selected, 'six queries even when there is nothing to find' );
	}

	public function test_on_monday_the_weeks_queries_that_found_nothing_are_read_last(): void {
		$this->wpdb->results = [ [], [], [], [], [], [], [ (object) [ 'query_text' => 'груминг', 'n' => '3', 'last_at' => '2026-09-19 09:00:00' ] ] ];

		$stats = Stats::build( self::MONDAY );

		$this->assertCount( 7, $this->wpdb->selected );
		$this->assertSame( self::NOT_FOUND, $this->wpdb->selected[6] );
		$this->assertEquals( [ new TopQuery( 'груминг', 0, 3, true ) ], $stats->not_found_week );
	}

	public function test_on_another_day_the_week_is_not_read(): void {
		$stats = Stats::build( self::NOW );

		$this->assertCount( 6, $this->wpdb->selected );
		$this->assertSame( [], $stats->not_found_week );
	}

	public function test_the_filter_names_the_day(): void {
		Functions\when( 'apply_filters' )->justReturn( 3 );

		Stats::build( self::NOW );
		$this->assertCount( 7, $this->wpdb->selected, 'Wednesday, as the filter names' );

		Stats::build( self::MONDAY );
		$this->assertCount( 13, $this->wpdb->selected, 'no week on Monday then' );
	}

	public function test_a_day_out_of_range_means_monday(): void {
		foreach ( [ 0, 8, '3', null ] as $value ) {
			Functions\when( 'apply_filters' )->justReturn( $value );
			$this->assertSame( 1, Stats::weekday(), var_export( $value, true ) );
		}
	}

	private function row( string $query_text, string $context_id = '0', string $n = '1', ?string $max_results = null ): \stdClass {
		return (object) [
			'query_text'  => $query_text,
			'context_id'  => $context_id,
			'n'           => $n,
			'max_results' => $max_results,
			'last_at'     => '2026-09-22 10:00:00',
		];
	}
}
