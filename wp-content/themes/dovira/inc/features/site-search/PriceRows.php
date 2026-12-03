<?php

namespace dovira\SiteSearch;

/**
 * The price rows of this install. The Ukrainian and the Russian row of one
 * position are one row while both copies have as many rows; otherwise each
 * language has its own (DECISIONS 2026-11-05 — … by row index).
 */
final class PriceRows {

	public const SOURCE = 'uk';
	public const COPY = 'ru';

	/**
	 * Every row of every published Ukrainian service, to be shown in the given language.
	 *
	 * @return list<PriceRow>
	 */
	public static function all( string $lang ): array {
		$services = get_posts(
			[
				'post_type'   => 'service',
				'post_status' => 'publish',
				'numberposts' => -1,
				'lang'        => self::SOURCE,
			]
		);

		$rows = [];
		foreach ( $services as $service ) {
			array_push( $rows, ...self::of_service( $service, $lang ) );
		}

		return $rows;
	}

	/**
	 * The rows of one service, as its copy in the given language shows them.
	 *
	 * @param int $post_id That copy.
	 * @return list<PriceRow> Empty when the Ukrainian copy is not published.
	 */
	public static function of( int $post_id, string $lang ): array {
		$id      = self::SOURCE === $lang ? $post_id : (int) pll_get_post( $post_id, self::SOURCE );
		$service = $id > 0 ? get_post( $id ) : null;

		return is_object( $service ) && 'publish' === $service->post_status ? self::of_service( $service, $lang ) : [];
	}

	/**
	 * A service's titles in both languages; that of a copy that is not published is left out.
	 *
	 * @param string $lang The language of the service given.
	 */
	public static function titles( object $service, string $lang ): Title {
		$other = self::COPY === $lang ? self::SOURCE : self::COPY;
		$id    = (int) pll_get_post( $service->ID, $other );
		$copy  = $id > 0 ? get_post( $id ) : null;

		$title = is_object( $copy ) && 'publish' === $copy->post_status ? (string) $copy->post_title : '';

		return self::COPY === $lang
			? new Title( $title, (string) $service->post_title )
			: new Title( (string) $service->post_title, $title );
	}

	/**
	 * @return list<PriceRow>
	 */
	private static function of_service( object $service, string $lang ): array {
		$copy   = self::published_copy( $service );
		$uk     = self::prices( $service );
		$ru     = self::prices( $copy );
		$paired = count( $uk ) === count( $ru );

		if ( $paired ) {
			$shown = self::COPY === $lang ? $ru : $uk;
		} else {
			[ $uk, $ru ] = self::COPY === $lang ? [ [], $ru ] : [ $uk, [] ];
			$shown       = $uk ?: $ru;
		}

		$shown_from = self::COPY === $lang ? $copy : $service;

		$rows = [];
		foreach ( $shown as $index => $row ) {
			$price_page = (int) ( $row[ PricePageFields::ROW_FIELD ] ?? 0 );

			$rows[] = new PriceRow(
				(int) $shown_from->ID,
				$index,
				new Title( (string) ( $uk[ $index ]['title'] ?? '' ), (string) ( $ru[ $index ]['title'] ?? '' ) ),
				(string) $shown_from->post_title,
				(string) ( $row['title'] ?? '' ),
				(string) ( $row['description'] ?? '' ),
				is_array( $row['linked_page'] ?? null ) ? $row['linked_page'] : [],
				$price_page,
				PricePageLink::of( $price_page, $lang ),
				$uk[ $index ] ?? $row,
			);
		}

		return $rows;
	}

	private static function published_copy( object $service ): ?object {
		$id   = (int) pll_get_post( $service->ID, self::COPY );
		$copy = $id > 0 ? get_post( $id ) : null;

		return is_object( $copy ) && 'publish' === $copy->post_status ? $copy : null;
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private static function prices( ?object $post ): array {
		$rows = null === $post ? [] : dovira_get_acf_field( 'prices', $post->ID );

		return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [];
	}
}
