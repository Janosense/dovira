<?php

namespace dovira\SiteSearch;

/**
 * The price rows a query finds in this install's city, in the order of the
 * results page, ready to be printed.
 */
final class PriceSearch {

	/**
	 * @param string $query What the visitor typed.
	 * @param string $lang  The language of the page, `uk` or `ru`.
	 * @return list<array{service: string, title: string, description: string, linked_page: array<string, mixed>, link: PricePageLink|null, city: string, price: int|float|null, phone: string, service_id: int, index: int, address: string}>
	 *         As SiteCity::shown() gives them, with the copy of the service the row stands in, its place and its address there.
	 */
	public static function find( string $query, string $lang ): array {
		$city = SiteCity::current();
		if ( null === $city ) {
			return [];
		}

		$matcher = Matcher::current( $query );

		return array_map(
			static fn( PriceRow $row ): array => $city->shown( $row ) + [
				'service_id' => $row->post_id,
				'index'      => $row->index,
				'address'    => PriceRowAddress::of( $row ),
			],
			TitleOrder::of(
				$query,
				self::among( PriceRows::all( $lang ), $matcher, $city ),
				static fn( PriceRow $row ): Title => $row->title
			)
		);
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

	/**
	 * Where the tile of a service leads: the first row of each service on the results page.
	 *
	 * @param list<array{service_id: int, address: string, ...}> $found What find() gives.
	 * @return array<int, string> The address by the service's id.
	 */
	public static function first_addresses( array $found ): array {
		// array_column() keeps the last of equal keys.
		return array_column( array_reverse( $found ), 'address', 'service_id' );
	}

	/** By the row's own title, or by the title of the price page it links to — never by both together. */
	private static function is_found( Matcher $matcher, PriceRow $row ): bool {
		return $matcher->finds( $row->title ) || ( null !== $row->link && $matcher->finds( $row->link->titles ) );
	}
}
