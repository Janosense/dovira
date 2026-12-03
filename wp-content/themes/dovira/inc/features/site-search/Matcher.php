<?php

namespace dovira\SiteSearch;

/**
 * The one rule that decides whether a query finds a title (DECISIONS
 * 2026-12-01 — A match is decided on the server by one rule).
 */
final class Matcher {

	/** @var list<string> The words of the query that count. */
	private array $words;

	/** @var array<int, list<list<string>>> What else each word may be found as: the other words and phrases of its groups. */
	private array $synonyms;

	public function __construct( string $query, private readonly Limits $limits, ?Synonyms $synonyms = null ) {
		$this->words    = $this->counted( Normalizer::words( $query ) );
		$this->synonyms = $this->synonyms_in( $synonyms->groups ?? [] );
	}

	/** The rule with the limits and the dictionary of this install. */
	public static function current( string $query ): self {
		return new self( $query, Limits::current(), Synonyms::current() );
	}

	/** Whether the query holds a word that counts; without one it finds nothing. */
	public function has_words(): bool {
		return [] !== $this->words;
	}

	/**
	 * Every counted word of the query is in one and the same form of the
	 * title. A query without a counted word finds nothing.
	 */
	public function finds( Title $title ): bool {
		if ( [] === $this->words ) {
			return false;
		}

		foreach ( $title->forms as $form ) {
			if ( $this->all_in( $form ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @param list<string> $form The words of one form of a title.
	 */
	private function all_in( array $form ): bool {
		foreach ( $this->words as $place => $word ) {
			if ( ! $this->is_in( $word, $form ) && ! $this->is_meant_in( $place, $form ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Whether a synonym of the word at the place is in the form, a phrase with all its words.
	 *
	 * @param list<string> $form
	 */
	private function is_meant_in( int $place, array $form ): bool {
		foreach ( $this->synonyms[ $place ] ?? [] as $entry ) {
			if ( [] === array_filter( $entry, fn( string $word ): bool => ! $this->is_in( $word, $form ) ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @param list<string> $form
	 */
	private function is_in( string $word, array $form ): bool {
		foreach ( $form as $title_word ) {
			if ( $this->is_begun_or_mistyped( $word, $title_word ) ) {
				return true;
			}
		}

		return false;
	}

	private function is_begun_or_mistyped( string $word, string $whole ): bool {
		return str_starts_with( $whole, $word )
			|| ( mb_strlen( $word ) >= $this->limits->typo_length && self::is_one_letter_off( $word, $whole ) );
	}

	/**
	 * A word of the query stands for a group when the query holds an entry of
	 * the group at that place, a phrase with all its words in a row.
	 *
	 * @param list<list<list<string>>> $groups
	 * @return array<int, list<list<string>>> The entries of those groups by the word's place.
	 */
	private function synonyms_in( array $groups ): array {
		$synonyms = [];
		foreach ( $groups as $group ) {
			$entries = array_values( array_filter( array_map( [ $this, 'counted' ], $group ) ) );

			foreach ( $this->places_of( $entries ) as $place ) {
				$synonyms[ $place ] = array_merge( $synonyms[ $place ] ?? [], $entries );
			}
		}

		return $synonyms;
	}

	/**
	 * @param list<list<string>> $entries
	 * @return list<int> The places of the query's words that make up any of the entries.
	 */
	private function places_of( array $entries ): array {
		$places = [];
		foreach ( $entries as $entry ) {
			$length = count( $entry );

			for ( $first = 0; $first + $length <= count( $this->words ); $first++ ) {
				$said = array_slice( $this->words, $first, $length );

				if ( ! in_array( false, array_map( [ $this, 'is_begun_or_mistyped' ], $said, $entry ), true ) ) {
					array_push( $places, ...range( $first, $first + $length - 1 ) );
				}
			}
		}

		return array_values( array_unique( $places ) );
	}

	/**
	 * @param list<string> $words
	 * @return list<string> Those that are not passed over.
	 */
	private function counted( array $words ): array {
		return array_values( array_filter( $words, fn( string $word ): bool => mb_strlen( $word ) > $this->limits->ignored_length ) );
	}

	/**
	 * One letter wrong, missing, extra, or swapped with its neighbour: what is
	 * left between the words' common beginning and common end tells which.
	 */
	private static function is_one_letter_off( string $word, string $title_word ): bool {
		if ( abs( mb_strlen( $word ) - mb_strlen( $title_word ) ) > 1 ) {
			return false;
		}

		$a = mb_str_split( $word );
		$b = mb_str_split( $title_word );

		while ( [] !== $a && [] !== $b && $a[0] === $b[0] ) {
			array_shift( $a );
			array_shift( $b );
		}
		while ( [] !== $a && [] !== $b && end( $a ) === end( $b ) ) {
			array_pop( $a );
			array_pop( $b );
		}

		if ( count( $a ) <= 1 && count( $b ) <= 1 ) {
			return true;
		}

		return 2 === count( $a ) && array_reverse( $a ) === $b;
	}
}
