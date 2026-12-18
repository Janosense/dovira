<?php

namespace dovira\Seo;

use dovira\SiteSearch\PriceRows;
use dovira\SiteSearch\Settings;
use dovira\SiteSearch\SiteCity;

/**
 * The reviews of this site's city as staff entered them in «Settings» →
 * Contacts: the rating, the number and the Google addresses of each clinic
 * address, and every review newest first (docs/DOMAIN.md → Reviews). They are
 * kept in the Ukrainian rows for both languages; a page names an address in
 * its own language, from its own row of the same place.
 *
 * @phpstan-type Address array{address: string, rating: float|null, count: int|null, all_url: string, form_url: string}
 * @phpstan-type Review array{author: string, rating: int, date: string, text: string, reply: string, address: string}
 */
final class Reviews {

	/**
	 * The fields of a `contacts_cities` row. The address's own figures start
	 * with `google_`: ACF keys a sub-field by its parents' names, so
	 * `reviews_rating` would be the key of the list's `rating` too.
	 */
	public const RATING   = 'google_rating';
	public const COUNT    = 'google_reviews_count';
	public const ALL_URL  = 'google_reviews_url';
	public const FORM_URL = 'google_review_form_url';
	public const LIST     = 'reviews';

	/** Every field that is kept in Ukrainian and hidden on the Russian «Settings». */
	public const FIELDS = [ self::RATING, self::COUNT, self::ALL_URL, self::FORM_URL, self::LIST ];

	/**
	 * @param list<Address> $addresses In the order of Contacts.
	 * @param list<Review>  $reviews   Newest first.
	 */
	private function __construct(
		public readonly array $addresses,
		public readonly array $reviews,
	) {
	}

	/**
	 * The reviews of this install's city, its addresses named in a language.
	 */
	public static function of( string $lang ): self {
		$city = SiteCity::current();
		$term = null === $city ? null : get_term( $city->term_id );
		if ( ! is_object( $term ) ) {
			return new self( [], [] );
		}

		$name = (string) $term->name;

		return self::from(
			self::rows( (array) Settings::in( PriceRows::SOURCE, 'contacts_cities' ), [ $name ] ),
			self::rows( (array) Settings::in( $lang, 'contacts_cities' ), [ $name, (string) pll_translate_string( $name, $lang ) ] )
		);
	}

	/**
	 * @param list<array<string, mixed>> $source The city's Ukrainian rows, which hold the reviews.
	 * @param list<array<string, mixed>> $shown  The city's rows in the page's language, in the same order.
	 */
	public static function from( array $source, array $shown ): self {
		$addresses = [];
		$reviews   = [];

		foreach ( $source as $i => $row ) {
			$address = PlainText::of( (string) ( $shown[ $i ]['address'] ?? $row['address'] ?? '' ) );

			$addresses[] = [
				'address'  => $address,
				'rating'   => is_numeric( $row[ self::RATING ] ?? null ) ? (float) $row[ self::RATING ] : null,
				'count'    => is_numeric( $row[ self::COUNT ] ?? null ) ? (int) $row[ self::COUNT ] : null,
				'all_url'  => (string) ( $row[ self::ALL_URL ] ?? '' ),
				'form_url' => (string) ( $row[ self::FORM_URL ] ?? '' ),
			];

			foreach ( is_array( $row[ self::LIST ] ?? null ) ? $row[ self::LIST ] : [] as $review ) {
				$reviews[] = [
					'author'  => trim( (string) ( $review['author'] ?? '' ) ),
					'rating'  => (int) ( $review['rating'] ?? 0 ),
					'date'    => (string) ( $review['date'] ?? '' ),
					'text'    => trim( (string) ( $review['text'] ?? '' ) ),
					'reply'   => trim( (string) ( $review['reply'] ?? '' ) ),
					'address' => $address,
				];
			}
		}

		// Newest first; reviews of one day keep the order they were entered in.
		$order = array_keys( $reviews );
		array_multisort( array_column( $reviews, 'date' ), SORT_DESC, SORT_STRING, $order, SORT_ASC, $reviews );

		return new self( $addresses, $reviews );
	}

	/**
	 * The rows of Contacts that name the city.
	 *
	 * @param list<string> $names
	 * @return list<array<string, mixed>>
	 */
	private static function rows( array $rows, array $names ): array {
		return array_values( array_filter( $rows, static fn( $row ): bool => is_array( $row ) && in_array( $row['city'] ?? null, $names, true ) ) );
	}
}
