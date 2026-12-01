<?php

namespace dovira\SearchStats;

/**
 * Writes the rows of the table of clicks — its only writer is the route
 * (ClickController), after the request has been validated.
 */
final class ClickRepository {

	/**
	 * Inserts one row, created now in UTC.
	 *
	 * @param int|null $row_position The place of a price row in its price list, from 1; null for anything else.
	 * @return bool Whether the row was written.
	 */
	public static function insert( string $level, string $query_text, string $kind, int $post_id, ?int $row_position ): bool {
		global $wpdb;

		$written = $wpdb->insert(
			Schema::clicks_table_name(),
			[
				'level'        => $level,
				'query_text'   => $query_text,
				'kind'         => $kind,
				'post_id'      => $post_id,
				'row_position' => $row_position,
				'created_at'   => current_time( 'mysql', true ),
			],
			[ '%s', '%s', '%s', '%d', '%d', '%s' ]
		);

		return false !== $written;
	}
}
