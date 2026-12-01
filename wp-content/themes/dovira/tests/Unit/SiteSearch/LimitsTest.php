<?php
/**
 * Tests for dovira\SiteSearch\Limits.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Filters;
use dovira\SiteSearch\Limits;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Limits.php';

/**
 * The install's filters decide the limits.
 */
final class LimitsTest extends TestCase {

	public function test_the_filters_give_the_limits(): void {
		Filters\expectApplied( 'dovira_site_search_typo_length' )->once()->with( 5 )->andReturn( 7 );
		Filters\expectApplied( 'dovira_site_search_ignored_length' )->once()->with( 2 )->andReturn( 3 );

		$this->assertEquals( new Limits( 7, 3 ), Limits::current() );
	}

	public function test_a_value_out_of_range_becomes_the_lowest_allowed(): void {
		Filters\expectApplied( 'dovira_site_search_typo_length' )->andReturn( 0 );
		Filters\expectApplied( 'dovira_site_search_ignored_length' )->andReturn( -1 );

		$this->assertEquals( new Limits( 1, 0 ), Limits::current() );
	}
}
