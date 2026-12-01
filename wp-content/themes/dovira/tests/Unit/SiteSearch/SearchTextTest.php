<?php
/**
 * Tests for dovira\SiteSearch\SearchText — what the two filters look in.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\SearchText;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Limits.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Synonyms.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Matcher.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SearchText.php';

/**
 * A service with the Ukrainian copy 60 and the Russian copy 160.
 */
final class SearchTextTest extends TestCase {

	private const TITLES = [
		60  => 'Прийом',
		160 => 'Приём',
	];

	private const ROWS = [
		60  => [
			[ 'title' => 'Вакцинація «Rabies»', 'description' => 'Прим’ята 1-а доза' ],
			[ 'title' => 'Огляд', 'description' => 'Перед щепленням' ],
			[ 'title' => 'УЗД серця', 'description' => '' ],
		],
		160 => [
			[ 'title' => 'Вакцинация «Rabies»', 'description' => '' ],
			[ 'title' => 'Осмотр', 'description' => '' ],
			[ 'title' => 'УЗИ сердца', 'description' => '' ],
		],
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'pll_get_post_language' )->alias( static fn( int $id ): string => 160 === $id ? 'ru' : 'uk' );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ): int => 'uk' === $lang ? 60 : 160 );
		Functions\when( 'get_post' )->alias( static fn( int $id ): object => self::post( $id ) );
		Functions\when( 'dovira_get_acf_field' )->alias(
			static fn( string $name, $id ): array|string => match ( $name ) {
				'search_synonyms' => [ [ 'words' => 'прививки, щеплення, вакцинація' ], [ 'words' => 'УЗД серця, ЕХОкГ' ], [ 'words' => 'осмотр, візит' ] ],
				'key_words'       => "Ветеринар,лікар\r\nтерапевт",
				default           => self::ROWS[ $id ],
			}
		);
	}

	private static function post( int $id ): object {
		return (object) [ 'ID' => $id, 'post_title' => self::TITLES[ $id ], 'post_status' => 'publish' ];
	}

	public function test_a_row_holds_the_other_title_and_the_words_of_its_groups(): void {
		$this->assertSame(
			[
				'вакцинація rabies|вакцинация rabies|примята 1 а доза|прививки|щеплення|вакцинація',
				'огляд|осмотр|перед щепленням|прививки|щеплення|вакцинація|візит',
				'узд серця|узи сердца|ехокг',
			],
			SearchText::of_rows( 60, self::ROWS[60] ),
			'By its title in either language or by its description, and no other group\'s.'
		);
		$this->assertStringContainsString( 'вакцинація rabies|вакцинация rabies', SearchText::of_rows( 160, self::ROWS[160] )[0] );
	}

	public function test_a_row_without_a_pair_holds_its_own_title(): void {
		$rows = [ ...self::ROWS[60], [ 'title' => 'Новий рядок', 'description' => '' ] ];

		$this->assertSame( 'новий рядок', SearchText::of_rows( 60, $rows )[3] );
	}

	public function test_a_tile_holds_its_key_words_and_the_titles_of_its_rows(): void {
		$this->assertSame(
			'ветеринар|лікар|терапевт|прийом|прием|вакцинація rabies|вакцинация rabies|огляд|осмотр|узд серця|узи сердца|прививки|щеплення|вакцинація|ехокг|візит',
			SearchText::of_tile( self::post( 60 ), self::ROWS[60] )
		);
		$this->assertSame( 'ветеринар|лікар|терапевт|прийом|прием', SearchText::of_tile( self::post( 160 ), false ), 'Without rows of its own.' );
	}
}
