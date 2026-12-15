<?php

namespace dovira\PriceList;

/**
 * The last run of the migration: the stored values of the price row's
 * removed sub-fields — `city_prices`, `cities`, `is_price_general`,
 * `linked_page` and their `_` key rows — deleted with `delete_post_meta()`
 * from every service copy, since `update_field()` cannot reach a field that
 * no longer exists (DECISIONS 2026-12-15 — Stored rows are brought to one
 * price by a WP-CLI command between two deploys …). Refused while a row is
 * still to be migrated; a dump comes first, and without it nothing is
 * deleted.
 *
 * @phpstan-import-type Entry from Migration
 */
final class CleanUp {

	/** A stored value of a removed sub-field of a `prices` row, or its key row. */
	public const OLD = '/^_?prices_\d+_(cities|is_price_general|linked_page|city_prices(_.*)?)$/';

	/**
	 * @param list<Entry> $entries The migration's plan, as `Migration::plan()` gave it.
	 * @param object|null $dump    Has `ensure( string $session ): string`; null is `content-mcp`'s `Dump`.
	 * @return array{dump: string, deleted: int, services: int}|\WP_Error
	 */
	public static function run( array $entries, ?object $dump = null ) {
		$left = count( array_filter( $entries, static fn( array $entry ): bool => $entry['plan']->changes() ) );
		if ( $left > 0 ) {
			return new \WP_Error(
				'dovira_price_list_unmigrated',
				sprintf( '%d service(s) still have rows to migrate: run "wp dovira prices-migrate" first. Nothing was deleted.', $left )
			);
		}

		$found = [];
		foreach ( self::services() as $id ) {
			$keys = array_values( array_filter( array_map( 'strval', array_keys( (array) get_post_meta( $id ) ) ), static fn( string $key ): bool => 1 === preg_match( self::OLD, $key ) ) );
			if ( [] !== $keys ) {
				$found[ $id ] = $keys;
			}
		}

		if ( [] === $found ) {
			return [
				'dump'     => '',
				'deleted'  => 0,
				'services' => 0,
			];
		}

		try {
			$file = ( $dump ?? new \dovira\ContentMcp\Dump() )->ensure( '' );
		} catch ( \Throwable $e ) {
			return new \WP_Error( 'dovira_price_list_no_dump', 'No database dump could be taken, so nothing was deleted: ' . $e->getMessage() );
		}

		$deleted = 0;
		foreach ( $found as $id => $keys ) {
			foreach ( $keys as $key ) {
				$deleted += delete_post_meta( $id, $key ) ? 1 : 0;
			}
		}

		return [
			'dump'     => (string) $file,
			'deleted'  => $deleted,
			'services' => count( $found ),
		];
	}

	/**
	 * Every service copy, in every status and language, the trash included.
	 *
	 * @return list<int>
	 */
	private static function services(): array {
		$ids = get_posts(
			[
				'post_type'        => 'service',
				'post_status'      => array_values( array_diff( array_keys( get_post_stati() ), [ 'auto-draft', 'inherit' ] ) ),
				'numberposts'      => -1,
				'fields'           => 'ids',
				'lang'             => '',
				'suppress_filters' => false,
			]
		);

		return array_values( array_map( 'intval', (array) $ids ) );
	}
}
