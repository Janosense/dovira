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
	 * The `id` of the row in the service's price list: every row of the one
	 * list carries its address.
	 *
	 * @param int $index The row's place in the price list of its copy, from 0.
	 */
	public static function id( int $index ): string {
		return self::fragment( $index );
	}

	/** The part after `#`. */
	private static function fragment( int $index ): string {
		return 'price-' . ( new Sites( (string) get_site_url() ) )->city() . '-' . ( $index + 1 );
	}
}
