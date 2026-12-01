<?php
/**
 * Tests for dovira\SiteSearch\Normalizer.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use dovira\SiteSearch\Normalizer;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';

/**
 * What does not make two texts different.
 */
final class NormalizerTest extends TestCase {

	/**
	 * @return array<string, array{string, list<string>}>
	 */
	public static function texts(): array {
		return [
			'letter case, Cyrillic and Latin' => [ 'ЇЖАК Rabies', [ 'їжак', 'rabies' ] ],
			'a straight apostrophe'           => [ "об'єм", [ 'обєм' ] ],
			'a typographic apostrophe'        => [ 'об’єм', [ 'обєм' ] ],
			'a letter apostrophe'             => [ 'обʼєм', [ 'обєм' ] ],
			'a backtick'                      => [ 'об`єм', [ 'обєм' ] ],
			'ґ is г'                          => [ 'Ґудзик', [ 'гудзик' ] ],
			'ё is е'                          => [ 'Ёжик', [ 'ежик' ] ],
			'punctuation'                     => [ 'Стерилізація: 1 категорія – «собака», до 5кг (+УЗД)/кіт', [ 'стерилізація', '1', 'категорія', 'собака', 'до', '5кг', 'узд', 'кіт' ] ],
			'spaces of every kind'            => [ "  кіт \t\n\u{00A0} пес ", [ 'кіт', 'пес' ] ],
			'nothing but punctuation'         => [ ' – / ! ', [] ],
			'invalid UTF-8'                   => [ "a\xffb", [] ],
		];
	}

	/**
	 * @param list<string> $expected
	 */
	#[DataProvider( 'texts' )]
	public function test_the_words_of_a_text( string $text, array $expected ): void {
		$this->assertSame( $expected, Normalizer::words( $text ) );
	}
}
