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

	public function test_a_copied_price_row_names_the_translation_of_its_page_or_none(): void {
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
				'prices_0_price_page'  => [ '500' ],
				'prices_1_price_page'  => [ '501' ],
				'prices_2_price_page'  => [ '' ],
				'_prices_0_price_page' => [ 'field_service_prices_price_page' ],
				'prices_0_price'       => [ '500' ],
			]
		);
		Functions\when( 'update_post_meta' )->alias(
			static function ( int $id, string $key, $value ) use ( &$written ): void {
				$written[ $key ] = $value;
			}
		);

		$source = new \WP_Post( (object) [ 'ID' => 60, 'post_type' => 'service', 'post_status' => 'publish', 'post_title' => 'Терапія', 'post_parent' => 0 ] );
		( new PostCopier() )->copy( $source, '', [], 'uk', 'ru', 0, 'terapiya' );

		$this->assertSame(
			[
				'prices_0_price_page'  => '600',
				'prices_1_price_page'  => '',
				'prices_2_price_page'  => '',
				'_prices_0_price_page' => 'field_service_prices_price_page',
				'prices_0_price'       => '500',
			],
			$written
		);
	}
}
