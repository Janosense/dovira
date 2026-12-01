<?php

namespace dovira\SiteSearch;

/**
 * The price rows a query finds in this install's city, ready to be printed.
 */
final class PriceSearch {

	/**
	 * @param string $query What the visitor typed.
	 * @param string $lang  The language of the page, `uk` or `ru`.
	 * @return list<array{service: string, title: string, description: string, linked_page: array<string, mixed>, link: PricePageLink|null, city: string, price: int|float|null, phone: string}>
	 *         As SiteCity::shown() gives them.
	 */
	public static function find( string $query, string $lang ): array {
		$city = SiteCity::current();
		if ( null === $city ) {
			return [];
		}

		$matcher = new Matcher( $query, Limits::current() );

		$found = [];
		foreach ( PriceRows::all( $lang ) as $row ) {
			if ( $row->offered_in( $city->term_id ) && $matcher->finds( $row->title ) ) {
				$found[] = $city->shown( $row );
			}
		}

		return $found;
	}
}
