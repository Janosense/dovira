<?php

namespace dovira\SiteSearch;

/**
 * What the two filters look in: a row of a service's price list, and a tile
 * of the services list. The browser only asks whether the text holds what is
 * typed, so everything a filter knows is written into it here.
 */
final class SearchText {

	/** Between two texts; normalized words never hold it, so no typed text runs over it. */
	private const SEPARATOR = '|';

	/** @var list<array{matchers: list<Matcher>, texts: list<string>}> The groups of the dictionary. */
	private array $groups;

	private function __construct( Synonyms $synonyms, Limits $limits ) {
		$this->groups = array_map(
			static function ( array $entries ) use ( $limits ): array {
				$texts = array_map( static fn( array $words ): string => implode( ' ', $words ), $entries );

				return [
					'matchers' => array_map( static fn( string $text ): Matcher => new Matcher( $text, $limits ), $texts ),
					'texts'    => $texts,
				];
			},
			$synonyms->groups
		);
	}

	private static function current(): self {
		return new self( Synonyms::current(), Limits::current() );
	}

	/**
	 * The search text of every row of a service's price list: its title in both
	 * languages, its description, and the groups these belong to.
	 *
	 * @param array<int, mixed> $prices The rows of the copy shown.
	 * @return array<int, string> By the row's place.
	 */
	public static function of_rows( int $post_id, array $prices ): array {
		$search_text = self::current();
		$rows        = PriceRows::of( $post_id, (string) pll_get_post_language( $post_id ) );

		$texts = [];
		foreach ( $prices as $index => $price ) {
			$texts[ $index ] = $search_text->of( [ ...self::titles( $price, $rows[ $index ] ?? null ), (string) ( $price['description'] ?? '' ) ] );
		}

		return $texts;
	}

	/**
	 * The search text of a service's tile: its key words, its title and its
	 * rows' titles in both languages, and the groups these belong to.
	 *
	 * @param mixed $prices The rows of the copy shown; empty when it has none.
	 */
	public static function of_tile( object $service, mixed $prices ): string {
		$lang  = (string) pll_get_post_language( $service->ID );
		$rows  = PriceRows::of( (int) $service->ID, $lang );
		$texts = [
			...( preg_split( '/[,;\r\n]+/', (string) dovira_get_acf_field( 'key_words', $service->ID ) ) ?: [] ),
			...self::texts_of( PriceRows::titles( $service, $lang ) ),
		];

		foreach ( is_array( $prices ) ? $prices : [] as $index => $price ) {
			array_push( $texts, ...self::titles( $price, $rows[ $index ] ?? null ) );
		}

		return self::current()->of( $texts );
	}

	/**
	 * A row's titles; its own alone while its place has no row to pair with.
	 *
	 * @return list<string>
	 */
	private static function titles( mixed $price, ?PriceRow $row ): array {
		return null === $row ? [ (string) ( $price['title'] ?? '' ) ] : self::texts_of( $row->title );
	}

	/**
	 * @return list<string>
	 */
	private static function texts_of( Title $title ): array {
		return array_map( static fn( array $words ): string => implode( ' ', $words ), $title->forms );
	}

	/**
	 * @param list<string> $texts
	 */
	private function of( array $texts ): string {
		$texts = array_map( static fn( string $text ): string => implode( ' ', Normalizer::words( $text ) ), $texts );
		$texts = array_values( array_unique( array_filter( $texts ) ) );
		$own   = array_map( static fn( string $text ): Title => new Title( $text ), $texts );

		foreach ( $this->groups as $group ) {
			if ( self::belongs( $own, $group['matchers'] ) ) {
				array_push( $texts, ...$group['texts'] );
			}
		}

		return implode( self::SEPARATOR, array_unique( $texts ) );
	}

	/**
	 * @param list<Title>   $titles
	 * @param list<Matcher> $matchers
	 */
	private static function belongs( array $titles, array $matchers ): bool {
		foreach ( $matchers as $matcher ) {
			foreach ( $titles as $title ) {
				if ( $matcher->finds( $title ) ) {
					return true;
				}
			}
		}

		return false;
	}
}
