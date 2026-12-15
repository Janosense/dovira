<?php
/**
 * Tests for dovira\PriceList\MigratedRows.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use dovira\ContentMcp\CityPrice;
use dovira\PriceList\MigratedRows;
use dovira\PriceList\ServicePlan;
use dovira\PriceList\StoredRow;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/content-mcp/CityPrice.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/StoredRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/ServicePlan.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/MigratedRows.php';

/**
 * A service of this install's city (term 4) stored per city, rewritten for one
 * price: the code that reads the rows today — the service page's rule and the
 * search's and the connector's — shows each kept row as before.
 */
final class MigratedRowsTest extends TestCase {

	private const CITY = 4;

	private const KEYS = [
		'title'            => 'field_t',
		'description'      => 'field_d',
		'city_prices'      => 'field_c',
		'price'            => 'field_p',
		'linked_page'      => 'field_l',
		'price_page'       => 'field_pp',
		'cities'           => 'field_cities',
		'is_price_general' => 'field_g',
	];

	private const COLUMNS = [
		'price_city_4' => 'field_c4',
		'price_city_7' => 'field_c7',
	];

	/**
	 * A stored row, raw.
	 *
	 * @param array<string, mixed> $by_name
	 * @return array<string, mixed>
	 */
	private static function raw( array $by_name ): array {
		$by_name += [ 'description' => '', 'city_prices' => [], 'price' => '', 'linked_page' => '', 'price_page' => '', 'cities' => [ 'city_4' ], 'is_price_general' => '1' ];
		$raw      = [];
		foreach ( $by_name as $name => $value ) {
			$raw[ self::KEYS[ $name ] ] = 'city_prices' === $name
				? array_combine( array_map( static fn( string $column ): string => self::COLUMNS[ $column ], array_keys( $value ) ), $value )
				: $value;
		}

		return $raw;
	}

	/**
	 * A raw row read back by name, as the code that reads the rows sees it.
	 *
	 * @param array<string, mixed> $raw
	 * @return array<string, mixed>
	 */
	private static function by_name( array $raw ): array {
		$row = [];
		foreach ( self::KEYS as $name => $key ) {
			$row[ $name ] = 'city_prices' === $name
				? array_combine( array_keys( self::COLUMNS ), array_map( static fn( string $column ) => $raw[ $key ][ $column ] ?? null, self::COLUMNS ) )
				: $raw[ $key ];
		}

		return $row;
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private static function stored(): array {
		return [
			self::raw( [ 'title' => 'Огляд', 'price' => '450', 'linked_page' => [ 'url' => 'https://dovira.vet/oglyad/', 'title' => '', 'target' => '' ], 'cities' => [ 'city_4', 'city_7' ] ] ),
			self::raw( [ 'title' => 'Аналіз', 'description' => 'кров', 'is_price_general' => '0', 'city_prices' => [ 'price_city_4' => '550', 'price_city_7' => '600' ], 'price_page' => 1791 ] ),
			self::raw( [ 'title' => 'Огляд у Києві', 'price' => '480', 'cities' => [ 'city_7' ] ] ),
			self::raw( [ 'title' => 'За оглядом', 'is_price_general' => '0', 'city_prices' => [ 'price_city_4' => '', 'price_city_7' => '300' ] ] ),
		];
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private static function migrated(): array {
		$stored = self::stored();
		$plan   = ServicePlan::of( array_map( [ self::class, 'by_name' ], $stored ), null, self::CITY );

		return MigratedRows::of( $stored, self::KEYS, $plan->uk ?? [], self::CITY );
	}

	public function test_a_migrated_row_is_shown_by_the_untouched_code_with_the_price_it_had_before(): void {
		$before = array_map( [ self::class, 'by_name' ], self::stored() );
		$after  = array_map( [ self::class, 'by_name' ], self::migrated() );

		$this->assertSame( [ 'Огляд', 'Аналіз', 'За оглядом' ], array_column( $after, 'title' ), 'the row not shown here is gone, the others keep their order' );
		foreach ( [ 0 => 0, 1 => 1, 2 => 3 ] as $now => $was ) {
			$this->assertTrue( StoredRow::shown( $after[ $now ], self::CITY ), 'ticked for this city' );
			$this->assertSame( [ 'city_4' ], $after[ $now ]['cities'] );
			$this->assertSame( StoredRow::price( $before[ $was ], self::CITY ), StoredRow::price( $after[ $now ], self::CITY ), 'the service page' );
			$this->assertSame( CityPrice::resolve( $before[ $was ], self::CITY ), CityPrice::resolve( $after[ $now ], self::CITY ), 'the search and the connector' );
		}
		$this->assertSame( [ 450, 550, null ], array_map( static fn( array $row ) => StoredRow::price( $row, self::CITY ), $after ) );
	}

	public function test_a_kept_row_keeps_its_title_description_and_price_page(): void {
		$after = array_map( [ self::class, 'by_name' ], self::migrated() );

		$this->assertSame( [ 'Аналіз', 'кров', 1791 ], [ $after[1]['title'], $after[1]['description'], $after[1]['price_page'] ] );
		$this->assertSame( 'https://dovira.vet/oglyad/', $after[0]['linked_page']['url'] ?? null, 'the linked page stays until the clean-up' );
		$this->assertSame( [ 'price_city_4' => '550', 'price_city_7' => '600' ], $after[1]['city_prices'], 'so do the city columns' );
	}

	public function test_a_second_run_has_nothing_left_to_change(): void {
		$first = ServicePlan::of( array_map( [ self::class, 'by_name' ], self::stored() ), null, self::CITY );
		$again = ServicePlan::of( array_map( [ self::class, 'by_name' ], self::migrated() ), null, self::CITY );

		$this->assertTrue( $first->changes() );
		$this->assertFalse( $again->changes() );
	}
}
