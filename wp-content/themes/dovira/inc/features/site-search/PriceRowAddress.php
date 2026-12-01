<?php

namespace dovira\SiteSearch;

/**
 * Where a price row is found on its service's page. A row is known by its
 * place in the price list, so the address is made anew on every request.
 */
final class PriceRowAddress {

	/** The address of the service's page at the row. */
	public static function of( PriceRow $row ): string {
		return get_permalink( $row->post_id ) . '#' . self::fragment( $row->index );
	}

	/**
	 * The part after `#`.
	 *
	 * @param int $index The row's place in the price list of its copy, from 0.
	 */
	public static function fragment( int $index ): string {
		return 'price-' . ( $index + 1 );
	}
}
