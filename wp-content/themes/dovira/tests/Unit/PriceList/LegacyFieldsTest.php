<?php
/**
 * Tests for dovira\PriceList\LegacyFields.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use dovira\PriceList\LegacyFields;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/LegacyFields.php';

/**
 * While `prices-migrate` runs, the `prices` repeater has back the sub-fields
 * the field group no longer has, so a stored row's old values are read
 * (this install is Kharkiv, term 4; Kyiv is 7).
 */
final class LegacyFieldsTest extends TestCase {

	/**
	 * The repeater as the field group defines it now.
	 *
	 * @return array<string, mixed>
	 */
	private static function prices(): array {
		return [
			'key'        => 'field_service_prices',
			'name'       => 'prices',
			'type'       => 'repeater',
			'sub_fields' => array_map(
				static fn( string $name ): array => [ 'key' => 'field_service_prices_' . $name, 'name' => $name ],
				[ 'title', 'description', 'price', 'price_page' ]
			),
		];
	}

	public function test_the_migration_reads_a_stored_rows_old_values_after_the_fields_left_the_group(): void {
		$subs = array_column( LegacyFields::with_old( self::prices(), 4, [ 4, 7 ] )['sub_fields'], null, 'name' );

		$this->assertSame( [ 'title', 'description', 'price', 'price_page', 'city_prices', 'linked_page', 'cities', 'is_price_general' ], array_keys( $subs ) );
		foreach ( [ 'city_prices', 'linked_page', 'cities', 'is_price_general' ] as $name ) {
			$this->assertSame( 'field_service_prices_' . $name, $subs[ $name ]['key'], 'under the key the field group gave it, where its values are stored' );
		}
		$this->assertSame(
			[ 'field_service_prices_city_prices_price_city_4', 'field_service_prices_city_prices_price_city_7' ],
			array_column( $subs['city_prices']['sub_fields'], 'key' )
		);
	}

	public function test_a_row_stored_without_city_ticks_or_a_general_flag_reads_as_shown_here_with_its_price(): void {
		$subs = array_column( LegacyFields::with_old( self::prices(), 4, [ 4, 7 ] )['sub_fields'], null, 'name' );

		$this->assertSame( [ 'city_4' ], $subs['cities']['default_value'], 'a missing tick: this install\'s city alone' );
		$this->assertSame( 1, $subs['is_price_general']['default_value'], 'a missing flag: the row\'s one price' );

		$still_there                                = self::prices();
		$still_there['sub_fields'][]                = [ 'key' => 'field_service_prices_cities', 'name' => 'cities', 'default_value' => '' ];
		$given                                      = array_column( LegacyFields::with_old( $still_there, 4, [ 4, 7 ] )['sub_fields'], null, 'name' );
		$this->assertSame( [ 'city_4' ], $given['cities']['default_value'], 'also while the group still has the field' );
		$this->assertCount( 8, $given );
	}

	public function test_the_old_fields_are_given_back_only_between_register_and_unregister(): void {
		LegacyFields::register( 4, [ 4, 7 ] );
		$this->assertNotFalse( has_filter( 'acf/load_field/key=field_service_prices' ) );

		LegacyFields::unregister();
		$this->assertFalse( has_filter( 'acf/load_field/key=field_service_prices' ) );
	}
}
