<?php

namespace dovira\SiteSearch;

/**
 * A title the matching rule looks in: its Ukrainian and its Russian form, as words.
 */
final class Title {

	/** @var list<list<string>> The words of each form that has any. */
	public readonly array $forms;

	/**
	 * @param string $uk The Ukrainian title.
	 * @param string $ru The Russian title; '' when there is none.
	 */
	public function __construct( string $uk, string $ru = '' ) {
		$this->forms = array_values( array_filter( [ Normalizer::words( $uk ), Normalizer::words( $ru ) ] ) );
	}
}
