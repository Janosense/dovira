<?php
/**
 * Tests for dovira\SiteSearch\Matcher.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use dovira\SiteSearch\Limits;
use dovira\SiteSearch\Matcher;
use dovira\SiteSearch\Title;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Limits.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Matcher.php';

/**
 * Whether a query finds a title.
 */
final class MatcherTest extends TestCase {

	private const UK = 'Стерилізація суки: 1 категорія – собаки вагою до 5 кг';
	private const RU = 'Стерилизация суки: 1 категория – собаки весом до 5 кг';

	private static function finds( string $query, string $uk = self::UK, string $ru = '', ?Limits $limits = null ): bool {
		return ( new Matcher( $query, $limits ?? new Limits() ) )->finds( new Title( $uk, $ru ) );
	}

	public function test_letter_case_does_not_decide_a_match(): void {
		$this->assertTrue( self::finds( 'стерилізація' ) );
		$this->assertTrue( self::finds( 'СТЕРИЛІЗАЦІЯ' ) );
	}

	public function test_interchangeable_letters_do_not_decide_a_match(): void {
		// Four letters: too short for the tolerance to stand in for the rule.
		$this->assertTrue( self::finds( 'гава', 'Ґава' ) );
		$this->assertTrue( self::finds( 'ґава', 'Гава' ) );
		$this->assertTrue( self::finds( 'ежик', '', 'Ёжик' ) );
		$this->assertTrue( self::finds( 'ёжик', '', 'Ежик' ) );
	}

	public function test_a_query_word_that_begins_a_title_word_matches(): void {
		$this->assertTrue( self::finds( 'стери' ) );
		$this->assertFalse( self::finds( 'лізація' ), 'The end of a word is not its beginning.' );
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function one_mistyped_letter(): array {
		return [
			'wrong'                      => [ 'стерелізація' ],
			'missing'                    => [ 'стерилзація' ],
			'extra'                      => [ 'стериллізація' ],
			'swapped with its neighbour' => [ 'стерлиізація' ],
			'the first letter'           => [ 'терилізація' ],
			'the last letter'            => [ 'стерилізації' ],
		];
	}

	#[DataProvider( 'one_mistyped_letter' )]
	public function test_one_mistyped_letter_in_a_long_word_matches( string $query ): void {
		$this->assertTrue( self::finds( $query ) );
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function two_mistyped_letters(): array {
		return [
			'two wrong'                    => [ 'стерелезація' ],
			'one wrong and one missing'    => [ 'стерелізаця' ],
			'two missing'                  => [ 'стерлзація' ],
			'two letters that changed places over another' => [ 'стелиріззація' ],
		];
	}

	#[DataProvider( 'two_mistyped_letters' )]
	public function test_two_mistyped_letters_do_not_match( string $query ): void {
		$this->assertFalse( self::finds( $query ) );
	}

	public function test_a_short_word_tolerates_no_misspelling(): void {
		$this->assertFalse( self::finds( 'сукі' ) );
		$this->assertTrue( self::finds( 'сабаки' ), 'Six letters are long enough.' );
		$this->assertTrue( self::finds( 'вагаю' ), 'Five letters are long enough.' );
	}

	public function test_every_query_word_must_match(): void {
		$this->assertTrue( self::finds( 'собаки стерилізація' ) );
		$this->assertFalse( self::finds( 'стерилізація кішки' ) );
	}

	public function test_words_of_one_or_two_letters_are_passed_over(): void {
		$this->assertTrue( self::finds( 'стерилізація у суки' ) );
		$this->assertFalse( self::finds( 'до 5 кг' ), 'A query of only such words finds nothing.' );
		$this->assertFalse( self::finds( '' ) );
	}

	public function test_a_title_is_found_by_either_of_its_forms(): void {
		$this->assertTrue( self::finds( 'Стерилизация', self::UK, self::RU ) );
		$this->assertTrue( self::finds( 'Стерилізація', self::UK, self::RU ) );
		$this->assertFalse( self::finds( 'Стерилизация весом', self::UK ), 'Without a Russian form only the Ukrainian one is looked in.' );
		$this->assertFalse( self::finds( 'стерилизация вагою', 'Вагою', 'Стерилизация' ), 'The words of one query are looked for in one form.' );
	}

	public function test_the_given_limits_decide(): void {
		$this->assertTrue( self::finds( 'сукі', limits: new Limits( typo_length: 4 ) ) );
		$this->assertFalse( self::finds( 'сабаки', limits: new Limits( typo_length: 7 ) ) );
		$this->assertFalse( self::finds( 'суки', limits: new Limits( ignored_length: 4 ) ) );
		$this->assertTrue( self::finds( 'кг', limits: new Limits( ignored_length: 1 ) ) );
	}
}
