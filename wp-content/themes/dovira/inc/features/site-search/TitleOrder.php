<?php

namespace dovira\SiteSearch;

/**
 * The order of what a query found: the titles that are exactly the query,
 * then those that begin with it, then the rest, each in the order given.
 */
final class TitleOrder {

	private const EXACT = 0;
	private const BEGINS = 1;
	private const REST = 2;

	/**
	 * @template T
	 * @param array<array-key, T> $items
	 * @param callable(T): Title  $title
	 * @return array<array-key, T> A list stays a list, other keys are kept.
	 */
	public static function of( string $query, array $items, callable $title ): array {
		$words = Normalizer::words( $query );
		if ( [] === $words ) {
			return $items;
		}

		$ranks = array_map( static fn( mixed $item ): int => self::rank( $words, $title( $item ) ), $items );

		// The sorts of PHP keep the order of equals.
		asort( $ranks );
		$ordered = array_replace( $ranks, $items );

		return array_is_list( $items ) ? array_values( $ordered ) : $ordered;
	}

	/**
	 * By the better of the title's two language forms.
	 *
	 * @param list<string> $words The words of the query.
	 */
	private static function rank( array $words, Title $title ): int {
		$query = implode( ' ', $words );
		$forms = array_map( static fn( array $form ): string => implode( ' ', $form ), $title->forms );

		if ( in_array( $query, $forms, true ) ) {
			return self::EXACT;
		}

		return [] === array_filter( $forms, static fn( string $form ): bool => str_starts_with( $form, $query ) ) ? self::REST : self::BEGINS;
	}
}
