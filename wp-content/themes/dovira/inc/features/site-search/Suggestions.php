<?php

namespace dovira\SiteSearch;

/**
 * What the header search suggests while a visitor types: price pages, then
 * price rows, then services, of this install's city.
 *
 * @phpstan-type Group array{name: string, items: list<array<string, mixed>>}
 */
final class Suggestions {

	public const LENGTH_FILTER = 'dovira_site_search_suggestions_length';
	public const SIZE_FILTER = 'dovira_site_search_suggestions_size';

	public const DEFAULT_LENGTH = 3;
	public const DEFAULT_SIZE = 3;

	public const PRICE_PAGES = 'price_pages';
	public const PRICES = 'prices';
	public const SERVICES = 'services';

	/** Where a published service is looked for. */
	private const QUERY = [
		'post_type'   => 'service',
		'post_status' => 'publish',
		'numberposts' => -1,
	];

	/** @var list<PriceRow> Every row, offered here or not. */
	private array $rows;

	/** @var list<PriceRow> The rows the query finds here. */
	private array $found;

	private function __construct(
		private readonly Matcher $matcher,
		private readonly string $lang,
		private readonly ?SiteCity $city,
	) {
		$this->rows  = null === $city ? [] : PriceRows::all( $lang );
		$this->found = null === $city ? [] : PriceSearch::among( $this->rows, $matcher, $city );
	}

	/** The shortest query that is searched, in letters. */
	public static function shortest_query(): int {
		return max( 1, (int) apply_filters( self::LENGTH_FILTER, self::DEFAULT_LENGTH ) );
	}

	/**
	 * The groups that have anything, in their order.
	 *
	 * @param string $query   What the visitor typed.
	 * @param string $lang    The language of the page, `uk` or `ru`.
	 * @param int    $outside A service's copy in that language: only the price rows of the other services, every one of them.
	 * @return list<Group>|null Null when the query is not searched: it is too short, or holds only ignored words.
	 */
	public static function find( string $query, string $lang, int $outside = 0 ): ?array {
		if ( mb_strlen( implode( '', Normalizer::words( $query ) ) ) < self::shortest_query() ) {
			return null;
		}

		$matcher = Matcher::current( $query );
		if ( ! $matcher->has_words() ) {
			return null;
		}

		$suggestions = new self( $matcher, $lang, SiteCity::current() );

		if ( $outside > 0 ) {
			$items = $suggestions->prices( $outside );

			return [] === $items ? [] : [
				[
					'name'  => self::PRICES,
					'items' => $items,
				],
			];
		}

		$groups = [];
		foreach ( [
			self::PRICE_PAGES => $suggestions->price_pages(),
			self::PRICES      => $suggestions->prices(),
			self::SERVICES    => $suggestions->services(),
		] as $name => $items ) {
			$items = array_slice( $items, 0, self::size( $name ) );
			if ( [] !== $items ) {
				$groups[] = [
					'name'  => $name,
					'items' => $items,
				];
			}
		}

		return $groups;
	}

	private static function size( string $group ): int {
		return max( 0, (int) apply_filters( self::SIZE_FILTER, self::DEFAULT_SIZE, $group ) );
	}

	/**
	 * The pages found by their own title or through a found row that names them.
	 *
	 * @return list<array{title: string, service: string, price: int|float|null, is_from: bool, url: string, post: int}>
	 */
	private function price_pages(): array {
		$named = array_map( static fn( PriceRow $row ): int => $row->price_page, $this->found );

		$pages = get_posts(
			self::QUERY + [
				'lang'       => $this->lang,
				'meta_key'   => '_wp_page_template',
				'meta_value' => PricePageFields::TEMPLATE,
			]
		);

		$items = [];
		foreach ( $pages as $page ) {
			$link = PricePageLink::of( (int) $page->ID, $this->lang );
			if ( null === $link || ! ( in_array( (int) $page->ID, $named, true ) || $this->matcher->finds( $link->titles ) ) ) {
				continue;
			}

			$price_page = PricePage::among( $this->rows, (int) $page->ID, $this->city );
			$price      = $price_page->priced()['price'] ?? null;
			$parent     = $page->post_parent > 0 ? get_post( $page->post_parent ) : null;

			$items[] = [
				'title'   => $link->title,
				'service' => (string) ( $parent->post_title ?? '' ),
				'price'   => $price,
				'is_from' => null !== $price && $price_page->has_several(),
				'url'     => $link->url,
				'post'    => $link->id,
			];
		}

		return $items;
	}

	/**
	 * @param int $outside The service whose rows are left out; 0 for none.
	 * @return list<array{title: string, service: string, price: int|float|null, url: string, post: int, row: int}> `row` is the row's place in the price list of its service, from 1.
	 */
	private function prices( int $outside = 0 ): array {
		return array_map(
			function ( PriceRow $row ): array {
				$shown = $this->city->shown( $row );

				return [
					'title'   => $shown['title'],
					'service' => $shown['service'],
					'price'   => $shown['price'],
					'url'     => PriceRowAddress::of( $row ),
					'post'    => $row->post_id,
					'row'     => $row->index + 1,
				];
			},
			array_values( array_filter( $this->found, static fn( PriceRow $row ): bool => $row->post_id !== $outside ) )
		);
	}

	/**
	 * The services found by their title or one of their rows, those with more
	 * found rows first. Only services without a parent: a page below one is
	 * not a service of its own.
	 *
	 * @return list<array{title: string, count: int, url: string, post: int}> `url` is at the first found row, when there is one.
	 */
	private function services(): array {
		$items = [];
		foreach ( get_posts( self::QUERY + [ 'lang' => $this->lang ] ) as $service ) {
			if ( $service->post_parent > 0 || PricePageLink::is_price_page( (int) $service->ID ) ) {
				continue;
			}

			$rows = array_values( array_filter( $this->found, static fn( PriceRow $row ): bool => $row->post_id === (int) $service->ID ) );
			if ( [] === $rows && ! $this->matcher->finds( PriceRows::titles( $service, $this->lang ) ) ) {
				continue;
			}

			$items[] = [
				'title' => (string) $service->post_title,
				'count' => count( $rows ),
				'url'   => [] === $rows ? (string) get_permalink( $service->ID ) : PriceRowAddress::of( $rows[0] ),
				'post'  => (int) $service->ID,
			];
		}

		usort( $items, static fn( array $a, array $b ): int => $b['count'] <=> $a['count'] );

		return $items;
	}
}
