<?php
/**
 * Tests for dovira\SiteSearch\PopularServices.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use dovira\SiteSearch\PopularServices;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PopularServices.php';

/**
 * Which services an empty results page offers.
 */
final class PopularServicesTest extends TestCase {

	/** Status by post id; a copy is the id plus 1000. */
	private const STATUS = [
		10   => 'publish',
		1010 => 'publish',
		20   => 'publish',
		1020 => 'publish',
		30   => 'draft',
		1030 => 'publish',
		40   => 'publish',
		1040 => 'draft',
		50   => 'publish',
		60   => 'publish',
		1060 => 'publish',
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'pll_get_post' )->alias(
			static fn( int $id, string $lang ): int|false => 'uk' === $lang ? $id : ( isset( self::STATUS[ $id + 1000 ] ) ? $id + 1000 : false )
		);
		Functions\when( 'get_post' )->alias(
			static fn( int $id ): ?object => isset( self::STATUS[ $id ] ) ? (object) [ 'ID' => $id, 'post_status' => self::STATUS[ $id ] ] : null
		);
		Functions\when( 'get_page_template_slug' )->alias(
			static fn( int $id ): string => in_array( $id, [ 60, 1060 ], true ) ? 'templates/price-page.php' : ''
		);
	}

	/** @return list<int> */
	private static function ids( string $lang ): array {
		return array_column( PopularServices::in( $lang ), 'ID' );
	}

	public function test_the_chosen_services_come_in_their_order_and_in_the_language_of_the_page(): void {
		Functions\when( 'dovira_get_acf_field' )->justReturn( [ 20, 10 ] );

		$this->assertSame( [ 20, 10 ], self::ids( 'uk' ) );
		$this->assertSame( [ 1020, 1010 ], self::ids( 'ru' ) );
	}

	public function test_a_service_that_is_not_published_in_the_language_is_left_out(): void {
		Functions\when( 'dovira_get_acf_field' )->justReturn( [ 99, 30, 40, 50, 10 ] );

		$this->assertSame( [ 40, 50, 10 ], self::ids( 'uk' ), 'Gone, and a draft.' );
		$this->assertSame( [ 1030, 1010 ], self::ids( 'ru' ), 'Gone, a draft copy, and no copy.' );
	}

	public function test_a_price_page_is_left_out(): void {
		Functions\when( 'dovira_get_acf_field' )->justReturn( [ 60, 10 ] );

		$this->assertSame( [ 10 ], self::ids( 'uk' ) );
		$this->assertSame( [ 1010 ], self::ids( 'ru' ) );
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
				return 'uk' === $lang ? [ 10 ] : false;
			}
		);

		$this->assertSame( [ 1010 ], self::ids( 'ru' ) );
	}

	public function test_an_install_without_a_choice_has_none(): void {
		foreach ( [ false, null, '' ] as $value ) {
			Functions\when( 'dovira_get_acf_field' )->justReturn( $value );

			$this->assertSame( [], PopularServices::in( 'uk' ) );
		}
	}

	public function test_only_published_ukrainian_tiles_are_offered(): void {
		$args = PopularServices::choice_args( [ 's' => 'діагн', 'post_status' => 'any' ] );

		$this->assertSame( [ 'діагн', 'publish', 'uk', 0 ], [ $args['s'], $args['post_status'], $args['lang'], $args['post_parent'] ] );
		$this->assertSame(
			[
				'relation' => 'OR',
				[ 'key' => '_wp_page_template', 'compare' => 'NOT EXISTS' ],
				[ 'key' => '_wp_page_template', 'value' => 'templates/price-page.php', 'compare' => '!=' ],
			],
			$args['meta_query'],
			'A price page is not a tile.'
		);
	}
}
