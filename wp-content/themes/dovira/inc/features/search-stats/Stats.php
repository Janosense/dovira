<?php

namespace dovira\SearchStats;

/**
 * Reads what the daily report prints: two queries per level — yesterday and
 * the last 28 days — top five each, and on the weekly day the week's header
 * queries that found nothing, straight from the table every time
 * (docs/ARCHITECTURE.md → Flows → Daily report → search blocks).
 */
final class Stats {

	/** The filter that names the day of the weekly «шукали й не знайшли» list, as an ISO-8601 weekday. */
	public const WEEKDAY_FILTER = 'dovira_search_stats_not_found_weekday';

	/** Monday (DECISIONS "The weekly «шукали й не знайшли» list is a block of Monday's daily report"). */
	public const DEFAULT_WEEKDAY = 1;

	/**
	 * The day of the weekly list, 1 (Monday) to 7 (Sunday); any other value
	 * the filter returns means Monday.
	 */
	public static function weekday(): int {
		$weekday = apply_filters( self::WEEKDAY_FILTER, self::DEFAULT_WEEKDAY );

		return is_int( $weekday ) && $weekday >= 1 && $weekday <= 7 ? $weekday : self::DEFAULT_WEEKDAY;
	}

	/**
	 * @param int|null $now Unix time the periods are measured from; the current time when null.
	 */
	public static function build( ?int $now = null ): SearchStats {
		$now          = $now ?? time();
		$yesterday    = Periods::yesterday( $now );
		$last_28_days = Periods::last_28_days( $now );

		$lists = [];

		foreach ( [ RecordController::LEVEL_SITE, RecordController::LEVEL_SERVICES, RecordController::LEVEL_SERVICE ] as $level ) {
			$lists[] = Repository::top( $level, $yesterday['from'], $yesterday['to'] );
			$lists[] = Repository::top( $level, $last_28_days['from'], $last_28_days['to'] );
		}

		// The week's list, empty and not queried on any other day.
		$week    = Periods::last_7_days( $now );
		$lists[] = Periods::is_weekday( $now, self::weekday() ) ? Repository::not_found( $week['from'], $week['to'] ) : [];

		return new SearchStats( ...$lists );
	}
}
