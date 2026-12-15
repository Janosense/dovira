<?php

namespace dovira\PriceList;

use dovira\CityPopup\Sites;

/**
 * The migration of this install's stored price rows to one price: every
 * service with rows, in every status (the trash included, so a restored
 * service brings back no old row), planned with its Russian copy. Planning
 * reads only; an install without a `service-city` term of its own city is
 * refused.
 *
 * @phpstan-type Entry array{service: object, copy: object|null, plan: ServicePlan}
 */
final class Migration {

	/** What a write fires: drops the page copies and the kept list of price rows (`page-cache`). */
	public const CHANGED = 'dovira_content_changed';

	/** The sub-fields a write sets on a kept row. */
	private const WRITTEN = [ 'is_price_general', 'price', 'cities' ];

	/**
	 * @return list<Entry>|\WP_Error
	 */
	public static function plan() {
		$term_id = self::term_id();
		if ( $term_id instanceof \WP_Error ) {
			return $term_id;
		}

		LegacyFields::register( $term_id, self::term_ids() );
		try {
			return self::plan_for( $term_id );
		} finally {
			LegacyFields::unregister();
		}
	}

	/**
	 * @return list<Entry>
	 */
	private static function plan_for( int $term_id ): array {

		$services = get_posts(
			[
				'post_type'        => 'service',
				'post_status'      => array_values( array_diff( array_keys( get_post_stati() ), [ 'auto-draft', 'inherit' ] ) ),
				'numberposts'      => -1,
				'orderby'          => [ 'menu_order' => 'ASC', 'title' => 'ASC' ],
				'lang'             => '',
				'suppress_filters' => false,
			]
		);

		$entries = [];
		foreach ( $services as $service ) {
			$id = (int) $service->ID;
			if ( 'ru' === pll_get_post_language( $id, 'slug' ) ) {
				if ( (int) pll_get_post( $id, 'uk' ) > 0 ) {
					continue; // Planned with its Ukrainian copy.
				}
				$rows = self::rows( $id );
				if ( [] !== $rows ) {
					$entries[] = [
						'service' => $service,
						'copy'    => null,
						'plan'    => ServicePlan::of( null, $rows, $term_id ),
					];
				}
				continue;
			}

			$copy_id = (int) pll_get_post( $id, 'ru' );
			$copy    = $copy_id > 0 ? get_post( $copy_id ) : null;
			$copy    = is_object( $copy ) ? $copy : null;
			$uk      = self::rows( $id );
			$ru      = null === $copy ? null : self::rows( $copy_id );
			if ( [] === $uk && [] === ( $ru ?? [] ) ) {
				continue;
			}

			$entries[] = [
				'service' => $service,
				'copy'    => $copy,
				'plan'    => ServicePlan::of( $uk, $ru, $term_id ),
			];
		}

		return $entries;
	}

	/**
	 * Writes what the plan changes: nothing, and no dump, when nothing is left
	 * to change; otherwise a database dump first — none, no write — then each
	 * changed copy's whole `prices` repeater, then one change for the page
	 * copies and the search's kept list.
	 *
	 * @param list<Entry> $entries The plan, as `plan()` gave it.
	 * @param object|null $dump    Has `ensure( string $session ): string`; null is `content-mcp`'s `Dump`.
	 * @return array{dump: string, copies: int, services: int}|\WP_Error
	 */
	public static function write( array $entries, ?object $dump = null ) {
		$term_id = self::term_id();
		if ( $term_id instanceof \WP_Error ) {
			return $term_id;
		}

		LegacyFields::register( $term_id, self::term_ids() );
		try {
			return self::write_for( $entries, $dump, $term_id );
		} finally {
			LegacyFields::unregister();
		}
	}

