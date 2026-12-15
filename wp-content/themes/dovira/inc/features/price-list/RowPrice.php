<?php

namespace dovira\PriceList;

/**
 * The price a service's price row shows: its `price` when that is a number
 * above zero, otherwise none, and the site shows the city's phone instead —
 * never a blank or an invented amount.
 */
final class RowPrice {

	/**
	 * @param array<string, mixed> $row A `prices` row.
	 */
	public static function of( array $row ): int|float|null {
		$price = $row['price'] ?? null;

		if ( ! is_numeric( $price ) || 0 + $price <= 0 ) {
			return null;
		}

		return 0 + $price;
	}
}
