<?php

namespace dovira\Seo;

/**
 * The breadcrumb trail of the open page: from the home page to the page
 * itself. The row on the page and Yoast's breadcrumb piece both take it from
 * here (docs/DOMAIN.md → Search engines).
 *
 * Read from the main query, so it is the same before, in and after the loop.
 *
 * @phpstan-type Item array{name: string, url: string|null}
 */
final class Trail {

	/**
	 * The section a page of a post type stands in: the Ukrainian slug of the
	 * section's page and the name the trail gives it.
	 */
	private const SECTIONS = [
		'service'  => [ 'services', 'Services' ],
		'employee' => [ 'employees', 'Team' ],
		'post'     => [ 'news', 'News' ],
		'vacancy'  => [ 'vacancies', 'Vacancies' ],
	];

	/**
	 * The items in order, the open page last and without an address. Empty for
	 * an address that has no trail: a missing one and a list of articles by
	 * category or by date.
	 *
	 * @return list<Item>
	 */
	public static function of_page(): array {
		$home = self::item( dovira_translate_string( 'Home' ), HomeLink::url() );

		if ( is_front_page() ) {
			return self::ended( [ $home ] );
		}

		if ( is_search() ) {
			return self::ended( [ $home, self::item( dovira_translate_string( 'Search' ) ) ] );
		}

		$id = (int) get_queried_object_id();

		if ( is_page() ) {
			return self::ended( [ $home, self::item( get_the_title( $id ) ) ] );
		}

		if ( ! is_singular( array_keys( self::SECTIONS ) ) ) {
			return [];
		}

		return self::ended( [ $home, ...self::section( (string) get_post_type( $id ) ), ...self::parents( $id ), self::item( get_the_title( $id ) ) ] );
	}

	/**
	 * The section's page, or nothing when the page's language has none.
	 *
	 * @return list<Item>
	 */
	private static function section( string $type ): array {
		[ $slug, $name ] = self::SECTIONS[ $type ];
		$url             = dovira_page_url( $slug );

		return '' === $url ? [] : [ self::item( dovira_translate_string( $name ), $url ) ];
	}

	/**
	 * The pages the page is a child of, the outermost first.
	 *
	 * @return list<Item>
	 */
	private static function parents( int $id ): array {
		return array_map(
			static fn( $parent ): array => self::item( get_the_title( $parent ), (string) get_permalink( $parent ) ),
			array_reverse( array_values( get_post_ancestors( $id ) ) )
		);
	}

	/**
	 * A name is plain text, as a visitor reads it: WordPress gives a title as
	 * HTML, where an apostrophe is an entity.
	 *
	 * @return Item
	 */
	private static function item( string $name, ?string $url = null ): array {
		$plain = html_entity_decode( wp_strip_all_tags( $name ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );

		return [
			'name' => trim( (string) preg_replace( '/\s+/u', ' ', $plain ) ),
			'url'  => $url,
		];
	}

	/**
	 * The trail with its last item, the open page, left without an address.
	 *
	 * @param non-empty-list<Item> $items
	 * @return list<Item>
	 */
	private static function ended( array $items ): array {
		$items[ count( $items ) - 1 ]['url'] = null;

		return $items;
	}
}