	/**
	 * @param list<Entry> $entries
	 * @return array{dump: string, copies: int, services: int}|\WP_Error
	 */
	private static function write_for( array $entries, ?object $dump, int $term_id ) {

		$writes   = [];
		$services = 0;
		foreach ( $entries as $entry ) {
			if ( ! $entry['plan']->changes() ) {
				continue;
			}
			++$services;
			$copies = [
				[ $entry['plan']->uk, (int) $entry['service']->ID ],
				[ $entry['plan']->ru, (int) ( null !== $entry['plan']->uk ? ( $entry['copy']->ID ?? 0 ) : $entry['service']->ID ) ],
			];
			foreach ( $copies as [ $copy, $post_id ] ) {
				if ( null === $copy || $post_id <= 0 || ! ServicePlan::changed( $copy ) ) {
					continue;
				}
				$repeater = self::repeater( $post_id );
				if ( $repeater instanceof \WP_Error ) {
					return $repeater;
				}
				$writes[] = [ $post_id, $repeater['key'], MigratedRows::of( $repeater['rows'], $repeater['keys'], $copy, $term_id ) ];
			}
		}

		if ( [] === $writes ) {
			return [
				'dump'     => '',
				'copies'   => 0,
				'services' => 0,
			];
		}

		try {
			$file = ( $dump ?? new \dovira\ContentMcp\Dump() )->ensure( '' );
		} catch ( \Throwable $e ) {
			return new \WP_Error( 'dovira_price_list_no_dump', 'No database dump could be taken, so nothing was changed: ' . $e->getMessage() );
		}

		foreach ( $writes as [ $post_id, $key, $rows ] ) {
			update_field( $key, $rows, $post_id );
		}
		do_action( self::CHANGED );

		return [
			'dump'     => (string) $file,
			'copies'   => count( $writes ),
			'services' => $services,
		];
	}

	/**
	 * Every `service-city` term, one city column each.
	 *
	 * @return list<int>
	 */
	private static function term_ids(): array {
		$ids = get_terms(
			[
				'taxonomy'   => 'service-city',
				'hide_empty' => false,
				'fields'     => 'ids',
			]
		);

		return is_array( $ids ) ? array_values( array_map( 'intval', $ids ) ) : [];
	}

	/**
	 * This install's `service-city` term, or the refusal.
	 *
	 * @return int|\WP_Error
	 */
	private static function term_id() {
		$city = ( new Sites( (string) get_site_url() ) )->city();
		$term = get_term_by( 'slug', $city, 'service-city' );
		if ( ! is_object( $term ) || ! isset( $term->term_id ) ) {
			return new \WP_Error(
				'dovira_price_list_no_city',
				sprintf( 'This install has no "service-city" term with the slug "%s", so it cannot tell which rows it shows. Nothing was changed.', $city )
			);
		}

		return (int) $term->term_id;
	}

	/**
	 * A copy's stored rows, formatted, as the service page reads them.
	 *
	 * @return list<array<string, mixed>>
	 */
	private static function rows( int $post_id ): array {
		$rows = get_field( 'prices', $post_id );

		return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [];
	}

	/**
	 * A copy's `prices` repeater, raw: its field key, its sub-field keys by
	 * name and its rows keyed by field key, in the order of the formatted rows.
	 *
	 * @return array{key: string, keys: array<string, string>, rows: list<array<string, mixed>>}|\WP_Error
	 */
	private static function repeater( int $post_id ) {
		$field = get_field_object( 'prices', $post_id, false, false );
		$keys  = [];
		foreach ( is_array( $field ) ? (array) ( $field['sub_fields'] ?? [] ) : [] as $sub ) {
			$keys[ (string) ( $sub['name'] ?? '' ) ] = (string) ( $sub['key'] ?? '' );
		}
		if ( ! is_array( $field ) || empty( $field['key'] ) || array_diff( self::WRITTEN, array_keys( array_filter( $keys ) ) ) ) {
			return new \WP_Error( 'dovira_price_list_no_field', sprintf( 'Service %d has no "prices" field with %s, so nothing was changed.', $post_id, implode( ', ', self::WRITTEN ) ) );
		}

		$rows = get_field( (string) $field['key'], $post_id, false );

		return [
			'key'  => (string) $field['key'],
			'keys' => $keys,
			'rows' => is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [],
		];
	}
}
