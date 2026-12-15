<?php
/**
 * Tests for dovira\CLI\PostCopier (test-critical zone «wp dovira translate*»,
 * root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Cli;

use Brain\Monkey\Functions;
use dovira\CLI\PostCopier;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/cli/MetaExtractor.php';
require_once dirname( __DIR__, 3 ) . '/inc/cli/PostCopier.php';

/**
 * What the copy of a service names that differs from its source.
 */
final class PostCopierTest extends TestCase {

	public function test_a_translated_service_has_the_sources_rows_in_its_order_with_its_prices_and_no_old_value(): void {
		$written = [];
		Functions\when( 'wp_slash' )->returnArg();
		Functions\when( 'maybe_unserialize' )->returnArg();
		Functions\when( 'wp_insert_post' )->justReturn( 160 );
		Functions\when( 'is_wp_error' )->justReturn( false );
		Functions\when( 'get_object_taxonomies' )->justReturn( [] );
		Functions\when( 'pll_set_post_language' )->justReturn( null );
		Functions\when( 'pll_save_post_translations' )->justReturn( [] );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ): int => 500 === $id && 'ru' === $lang ? 600 : 0 );
		Functions\when( 'get_post_meta' )->justReturn(
			[
				'prices'                                 => [ '3' ],
				'prices_0_title'                         => [ 'Огляд' ],
				'prices_1_title'                         => [ 'Аналіз' ],
				'prices_2_title'                         => [ 'УЗД' ],
				'prices_0_price_page'                    => [ '500' ],
				'prices_1_price_page'                    => [ '501' ],
				'prices_2_price_page'                    => [ '' ],
				'_prices_0_price_page'                   => [ 'field_service_prices_price_page' ],
				'prices_0_price'                         => [ '500' ],
				'prices_1_price'                         => [ '320' ],
				'prices_2_price'                         => [ '' ],
				// Still stored from the time of the city tabs.
				'prices_0_cities'                        => [ [ 'city_4' ] ],
				'_prices_0_cities'                       => [ 'field_service_prices_cities' ],
				'prices_0_is_price_general'              => [ '1' ],
				'prices_1_city_prices'                   => [ '' ],
				'prices_1_city_prices_price_city_4'      => [ '320' ],
				'_prices_1_city_prices_price_city_4'     => [ 'field_service_prices_city_prices_price_city_4' ],
				'prices_2_linked_page'                   => [ [ 'url' => 'https://dovira.vet/x/' ] ],
			]
		);
		Functions\when( 'update_post_meta' )->alias(
			static function ( int $id, string $key, $value ) use ( &$written ): void {
				$written[ $key ] = $value;
			}
		);

		$source = new \WP_Post( (object) [ 'ID' => 60, 'post_type' => 'service', 'post_status' => 'publish', 'post_title' => 'Терапія', 'post_parent' => 0 ] );
		$translations = [ 'pm:prices_0_title' => 'Осмотр', 'pm:prices_1_title' => 'Анализ', 'pm:prices_2_title' => 'УЗИ', 'pm:prices_2_linked_page' => 'x' ];
		( new PostCopier() )->copy( $source, '', $translations, 'uk', 'ru', 0, 'terapiya' );

		$this->assertSame(
			[
				'prices'               => '3',
				'prices_0_title'       => 'Осмотр',
				'prices_1_title'       => 'Анализ',
				'prices_2_title'       => 'УЗИ',
				'prices_0_price_page'  => '600',
				'prices_1_price_page'  => '',
				'prices_2_price_page'  => '',
				'_prices_0_price_page' => 'field_service_prices_price_page',
				'prices_0_price'       => '500',
				'prices_1_price'       => '320',
				'prices_2_price'       => '',
			],
			$written,
			'the rows in their order, translated, with the source\'s prices and the Russian page; no old stored value'
		);
	}
}
