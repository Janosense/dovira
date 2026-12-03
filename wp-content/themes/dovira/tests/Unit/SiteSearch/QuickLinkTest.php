<?php
/**
 * Tests for dovira\SiteSearch\QuickLink.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use dovira\SiteSearch\QuickLink;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/QuickLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultLink.php';

/**
 * Which page a searched word leads to.
 */
final class QuickLinkTest extends TestCase {

	/** Title and status by post id; 219 has the Russian copy 1634, 300 a draft one, 301 none. */
	private const POSTS = [
		219  => [ 'Контакти', 'publish' ],
		1634 => [ 'Контакты', 'publish' ],
		300  => [ 'Про <нас>', 'publish' ],
		1300 => [ 'О нас', 'draft' ],
		301  => [ 'Знижки', 'publish' ],
		302  => [ 'Чернетка', 'draft' ],
	];

	private const COPIES = [ 219 => 1634, 300 => 1300 ];

	protected function setUp(): void {
		parent::setUp();

		Functions\stubEscapeFunctions();
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'pll_get_post' )->alias(
			static fn( int $id, string $lang ): int => 'ru' === $lang ? self::COPIES[ $id ] ?? 0 : $id
		);
		Functions\when( 'get_post' )->alias(
			static fn( int $id ): ?object => isset( self::POSTS[ $id ] )
				? (object) [ 'ID' => $id, 'post_title' => self::POSTS[ $id ][0], 'post_status' => self::POSTS[ $id ][1] ]
				: null
		);
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => "https://dovira.vet/p$id/" );
	}

	/** @param array<string, int> $entries The page by its words. */
	private function entries( array $entries ): void {
		$rows = [];
		foreach ( $entries as $words => $page ) {
			$rows[] = [ 'words' => $words, 'quick_link_page' => $page ];
		}
		Functions\when( 'dovira_get_acf_field' )->justReturn( $rows );
	}

	public function test_a_query_equal_to_a_listed_word_leads_to_its_page(): void {
		$this->entries( [ 'про нас, О нас' => 300, 'контакти; Як  нас знайти' => 219 ] );

		foreach ( [ 'контакти', ' КОНТАКТИ! ', 'як нас знайти' ] as $query ) {
			$link = QuickLink::find( $query, 'uk' );
			$this->assertSame( [ 'https://dovira.vet/p219/', 'Контакти' ], [ $link?->url, $link?->title ], $query );
		}
	}

	public function test_any_other_query_leads_nowhere(): void {
		$this->entries( [ 'контакти, , ' => 219 ] );

		foreach ( [ 'контакти клініки', 'контакт', 'контати', '', ' – ' ] as $query ) {
			$this->assertNull( QuickLink::find( $query, 'uk' ), $query );
		}
	}

	public function test_a_russian_page_leads_to_the_russian_copy(): void {
		$this->entries( [ 'контакти, контакты' => 219 ] );

		$link = QuickLink::find( 'контакти', 'ru' );
		$this->assertSame( [ 'https://dovira.vet/p1634/', 'Контакты' ], [ $link?->url, $link?->title ] );
	}

	public function test_an_entry_whose_page_is_not_there_is_passed_over(): void {
		foreach ( [ [ 404, 'uk' ], [ 0, 'uk' ], [ 302, 'uk' ], [ 301, 'ru' ], [ 300, 'ru' ] ] as [ $page, $lang ] ) {
			$this->entries( [ 'слово' => $page ] );
			$this->assertNull( QuickLink::find( 'слово', $lang ), "$page, $lang" );

			$this->entries( [ 'слово' => $page, 'інше, слово' => 219 ] );
			$this->assertNotNull( QuickLink::find( 'слово', $lang ), "$page, $lang: the next entry with the word." );
		}
	}

	public function test_the_list_is_the_ukrainian_one_in_either_language(): void {
		$lang = 'ru';
		Filters\expectAdded( 'acf/settings/current_language' )->once()->whenHappen(
			static function ( callable $language ) use ( &$lang ): void {
				$lang = $language();
			}
		);
		Functions\when( 'dovira_get_acf_field' )->alias(
			static function () use ( &$lang ): mixed {
				return 'uk' === $lang ? [ [ 'words' => 'контакти', 'quick_link_page' => 219 ] ] : false;
			}
		);

		$this->assertNotNull( QuickLink::find( 'контакти', 'ru' ) );
	}

	public function test_an_install_without_entries_has_no_card(): void {
		Functions\when( 'dovira_get_acf_field' )->justReturn( false );

		$this->assertNull( QuickLink::find( 'контакти', 'uk' ) );
	}

	public function test_only_published_ukrainian_pages_are_offered(): void {
		$this->assertSame(
			[ 's' => 'кон', 'post_status' => 'publish', 'lang' => 'uk' ],
			QuickLink::choice_args( [ 's' => 'кон', 'post_status' => 'any' ] )
		);
	}

	public function test_the_card_holds_the_title_and_the_way_to_the_page(): void {
		$this->entries( [ 'про нас' => 300 ] );

		$this->assertSame(
			'<div class="quick-link" data-result-kind="quick_link" data-result-post="300"><div><p class="quick-link__label">Quick link</p><h3 class="heading heading--h5">Про &lt;нас&gt;</h3></div>'
			. '<a href="https://dovira.vet/p300/" class="button button--black quick-link__button">Go to page</a></div>',
			QuickLink::find( 'про нас', 'uk' )?->html()
		);
	}
}
