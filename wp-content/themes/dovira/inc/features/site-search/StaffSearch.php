<?php

namespace dovira\SiteSearch;

/**
 * The staff members of this install's city a query finds, in the order the
 * results page lists them (DECISIONS 2026-12-09 — A staff member is looked
 * for in the name and the position only).
 */
final class StaffSearch {

	public const POST_TYPE = 'employee';
	public const POSITION_FIELD = 'position';

	/**
	 * Published staff members of this city, in the language of the page, whose
	 * name and position together hold every counted word of the query: those
	 * found by the name alone first, then the rest, each in the order of the
	 * team page.
	 *
	 * @param string      $query What the visitor typed.
	 * @param string|null $lang  The language of the page, `uk` or `ru`; null for the current one.
	 * @return list<object> The `employee` posts.
	 */
	public static function find( string $query, ?string $lang = null ): array {
		$city = SiteCity::current();
		if ( null === $city ) {
			return [];
		}

		// The rule without misspellings and without the dictionary.
		$matcher = new Matcher( $query, new Limits( PHP_INT_MAX, Limits::current()->ignored_length ) );
		if ( ! $matcher->has_words() ) {
			return [];
		}

		// The arguments of the team block, which the order plugin sorts as the
		// team page; each language has its own copy of a card.
		$staff = get_posts(
			[
				'numberposts' => -1,
				'post_type'   => self::POST_TYPE,
				'post_status' => 'publish',
				'lang'        => $lang ?? (string) pll_current_language( 'slug' ),
				'tax_query'   => [
					[
						'taxonomy' => 'service-city',
						'field'    => 'term_id',
						'terms'    => $city->term_id,
					],
				],
			]
		);

		$by_name     = [];
		$by_position = [];
		foreach ( $staff as $member ) {
			$name = (string) $member->post_title;

			if ( $matcher->finds( new Title( $name ) ) ) {
				$by_name[] = $member;
			} elseif ( $matcher->finds( new Title( $name . ' ' . self::position_of( (int) $member->ID ) ) ) ) {
				$by_position[] = $member;
			}
		}

		return array_merge( $by_name, $by_position );
	}

	/** The position of a staff member, '' when there is none. */
	public static function position_of( int $id ): string {
		$position = dovira_get_acf_field( self::POSITION_FIELD, $id );

		return is_string( $position ) ? trim( $position ) : '';
	}
}
