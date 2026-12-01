<?php

namespace dovira\SiteSearch;

/**
 * The synonym dictionary: groups of words and phrases that mean the same (the
 * setting `search_synonyms`, one list for both languages).
 *
 * @phpstan-type Entry list<string>
 */
final class Synonyms {

	public const SETTING = 'search_synonyms';
	public const GROUP_FIELD = 'words';

	/**
	 * @param list<list<list<string>>> $groups The entries of each group, each a word or the words of a phrase.
	 */
	private function __construct( public readonly array $groups ) {
	}

	/** The dictionary of this install. */
	public static function current(): self {
		$rows = Settings::in( PriceRows::SOURCE, self::SETTING );

		return self::of(
			array_map(
				static fn( mixed $row ): string => is_array( $row ) ? (string) ( $row[ self::GROUP_FIELD ] ?? '' ) : '',
				is_array( $rows ) ? array_values( $rows ) : []
			)
		);
	}

	/**
	 * @param list<string> $texts A group each, its words and phrases separated by commas.
	 */
	public static function of( array $texts ): self {
		$groups = [];
		foreach ( $texts as $text ) {
			$entries = array_values( array_filter( array_map( [ Normalizer::class, 'words' ], preg_split( '/[,;=]/', $text ) ?: [] ) ) );

			if ( count( $entries ) > 1 ) {
				$groups[] = $entries;
			}
		}

		return new self( $groups );
	}
}
