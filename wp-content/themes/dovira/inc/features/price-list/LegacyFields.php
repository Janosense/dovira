<?php

namespace dovira\PriceList;

/**
 * The price row's sub-fields the field group no longer has —
 * `is_price_general`, `cities`, `city_prices` and `linked_page` — given back
 * to the `prices` repeater for `prices-migrate`'s own run, under the keys the
 * field group gave them, so ACF reads and writes their stored values as
 * before (DECISIONS 2026-12-15 — … the migration command carries their
 * definitions). A row with no stored city tick reads as ticked for this
 * install's city alone, and with no stored flag as general: it was stored
 * after the rework, by `create-post` or wp-admin, and is shown here.
 */
final class LegacyFields {

	/** The `prices` repeater's key. */
	public const PRICES = 'field_service_prices';

	private const HOOK = 'acf/load_field/key=' . self::PRICES;

	/** @var (callable(array<string, mixed>): array<string, mixed>)|null */
	private static $filter = null;

	/**
	 * Gives the old sub-fields back until unregister().
	 *
	 * @param int       $term_id  This install's `service-city` term.
	 * @param list<int> $term_ids Every `service-city` term, one city column each.
	 */
	public static function register( int $term_id, array $term_ids ): void {
		self::unregister();
		self::$filter = static fn( array $field ): array => self::with_old( $field, $term_id, $term_ids );
		add_filter( self::HOOK, self::$filter, 20 );
		self::forget();
	}

	public static function unregister(): void {
		if ( null !== self::$filter ) {
			remove_filter( self::HOOK, self::$filter, 20 );
			self::$filter = null;
			self::forget();
		}
	}

	/** ACF keeps a loaded field for the request: it is loaded anew with or without the old sub-fields. */
	private static function forget(): void {
		if ( function_exists( 'acf_get_store' ) ) {
			acf_get_store( 'fields' )->remove( self::PRICES );
		}
	}

	/**
	 * The `prices` field with the old sub-fields: added when the group has
	 * them no more, and in any case with a missing city tick reading as this
	 * install's city.
	 *
	 * @param array<string, mixed> $field     The `prices` field as ACF loaded it.
	 * @param int                  $term_id   This install's `service-city` term.
	 * @param list<int>            $term_ids  Every `service-city` term.
	 * @return array<string, mixed>
	 */
	public static function with_old( array $field, int $term_id, array $term_ids ): array {
		$subs  = is_array( $field['sub_fields'] ?? null ) ? $field['sub_fields'] : [];
		$names = array_column( $subs, 'name' );

		foreach ( self::old( $term_id, $term_ids ) as $old ) {
			$at = array_search( $old['name'], $names, true );
			if ( false === $at ) {
				$subs[] = $old;
			} elseif ( 'cities' === $old['name'] ) {
				$subs[ $at ]['default_value'] = $old['default_value'];
			}
		}

		$field['sub_fields'] = array_values( $subs );

		return $field;
	}

	/**
	 * The old sub-fields as the field group defined them.
	 *
	 * @param list<int> $term_ids
	 * @return list<array<string, mixed>>
	 */
	private static function old( int $term_id, array $term_ids ): array {
		$sub = static fn( string $name, string $type, array $more = [] ): array => $more + [
			'key'    => self::PRICES . '_' . $name,
			'name'   => $name,
			'_name'  => $name,
			'label'  => $name,
			'type'   => $type,
			'parent' => self::PRICES,
		];

		$columns = array_map(
			static fn( int $id ): array => [
				'key'    => self::PRICES . '_city_prices_price_city_' . $id,
				'name'   => 'price_city_' . $id,
				'_name'  => 'price_city_' . $id,
				'label'  => 'price_city_' . $id,
				'type'   => 'number',
				'parent' => self::PRICES . '_city_prices',
			],
			$term_ids
		);

		return [
			$sub( 'city_prices', 'group', [ 'sub_fields' => $columns, 'layout' => 'block' ] ),
			$sub( 'linked_page', 'link', [ 'return_format' => 'array' ] ),
			$sub( 'cities', 'checkbox', [ 'choices' => array_combine( array_map( static fn( int $id ): string => 'city_' . $id, $term_ids ), array_map( static fn( int $id ): string => 'city_' . $id, $term_ids ) ) ?: [], 'return_format' => 'value', 'default_value' => [ 'city_' . $term_id ] ] ),
			$sub( 'is_price_general', 'true_false', [ 'default_value' => 1 ] ),
		];
	}
}
