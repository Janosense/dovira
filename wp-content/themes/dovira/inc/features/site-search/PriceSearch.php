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
			if ( $row->offered_in( $city->term_id ) && self::is_found( $matcher, $row ) ) {
				$found[] = $city->shown( $row );
			}
		}

		return $found;
	}

	/** By the row's own title, or by the title of the price page it links to — never by both together. */
	private static function is_found( Matcher $matcher, PriceRow $row ): bool {
		return $matcher->finds( $row->title ) || ( null !== $row->link && $matcher->finds( $row->link->titles ) );
	}
}
