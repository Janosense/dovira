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

		return array_map( [ $city, 'shown' ], self::among( PriceRows::all( $lang ), $matcher, $city ) );
	}

	/**
	 * The rows the query finds in the city.
	 *
	 * @param list<PriceRow> $rows
	 * @return list<PriceRow>
	 */
	public static function among( array $rows, Matcher $matcher, SiteCity $city ): array {
		return array_values(
			array_filter(
				$rows,
				static fn( PriceRow $row ): bool => $row->offered_in( $city->term_id ) && self::is_found( $matcher, $row )
			)
		);
	}

	/** By the row's own title, or by the title of the price page it links to — never by both together. */
	private static function is_found( Matcher $matcher, PriceRow $row ): bool {
		return $matcher->finds( $row->title ) || ( null !== $row->link && $matcher->finds( $row->link->titles ) );
	}
}
