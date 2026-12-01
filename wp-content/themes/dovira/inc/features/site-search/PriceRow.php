<?php

namespace dovira\SiteSearch;

/**
 * One row of a service's price list as a search finds and shows it.
 */
final class PriceRow {

	/**
	 * @param int                  $post_id     The service's copy the row is shown from.
	 * @param int                  $index       The row's place in that copy's price list, from 0.
	 * @param Title                $title       What the rule looks in.
	 * @param string               $service     The service's title, in the language shown.
	 * @param string               $name        The row's title, in the language shown.
	 * @param string               $description The row's description, in the language shown.
	 * @param array<string, mixed> $linked_page The row's link; empty when it has none.
	 * @param int                  $price_page  The price page the row names, in the language shown; 0 when it names none.
	 * @param PricePageLink|null   $link        The link to that page; null when the row links nowhere.
	 * @param array<string, mixed> $prices      The ACF row the cities and the price are read from.
	 */
	public function __construct(
		public readonly int $post_id,
		public readonly int $index,
		public readonly Title $title,
		public readonly string $service,
		public readonly string $name,
		public readonly string $description,
		public readonly array $linked_page,
		public readonly int $price_page,
		public readonly ?PricePageLink $link,
		public readonly array $prices,
	) {
	}

	/** Whether the row is ticked for the city. */
	public function offered_in( int $term_id ): bool {
		return in_array( 'city_' . $term_id, (array) ( $this->prices['cities'] ?? [] ), true );
	}
}
