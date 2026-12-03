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
	 * The texts the browser's filters normalize too (tests/js/site-search/filter-logic.test.js).
	 *
	 * @return array<string, array{string, list<string>}>
	 */
	public static function texts(): array {
		$json = (string) file_get_contents( dirname( __DIR__, 2 ) . '/fixtures/site-search/normalization.json' );

		return json_decode( $json, true, flags: JSON_THROW_ON_ERROR ) + [ 'invalid UTF-8' => [ "a\xffb", [] ] ];
	}

	/**
	 * @param list<string> $expected
	 */
	#[DataProvider( 'texts' )]
	public function test_the_words_of_a_text( string $text, array $expected ): void {
		$this->assertSame( $expected, Normalizer::words( $text ) );
	}
}
