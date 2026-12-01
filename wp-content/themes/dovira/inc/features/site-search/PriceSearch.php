<?php

namespace dovira\SiteSearch;

use dovira\CityPopup\Sites;
use dovira\ContentMcp\CityPrice;

/**
 * The price rows a query finds in this install's city, ready to be printed.
 */
final class PriceSearch {

	/**
	 * @param string $query What the visitor typed.
	 * @param string $lang  The language of the page, `uk` or `ru`.
	 * @return list<array{service: string, title: string, description: string, linked_page: array<string, mixed>, city: string, price: int|float|null, phone: string}>
	 *         `price` is null and `phone` is the city's first phone when the row has no price here.
	 */
	public static function find( string $query, string $lang ): array {
		$term = get_term_by( 'slug', ( new Sites( (string) get_site_url() ) )->city(), 'service-city' );
		if ( ! is_object( $term ) ) {
			return [];
		}

		$matcher = new Matcher( $query, Limits::current() );
		$term_id = (int) $term->term_id;
		$city    = dovira_translate_string( (string) $term->name );
		$phone   = self::phone( [ $city, (string) $term->name ] );

		$found = [];
		foreach ( PriceRows::all( $lang ) as $row ) {
			if ( ! $row->offered_in( $term_id ) || ! $matcher->finds( $row->title ) ) {
				continue;
			}

			$price = CityPrice::resolve( $row->prices, $term_id );

			$found[] = [
				'service'     => $row->service,
				'title'       => $row->name,
				'description' => $row->description,
				'linked_page' => $row->linked_page,
				'city'        => $city,
				'price'       => $price,
				'phone'       => null === $price ? $phone : '',
			];
		}

		return $found;
	}

	/**
	 * The first phone of the city in the contacts of the page's language,
	 * which name the city in that language.
	 *
	 * @param list<string> $names The city's names.
	 */
	private static function phone( array $names ): string {
		foreach ( (array) dovira_get_acf_field( 'contacts_cities', 'option' ) as $contact ) {
			if ( in_array( $contact['city'] ?? null, $names, true ) ) {
				return (string) ( $contact['phones'][0]['number'] ?? '' );
			}
		}

		return '';
	}
}
