<?php

namespace dovira\SiteSearch;

use dovira\CityPopup\Sites;

/**
 * Where a price row is found on its service's page. A row is known by its
 * place in the price list, so the address is made anew on every request. It
 * names this install's city: the city question of the blog carries an address
 * to the other install, where the same place is another row.
 */
final class PriceRowAddress {

	/** The address of the service's page at the row. */
	public static function of( PriceRow $row ): string {
		return get_permalink( $row->post_id ) . '#' . self::fragment( $row->index );
	}

	/**
	 * The `id` of the row in one tab of the price list. A row stands in the tab
	 * of every city it is ticked for, and only one of them carries its address.
	 *
	 * @param int          $index   The row's place in the price list of its copy, from 0.
	 * @param string       $tab     The tab printed, `city_{term_id}`.
	 * @param list<string> $tabs    Every tab the row stands in, in their order.
	 * @param int|null     $term_id This install's city.
	 * @return string '' in a tab that does not carry the address.
	 */
	public static function id( int $index, string $tab, array $tabs, ?int $term_id ): string {
		$own     = 'city_' . $term_id;
		$carrier = in_array( $own, $tabs, true ) ? $own : ( $tabs[0] ?? '' );

		return $tab === $carrier ? self::fragment( $index ) : '';
	}

	/** The part after `#`. */
	private static function fragment( int $index ): string {
		return 'price-' . ( new Sites( (string) get_site_url() ) )->city() . '-' . ( $index + 1 );
	}
}
