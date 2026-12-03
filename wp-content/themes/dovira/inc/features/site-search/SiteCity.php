<?php

namespace dovira\SiteSearch;

use dovira\CityPopup\Sites;
use dovira\ContentMcp\CityPrice;

/**
 * This install's city: the prices it shows and its contacts, in the language
 * of the page.
 */
final class SiteCity {

	/**
	 * @param int                  $term_id The `service-city` term.
	 * @param string               $name    The city's name, translated.
	 * @param array<string, mixed> $contact The city's entry of «Settings» → contacts; empty when there is none.
	 */
	private function __construct(
		public readonly int $term_id,
		public readonly string $name,
		public readonly array $contact,
	) {
	}

	/** Null when the install has no term of its own city. */
	public static function current(): ?self {
		$term = get_term_by( 'slug', ( new Sites( (string) get_site_url() ) )->city(), 'service-city' );
		if ( ! is_object( $term ) ) {
			return null;
		}

		$name = dovira_translate_string( (string) $term->name );

		return new self( (int) $term->term_id, $name, self::contact_of( [ $name, (string) $term->name ] ) );
	}

	/** The city's first phone, '' when the contacts have none. */
	public function phone(): string {
		return (string) ( $this->contact['phones'][0]['number'] ?? '' );
	}

	/**
	 * The row as this city shows it.
	 *
	 * @return array{service: string, title: string, description: string, linked_page: array<string, mixed>, link: PricePageLink|null, city: string, price: int|float|null, phone: string}
	 *         `price` is null and `phone` is the city's first phone when the row has no price here.
	 */
	public function shown( PriceRow $row ): array {
		$price = CityPrice::resolve( $row->prices, $this->term_id );

		return [
			'service'     => $row->service,
			'title'       => $row->name,
			'description' => $row->description,
			'linked_page' => $row->linked_page,
			'link'        => $row->link,
			'city'        => $this->name,
			'price'       => $price,
			'phone'       => null === $price ? $this->phone() : '',
		];
	}

	/**
	 * The contacts of the page's language name the city in that language.
	 *
	 * @param list<string> $names The city's names.
	 * @return array<string, mixed>
	 */
	private static function contact_of( array $names ): array {
		foreach ( (array) dovira_get_acf_field( 'contacts_cities', 'option' ) as $contact ) {
			if ( is_array( $contact ) && in_array( $contact['city'] ?? null, $names, true ) ) {
				return $contact;
			}
		}

		return [];
	}
}
