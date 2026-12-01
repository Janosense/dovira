<?php
/**
 * Tests for dovira\SiteSearch\BookingRow.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\BookingRow;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingRow.php';

/**
 * What a request keeps of the price row it names.
 */
final class BookingRowTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'wp_unslash' )->alias( 'stripslashes' );
		Functions\when( 'sanitize_text_field' )->alias( static fn( string $text ): string => trim( strip_tags( $text ) ) );
	}

	public function test_a_price_row_is_plain_text(): void {
		$this->assertSame(
			"Об'ємне утворення — Хірургія",
			BookingRow::text( [ 'price-row' => "<b>Об\\'ємне</b> утворення", 'price-row-service' => ' Хірургія ' ] )
		);
	}

	public function test_without_a_title_there_is_no_row(): void {
		$this->assertSame( '', BookingRow::text( [] ) );
		$this->assertSame( '', BookingRow::text( [ 'price-row' => ' ', 'price-row-service' => 'Хірургія' ] ) );
		$this->assertSame( '', BookingRow::text( [ 'price-row' => [ 'Вакцинація' ] ] ) );
		$this->assertSame( 'Вакцинація', BookingRow::text( [ 'price-row' => 'Вакцинація' ] ), 'A row without a service is its title.' );
	}
}
