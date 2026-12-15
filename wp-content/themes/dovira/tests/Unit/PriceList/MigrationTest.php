<?php
/**
 * Tests for dovira\PriceList\Migration.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use Brain\Monkey\Functions;
use dovira\PriceList\Migration;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/StoredRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/ServicePlan.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/Migration.php';

/**
 * The list of what the migration changes reads the services of this install
 * (Kharkiv, term 4) and writes nothing.
 */
final class MigrationTest extends TestCase {

	/** @var list<string> What was called that writes. */
	private array $writes = [];

	protected function setUp(): void {
		parent::setUp();
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		foreach ( [ 'update_field', 'update_sub_field', 'delete_field', 'update_post_meta', 'add_post_meta', 'delete_post_meta', 'wp_update_post', 'wp_insert_post' ] as $write ) {
			Functions\when( $write )->alias(
				function () use ( $write ) {
					$this->writes[] = $write;
					return true;
				}
			);
		}
	}

	/**
	 * @return array<string, mixed>
	 */
	private static function row( string $title, array $cities ): array {
		return [ 'title' => $title, 'description' => '', 'is_price_general' => true, 'price' => '100', 'cities' => $cities, 'linked_page' => '', 'price_page' => 0 ];
	}

	public function test_the_list_plans_every_service_with_rows_and_writes_nothing(): void {
		Functions\when( 'get_term_by' )->justReturn( (object) [ 'term_id' => 4, 'slug' => 'kharkiv' ] );
		Functions\when( 'get_post_stati' )->justReturn( array_fill_keys( [ 'publish', 'draft', 'trash', 'auto-draft', 'inherit' ], 'x' ) );
		Functions\expect( 'get_posts' )->once()->andReturnUsing(
			function ( array $query ): array {
				$this->assertSame( [ 'publish', 'draft', 'trash' ], $query['post_status'], 'the trash too, never an auto-draft or a revision' );
				return [
					(object) [ 'ID' => 10, 'post_title' => 'Огляд', 'post_status' => 'publish' ],
					(object) [ 'ID' => 11, 'post_title' => 'Осмотр', 'post_status' => 'publish' ],
					(object) [ 'ID' => 12, 'post_title' => 'Только по-русски', 'post_status' => 'trash' ],
					(object) [ 'ID' => 13, 'post_title' => 'Підпослуга', 'post_status' => 'publish' ],
				];
			}
		);
		$languages = [ 10 => 'uk', 11 => 'ru', 12 => 'ru', 13 => 'uk' ];
		Functions\when( 'pll_get_post_language' )->alias( static fn( int $id ): string => $languages[ $id ] );
		$translations = [ '10:ru' => 11, '11:uk' => 10, '12:uk' => 0, '13:ru' => 0 ];
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ): int => $translations[ "$id:$lang" ] );
		Functions\when( 'get_post' )->alias( static fn( int $id ): object => (object) [ 'ID' => $id, 'post_title' => 'Осмотр', 'post_status' => 'publish' ] );
		$rows = [
			10 => [ self::row( 'Огляд', [ 'city_4' ] ), self::row( 'Огляд у Києві', [ 'city_7' ] ) ],
			11 => [ self::row( 'Осмотр', [] ), self::row( 'Осмотр в Киеве', [ 'city_4' ] ) ],
			12 => [ self::row( 'Осмотр', [ 'city_4' ] ) ],
			13 => null,
		];
		Functions\when( 'get_field' )->alias( static fn( string $name, int $id ) => $rows[ $id ] );

		$entries = Migration::plan();

		$this->assertIsArray( $entries );
		$this->assertSame( [ 10, 12 ], array_map( static fn( array $e ): int => $e['service']->ID, $entries ), 'the Russian copy goes with its source; a service without rows is left out' );
		$this->assertSame( 11, $entries[0]['copy']->ID ?? null );
		$this->assertSame( [ 'Осмотр' ], array_column( $entries[0]['plan']->ru['kept'] ?? [], 'title' ), 'the Russian copy follows the Ukrainian ticks' );
		$this->assertNull( $entries[1]['plan']->uk, 'a Russian service without a Ukrainian copy is planned by its own rows' );
		$this->assertSame( [], $this->writes );
	}

	public function test_an_install_without_a_term_of_its_own_city_is_refused(): void {
		Functions\when( 'get_term_by' )->justReturn( false );
		Functions\expect( 'get_posts' )->never();

		$result = Migration::plan();

		$this->assertInstanceOf( \WP_Error::class, $result );
		$this->assertSame( 'dovira_price_list_no_city', $result->get_error_code() );
		$this->assertStringContainsString( '"kharkiv"', $result->get_error_message() );
		$this->assertSame( [], $this->writes );
	}
}
