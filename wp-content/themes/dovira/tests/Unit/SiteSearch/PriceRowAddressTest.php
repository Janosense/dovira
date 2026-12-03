<?php
/**
 * Tests for dovira\SiteSearch\PriceRowAddress — where a price row is found on
 * its service's page (test-critical zone «per-city price grouping of a
 * Service», root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\PriceRow;
use dovira\SiteSearch\PriceRowAddress;
use dovira\SiteSearch\Title;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRowAddress.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';

/**
 * Kyiv is term 3 and Kharkiv term 4.
 */
final class PriceRowAddressTest extends TestCase {

	private static function install( string $url ): void {
		Functions\when( 'get_site_url' )->justReturn( $url );
		Functions\when( 'get_permalink' )->justReturn( "$url/services/x/" );
	}

	private static function address( int $index ): string {
		return PriceRowAddress::of( new PriceRow( 60, $index, new Title( 'Чіпування' ), '', '', '', [], 0, null, [] ) );
	}

	public function test_a_row_has_the_address_the_price_list_prints(): void {
		self::install( 'https://dovira.vet' );

		$this->assertSame( 'https://dovira.vet/services/x/#' . PriceRowAddress::id( 1, 'city_4', [ 'city_4' ], 4 ), self::address( 1 ) );
	}

	public function test_a_row_of_several_tabs_has_its_address_in_one_of_them(): void {
		self::install( 'https://dovira.vet' );

		$printed = static fn( array $tabs, ?int $term_id ): array => array_keys(
			array_filter(
				array_combine( $tabs, array_map( static fn( string $tab ): string => PriceRowAddress::id( 0, $tab, $tabs, $term_id ), $tabs ) )
			)
		);

		$this->assertSame( [ 'city_4' ], $printed( [ 'city_3', 'city_4' ], 4 ), 'In the tab of this city.' );
		$this->assertSame( [ 'city_3' ], $printed( [ 'city_3', 'city_5' ], 4 ), 'Not offered here: in the first.' );
		$this->assertSame( [ 'city_3' ], $printed( [ 'city_3', 'city_4' ], null ), 'An install without a city.' );
	}

	public function test_the_row_at_the_same_place_on_the_other_install_has_another_address(): void {
		self::install( 'https://dovira.vet' );
		$kharkiv = parse_url( self::address( 1 ), PHP_URL_FRAGMENT );

		self::install( 'https://kyiv.dovira.vet' );
		$this->assertNotSame( $kharkiv, parse_url( self::address( 1 ), PHP_URL_FRAGMENT ) );
	}
}
