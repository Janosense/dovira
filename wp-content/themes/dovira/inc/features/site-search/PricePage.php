<?php

namespace dovira\SiteSearch;

/**
 * What a price page shows: the price rows that name it, in this install's
 * city, and that city's contacts.
 *
 * @phpstan-type Row array{service: string, title: string, description: string, linked_page: array<string, mixed>, link: PricePageLink|null, city: string, price: int|float|null, phone: string}
 */
final class PricePage {

	/**
	 * @param list<Row>     $rows The rows of this city that name the page, in the price list's order.
	 * @param SiteCity|null $city Null when the install has no term of its own city.
	 */
	private function __construct(
		public readonly array $rows,
		public readonly ?SiteCity $city,
	) {
	}

	/**
	 * @param int    $page_id The price page, the copy that is open.
	 * @param string $lang    Its language, whose rows name it.
	 */
	public static function of( int $page_id, string $lang ): self {
		$city = SiteCity::current();

		return self::among( null === $city ? [] : PriceRows::all( $lang ), $page_id, $city );
	}

	/**
	 * The page over rows already read.
	 *
	 * @param list<PriceRow> $all  The rows of the page's language.
	 * @param SiteCity|null  $city This install's city.
	 */
	public static function among( array $all, int $page_id, ?SiteCity $city ): self {
		$rows = [];
		foreach ( null === $city ? [] : $all as $row ) {
			if ( $row->price_page === $page_id && $row->offered_in( $city->term_id ) ) {
				$rows[] = $city->shown( $row );
			}
		}

		return new self( $rows, $city );
	}

	/**
	 * The row whose price the page shows: the lowest one, the earlier of equal
	 * ones. Null when no row has a price here.
	 *
	 * @return Row|null
	 */
	public function priced(): ?array {
		$lowest = null;
		foreach ( $this->rows as $row ) {
			if ( null !== $row['price'] && ( null === $lowest || $row['price'] < $lowest['price'] ) ) {
				$lowest = $row;
			}
		}

		return $lowest;
	}

	/** Whether the price is only the lowest one: «від», and the table of the rows. */
	public function has_several(): bool {
		return count( $this->rows ) > 1;
	}

	/**
	 * The row «Записатись» is for, null when no row names the page.
	 *
	 * @return Row|null
	 */
	public function booked(): ?array {
		return $this->rows[0] ?? null;
	}
}
