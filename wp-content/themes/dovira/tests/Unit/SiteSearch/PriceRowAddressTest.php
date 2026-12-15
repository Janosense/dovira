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

	public function test_a_rows_address_on_the_service_page_is_the_one_a_suggested_or_found_row_opens(): void {
		self::install( 'https://dovira.vet' );

		$this->assertSame( 'https://dovira.vet/services/x/#' . PriceRowAddress::id( 1 ), self::address( 1 ) );
		$this->assertSame( 'price-kharkiv-2', PriceRowAddress::id( 1 ), 'every row of the one list carries its own' );
		$this->assertNotSame( PriceRowAddress::id( 0 ), PriceRowAddress::id( 1 ) );
	}

	public function test_the_row_at_the_same_place_on_the_other_install_has_another_address(): void {
		self::install( 'https://dovira.vet' );
		$kharkiv = parse_url( self::address( 1 ), PHP_URL_FRAGMENT );

		self::install( 'https://kyiv.dovira.vet' );
		$this->assertNotSame( $kharkiv, parse_url( self::address( 1 ), PHP_URL_FRAGMENT ) );
	}
}
