<?php

namespace dovira\SiteSearch;

/**
 * The limits of the matching rule, in letters.
 */
final class Limits {

	public const TYPO_FILTER = 'dovira_site_search_typo_length';
	public const IGNORED_FILTER = 'dovira_site_search_ignored_length';

	public const DEFAULT_TYPO_LENGTH = 5;
	public const DEFAULT_IGNORED_LENGTH = 2;

	/**
	 * @param int $typo_length    The shortest query word that may hold a misspelling.
	 * @param int $ignored_length A query word of this length or shorter is passed over.
	 */
	public function __construct(
		public readonly int $typo_length = self::DEFAULT_TYPO_LENGTH,
		public readonly int $ignored_length = self::DEFAULT_IGNORED_LENGTH,
	) {
	}

	/** The limits of this install. */
	public static function current(): self {
		return new self(
			max( 1, (int) apply_filters( self::TYPO_FILTER, self::DEFAULT_TYPO_LENGTH ) ),
			max( 0, (int) apply_filters( self::IGNORED_FILTER, self::DEFAULT_IGNORED_LENGTH ) ),
		);
	}
}
