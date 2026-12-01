<?php
/**
 * Tests for dovira\SiteSearch\Synonyms and where Settings keeps it.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use dovira\SiteSearch\Settings;
use dovira\SiteSearch\Synonyms;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Synonyms.php';

/**
 * Which words the dictionary of the settings holds.
 */
final class SynonymsTest extends TestCase {

	public function test_a_group_is_normalized_like_a_query(): void {
		$this->assertSame(
			[ [ [ 'прививки' ], [ 'щеплення' ], [ 'узд', 'серця' ], [ 'мята' ] ] ],
			Synonyms::of( [ ' Прививки, ЩЕПЛЕННЯ; УЗД  серця = м’ята ' ] )->groups
		);
	}

	public function test_what_means_nothing_else_is_no_group(): void {
		$this->assertSame( [], Synonyms::of( [ '', ' , –, ', 'щеплення', 'щеплення, !' ] )->groups );
	}

	public function test_the_list_is_the_ukrainian_one_in_either_language(): void {
		$lang = 'ru';
		Filters\expectAdded( 'acf/settings/current_language' )->once()->whenHappen(
			static function ( callable $language ) use ( &$lang ): void {
				$lang = $language();
			}
		);
		Functions\when( 'dovira_get_acf_field' )->alias(
			static function () use ( &$lang ): array {
				return 'uk' === $lang ? [ [ 'words' => 'прививки, щеплення' ], [ 'words' => '' ] ] : [ [ 'words' => 'інше, слово' ] ];
			}
		);

		$this->assertSame( [ [ [ 'прививки' ], [ 'щеплення' ] ] ], Synonyms::current()->groups );
	}

	public function test_an_install_without_a_dictionary_has_no_group(): void {
		Functions\when( 'dovira_get_acf_field' )->justReturn( false );

		$this->assertSame( [], Synonyms::current()->groups );
	}

	public function test_the_russian_settings_do_not_offer_the_list(): void {
		$field = [ 'name' => 'search_synonyms' ];

		Functions\when( 'acf_get_setting' )->justReturn( 'ru' );
		$this->assertFalse( Settings::only_in_source( $field ) );

		foreach ( [ 'uk', '' ] as $lang ) {
			Functions\when( 'acf_get_setting' )->justReturn( $lang );
			$this->assertSame( $field, Settings::only_in_source( $field ), 'Ukrainian, or all languages at once.' );
		}
	}
}
