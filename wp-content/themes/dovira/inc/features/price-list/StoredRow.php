<?php

namespace dovira\PriceList;

/**
 * A price row as it is stored before the one-price rework, read the way the
 * service page reads it today: shown on this install when it is ticked for the
 * install's `service-city` term, and priced by its general `price` when
 * `is_price_general`, otherwise by its `city_prices.price_city_{term_id}`.
 */
final class StoredRow {

	/**
	 * @param array<string, mixed> $row     A formatted `prices` row.
	 * @param int                  $term_id This install's `service-city` term.
	 */
	public static function shown( array $row, int $term_id ): bool {
		return in_array( 'city_' . $term_id, (array) ( $row['cities'] ?? [] ), true );
	}

	/**
	 * The amount the site shows for the row in the city; null when it shows the
	 * city's phone instead (an empty value, zero included, as the page tests it).
	 *
	 * @param array<string, mixed> $row     A formatted `prices` row.
	 * @param int                  $term_id This install's `service-city` term.
	 */
	public static function price( array $row, int $term_id ): int|float|null {
		$price = empty( $row['is_price_general'] )
			? ( is_array( $row['city_prices'] ?? null ) ? ( $row['city_prices'][ 'price_city_' . $term_id ] ?? null ) : null )
			: ( $row['price'] ?? null );

		if ( empty( $price ) || ! is_numeric( $price ) ) {
			return null;
		}

		return 0 + $price;
	}
}
