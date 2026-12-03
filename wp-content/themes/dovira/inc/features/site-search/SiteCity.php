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
	 * @param list<array<string, mixed>> $contacts The city's entries of «Settings» → contacts, one per clinic address, in their order; empty when there is none.
	 */
	private function __construct(
		public readonly int $term_id,
		public readonly string $name,
		public readonly array $contacts,
	) {
	}

	/** Null when the install has no term of its own city. */
	public static function current(): ?self {
		$term = get_term_by( 'slug', ( new Sites( (string) get_site_url() ) )->city(), 'service-city' );
		if ( ! is_object( $term ) ) {
			return null;
		}

		$name = dovira_translate_string( (string) $term->name );

		return new self( (int) $term->term_id, $name, self::contacts_of( [ $name, (string) $term->name ] ) );
	}

	/** The phone that stands for the city: the first phone of its first address, '' when it has none. */
	public function phone(): string {
		return $this->addresses()[0]['phone'] ?? '';
	}

	/** The Map link that stands for the city, '' when it has none. */
	public function map_link(): string {
		return $this->addresses()[0]['map_link'] ?? '';
	}

	/**
	 * The city's clinic addresses, in the order of the settings.
	 *
	 * @return list<array{address: string, schedule: string, phone: string}> `phone` is the address's first phone, '' when it has none.
	 */
	public function addresses(): array {
		return array_map(
			static fn( array $contact ): array => [
				'address'  => (string) ( $contact['address'] ?? '' ),
				'schedule' => (string) ( $contact['schedule'] ?? '' ),
				'phone'    => (string) ( $contact['phones'][0]['number'] ?? '' ),
				'map_link'    => (string) ( $contact['map_link'] ?? '' ),
			],
			$this->contacts
		);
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
	 * The contacts of the page's language name the city in that language, one
	 * entry per clinic address.
	 *
	 * @param list<string> $names The city's names.
	 * @return list<array<string, mixed>>
	 */
	private static function contacts_of( array $names ): array {
		$contacts = [];
		foreach ( (array) dovira_get_acf_field( 'contacts_cities', 'option' ) as $contact ) {
			if ( is_array( $contact ) && in_array( $contact['city'] ?? null, $names, true ) ) {
				$contacts[] = $contact;
			}
		}

		return $contacts;
	}
}
