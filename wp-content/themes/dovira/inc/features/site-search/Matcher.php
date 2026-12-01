<?php

namespace dovira\SiteSearch;

/**
 * The one rule that decides whether a query finds a title (DECISIONS
 * 2026-12-01 — A match is decided on the server by one rule).
 */
final class Matcher {

	/** @var list<string> The words of the query that count. */
	private array $words;

	public function __construct( string $query, private readonly Limits $limits ) {
		$this->words = array_values(
			array_filter(
				Normalizer::words( $query ),
				fn( string $word ): bool => mb_strlen( $word ) > $limits->ignored_length
			)
		);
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
		foreach ( $this->words as $word ) {
			if ( ! $this->is_in( $word, $form ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * @param list<string> $form
	 */
	private function is_in( string $word, array $form ): bool {
		$may_be_mistyped = mb_strlen( $word ) >= $this->limits->typo_length;

		foreach ( $form as $title_word ) {
			if ( str_starts_with( $title_word, $word ) ) {
				return true;
			}
			if ( $may_be_mistyped && self::is_one_letter_off( $word, $title_word ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * One letter wrong, missing, extra, or swapped with its neighbour: what is
	 * left between the words' common beginning and common end tells which.
	 */
	private static function is_one_letter_off( string $word, string $title_word ): bool {
		$a = mb_str_split( $word );
		$b = mb_str_split( $title_word );

		if ( abs( count( $a ) - count( $b ) ) > 1 ) {
			return false;
		}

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
