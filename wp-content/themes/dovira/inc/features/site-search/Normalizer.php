<?php

namespace dovira\SiteSearch;

/**
 * Turns a query or a title into the words the matching rule compares.
 */
final class Normalizer {

	/** Dropped, not turned into a space: «м'ята» and «мята» are one word. */
	private const APOSTROPHES = [ "'", '’', '‘', 'ʼ', '`', '´', '′' ];

	/** Letters that are typed one for the other. */
	private const SAME_LETTER = [
		'ґ' => 'г',
		'ё' => 'е',
	];

	/**
	 * The words in lowercase, without apostrophes and punctuation.
	 *
	 * @return list<string> Empty when the text holds no letter or digit, or is not valid UTF-8.
	 */
	public static function words( string $text ): array {
		if ( ! mb_check_encoding( $text, 'UTF-8' ) ) {
			return [];
		}

		$text = strtr( mb_strtolower( $text, 'UTF-8' ), self::SAME_LETTER );
		$text = str_replace( self::APOSTROPHES, '', $text );

		return preg_split( '/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) ?: [];
	}
}
