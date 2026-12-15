<?php

namespace dovira\PriceList;

use WP_CLI;

require_once __DIR__ . '/StoredRow.php';
require_once __DIR__ . '/ServicePlan.php';
require_once __DIR__ . '/Migration.php';
require_once __DIR__ . '/../city-popup/Sites.php';

/**
 * `wp dovira prices-migrate`: brings this install's stored price rows to one
 * price each.
 *
 * @phpstan-import-type Copy from ServicePlan
 */
class MigrateCommand {

	/**
	 * Lists what the migration to one price per row changes on this install.
	 *
	 * Every row this install's city shows keeps the price the site shows for it
	 * today, as its one price; every row it does not show is deleted; the
	 * Russian copy of a service with as many rows follows the Ukrainian rows.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : List the rows to delete, the prices to move and the links lost, and write nothing.
	 *
	 * ## EXAMPLES
	 *
	 *     wp dovira prices-migrate --dry-run
	 *
	 * @param array<int, string>    $args       Positional arguments (none).
	 * @param array<string, string> $assoc_args Flags.
	 */
	public function __invoke( array $args, array $assoc_args ): void {
		if ( empty( $assoc_args['dry-run'] ) ) {
			WP_CLI::error( 'Only the list is available: run "wp dovira prices-migrate --dry-run". Nothing was changed.' );
		}

		$entries = Migration::plan();
		if ( is_wp_error( $entries ) ) {
			WP_CLI::error( $entries->get_error_message() );
		}

		$totals   = array_fill_keys( [ 'kept', 'deleted', 'moved', 'changed', 'links' ], 0 );
		$unpaired = [];

		foreach ( $entries as $entry ) {
			$plan    = $entry['plan'];
			$service = $entry['service'];
			$copy    = $entry['copy'];
			$lines   = [];

			foreach ( [ 'uk' => $plan->uk, 'ru' => $plan->ru ] as $lang => $rows ) {
				if ( null === $rows ) {
					continue;
				}
				$post  = 'ru' === $lang && null !== $copy ? $copy : $service;
				$lines = array_merge( $lines, self::copy_lines( $lang, (int) $post->ID, $rows, $plan->paired && 'ru' === $lang, $totals ) );
			}

			if ( $plan->unpaired() ) {
				$unpaired[] = sprintf( '%s (#%d)', $service->post_title, $service->ID );
			}

			$head = sprintf( '%s (#%d%s, %s)', $service->post_title, $service->ID, null !== $copy ? ', ru #' . $copy->ID : '', $service->post_status );
			if ( [] === $lines ) {
				continue;
			}
			WP_CLI::log( '' );
			WP_CLI::log( $head . ( $plan->unpaired() ? ' — the copies differ in rows: each copy by its own values' : '' ) );
			foreach ( $lines as $line ) {
				WP_CLI::log( $line );
			}
		}

		WP_CLI::log( '' );
		WP_CLI::log( sprintf( 'Services with rows: %d.', count( $entries ) ) );
		WP_CLI::log( sprintf( 'Rows kept: %d, of them with a price moved from the city column: %d, with a price other than the copy shows today: %d.', $totals['kept'], $totals['moved'], $totals['changed'] ) );
		WP_CLI::log( sprintf( 'Rows deleted: %d.', $totals['deleted'] ) );
		WP_CLI::log( sprintf( 'Linked-page links lost: %d.', $totals['links'] ) );
		WP_CLI::log( [] === $unpaired ? 'Services whose copies differ in rows: none.' : 'Services whose copies differ in rows: ' . implode( ', ', $unpaired ) . '.' );
		WP_CLI::success( 'Dry run: nothing was changed.' );
	}

	/**
	 * The lines of one copy, and its counts added to the totals.
	 *
	 * @param Copy               $rows    The copy's plan.
	 * @param array<string, int> $totals  The run's counts.
	 * @return list<string>
	 */
	private static function copy_lines( string $lang, int $post_id, array $rows, bool $follows, array &$totals ): array {
		$lines = [];

		foreach ( $rows['deleted'] as $row ) {
			$lines[] = sprintf( '    delete row %d «%s»', $row['index'] + 1, $row['title'] );
		}
		foreach ( $rows['kept'] as $row ) {
			$changed = $row['price'] !== $row['was'];
			if ( ! $row['from_city'] && ! $changed ) {
				continue;
			}
			$lines[] = sprintf(
				'    price of row %d «%s»: %s%s%s',
				$row['index'] + 1,
				$row['title'],
				self::amount( $row['price'] ),
				$row['from_city'] ? ', from the city column' : '',
				$changed ? sprintf( ' (this copy shows %s today)', self::amount( $row['was'] ) ) : ''
			);
			$totals['moved']   += $row['from_city'] ? 1 : 0;
			$totals['changed'] += $changed ? 1 : 0;
		}
		foreach ( $rows['links'] as $row ) {
			$lines[] = sprintf( '    link lost on row %d «%s»: %s', $row['index'] + 1, $row['title'], $row['url'] );
		}

		$totals['kept']    += count( $rows['kept'] );
		$totals['deleted'] += count( $rows['deleted'] );
		$totals['links']   += count( $rows['links'] );

		if ( [] === $lines ) {
			return [];
		}

		$head = sprintf( '  %s #%d: %d kept, %d deleted%s', $lang, $post_id, count( $rows['kept'] ), count( $rows['deleted'] ), $follows ? ', following the Ukrainian rows' : '' );

		return array_merge( [ $head ], $lines );
	}

	private static function amount( int|float|null $price ): string {
		return null === $price ? 'none (the city\'s phone)' : (string) $price;
	}
}
