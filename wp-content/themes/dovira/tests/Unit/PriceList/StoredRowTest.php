<?php
/**
 * Tests for dovira\PriceList\StoredRow.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use dovira\PriceList\StoredRow;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/StoredRow.php';

/**
 * A stored row shows today the price the service page shows for it in this
 * install's city (term 4), and is shown only where it is ticked.
 */
final class StoredRowTest extends TestCase {

	private const CITY = 4;

	public function test_a_general_row_keeps_its_price(): void {
		$row = [ 'is_price_general' => true, 'price' => '450', 'city_prices' => [ 'price_city_4' => '999' ], 'cities' => [ 'city_4' ] ];

		$this->assertSame( 450, StoredRow::price( $row, self::CITY ) );
	}

	public function test_a_per_city_row_takes_the_price_of_this_installs_city(): void {
		$row = [ 'is_price_general' => false, 'price' => '100', 'city_prices' => [ 'price_city_4' => '550', 'price_city_7' => '600' ], 'cities' => [ 'city_4', 'city_7' ] ];

		$this->assertSame( 550, StoredRow::price( $row, self::CITY ) );
		$this->assertSame( 600, StoredRow::price( $row, 7 ) );
	}

	/**
	 * @return array<string, array{array<string, mixed>}>
	 */
	public static function without_a_price(): array {
		return [
			'empty city column'     => [ [ 'is_price_general' => false, 'price' => '450', 'city_prices' => [ 'price_city_4' => '' ] ] ],
			'no column of the city' => [ [ 'is_price_general' => false, 'city_prices' => [ 'price_city_7' => '300' ] ] ],
			'no city prices at all' => [ [ 'is_price_general' => false ] ],
			'general, empty price'  => [ [ 'is_price_general' => true, 'price' => '' ] ],
			'zero, as the page'     => [ [ 'is_price_general' => true, 'price' => '0' ] ],
		];
	}

	/**
	 * @param array<string, mixed> $row
	 */
	#[DataProvider( 'without_a_price' )]
	public function test_a_row_without_a_price_in_this_city_has_none( array $row ): void {
		$this->assertNull( StoredRow::price( $row, self::CITY ) );
	}

	public function test_a_row_not_ticked_for_this_installs_city_is_not_shown(): void {
		$this->assertTrue( StoredRow::shown( [ 'cities' => [ 'city_7', 'city_4' ] ], self::CITY ) );
		$this->assertFalse( StoredRow::shown( [ 'cities' => [ 'city_7' ] ], self::CITY ) );
		$this->assertFalse( StoredRow::shown( [ 'cities' => [] ], self::CITY ), 'ticked for no city' );
		$this->assertFalse( StoredRow::shown( [ 'title' => 'a' ], self::CITY ), 'no cities stored' );
	}
}
