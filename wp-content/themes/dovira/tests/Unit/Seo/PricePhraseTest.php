<?php
/**
 * Tests for dovira\Seo\PricePhrase.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\PricePhrase;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PricePhrase.php';

/**
 * A price page's title says its price with the words the page prints, or
 * nothing; any other page gets nothing.
 */
final class PricePhraseTest extends TestCase {

	private const WORDS = [
		'uk' => [ 'UAH' => 'грн', 'from' => 'від' ],
		'ru' => [ 'UAH' => 'грн', 'from' => 'от' ],
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'pll_translate_string' )->alias( static fn( string $s, string $lang ): string => self::WORDS[ $lang ][ $s ] ?? $s );
	}

	public function test_a_page_named_by_one_priced_row_gives_the_amount_with_the_currency(): void {
		$this->assertSame( '4000 грн', PricePhrase::phrase( 4000, false, 'uk' ) );
	}

	public function test_a_page_named_by_several_rows_gives_the_lowest_amount_with_from(): void {
		// The lowest of the rows is the one `PricePage::priced()` gives.
		$this->assertSame( 'від 1500 грн', PricePhrase::phrase( 1500, true, 'uk' ) );
	}

	public function test_a_page_without_a_priced_row_gives_nothing(): void {
		$this->assertSame( '', PricePhrase::phrase( null, true, 'uk' ) );
	}

	public function test_the_russian_page_gives_the_russian_words(): void {
		$this->assertSame( 'от 1500 грн', PricePhrase::phrase( 1500, true, 'ru' ) );
	}

	public function test_a_page_of_another_template_gives_nothing(): void {
		Functions\when( 'get_page_template_slug' )->alias( static fn( int $id ): string => 60 === $id ? '' : 'templates/sub-service.php' );

		$this->assertSame( '', PricePhrase::replacement( '%%dovira_price%%', (object) [ 'ID' => 60, 'post_type' => 'service' ] ) );
		$this->assertSame( '', PricePhrase::replacement( '%%dovira_price%%', (object) [ 'ID' => 485, 'post_type' => 'service' ] ) );
		$this->assertSame( '', PricePhrase::replacement( '%%dovira_price%%', (object) [ 'ID' => 1827, 'post_type' => 'post' ] ) );
		$this->assertSame( '', PricePhrase::replacement( '%%dovira_price%%', null ) );
	}
}
