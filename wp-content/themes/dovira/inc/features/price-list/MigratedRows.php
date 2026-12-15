<?php

namespace dovira\PriceList;

/**
 * A copy's stored `prices` rows rewritten for one price, raw (keyed by field
 * key, as `get_field( $key, $id, false )` gives them and `update_field()`
 * takes them back): the deleted rows gone, each kept row a general row with
 * its one price, ticked for this install's city alone. Every other value —
 * title, description, price page, linked page, the city columns — stays as
 * stored, so the code that reads the rows today shows the same page.
 *
 * @phpstan-import-type Copy from ServicePlan
 */
final class MigratedRows {

	/**
	 * @param list<array<string, mixed>> $raw     The copy's raw rows, in their order.
	 * @param array<string, string>      $keys    The repeater's sub-field keys by name.
	 * @param Copy                       $plan    The copy's plan.
	 * @param int                        $term_id This install's `service-city` term.
	 * @return list<array<string, mixed>>
	 */
	public static function of( array $raw, array $keys, array $plan, int $term_id ): array {
		$rows = [];
		foreach ( $plan['kept'] as $kept ) {
			$row = $raw[ $kept['index'] ] ?? null;
			if ( ! is_array( $row ) ) {
				continue;
			}

			$row[ $keys['is_price_general'] ] = 1;
			$row[ $keys['price'] ]            = null === $kept['price'] ? '' : $kept['price'];
			$row[ $keys['cities'] ]           = [ 'city_' . $term_id ];

			$rows[] = $row;
		}

		return $rows;
	}
}
