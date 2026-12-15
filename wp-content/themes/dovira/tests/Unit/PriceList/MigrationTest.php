<?php
/**
 * Tests for dovira\PriceList\Migration.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use Brain\Monkey\Actions;
use Brain\Monkey\Functions;
use dovira\PriceList\Migration;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/StoredRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/ServicePlan.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/MigratedRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/LegacyFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/Migration.php';

/**
 * The list of what the migration changes reads the services of this install
 * (Kharkiv, term 4) and writes nothing; the write takes a dump first, stores
 * each changed copy's whole repeater and announces the change once.
 */
final class MigrationTest extends TestCase {

	/** @var list<array{0: string, 1: list<mixed>}> What was called that writes, with its arguments. */
	private array $writes = [];

	/** @var int How many dumps were asked for. */
	private int $dumps = 0;

	protected function setUp(): void {
		parent::setUp();
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'get_terms' )->justReturn( [ 4, 7 ] );
		foreach ( [ 'update_field', 'update_sub_field', 'delete_field', 'update_post_meta', 'add_post_meta', 'delete_post_meta', 'wp_update_post', 'wp_insert_post' ] as $write ) {
			Functions\when( $write )->alias(
				function ( ...$args ) use ( $write ) {
					$this->writes[] = [ $write, $args ];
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
		$old_fields = [];
		Functions\when( 'get_field' )->alias(
			function ( string $name, int $id ) use ( $rows, &$old_fields ) {
				$old_fields[] = has_filter( 'acf/load_field/key=field_service_prices' );
				return $rows[ $id ];
			}
		);

		$entries = Migration::plan();

		$this->assertNotContains( false, $old_fields, 'every row is read with the old sub-fields given back' );
		$this->assertFalse( has_filter( 'acf/load_field/key=field_service_prices' ), 'and they are gone after the list' );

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

	/**
	 * One Ukrainian service (10) with its Russian copy (11), both stored as given.
	 *
	 * @param list<array<string, mixed>> $uk
	 * @param list<array<string, mixed>> $ru
	 * @return list<array<string, mixed>>
	 */
	private function install( array $uk, array $ru ): array {
		Functions\when( 'get_term_by' )->justReturn( (object) [ 'term_id' => 4, 'slug' => 'kharkiv' ] );
		Functions\when( 'get_post_stati' )->justReturn( array_fill_keys( [ 'publish' ], 'x' ) );
		Functions\when( 'get_posts' )->justReturn(
			[
				(object) [ 'ID' => 10, 'post_title' => 'Огляд', 'post_status' => 'publish' ],
				(object) [ 'ID' => 11, 'post_title' => 'Осмотр', 'post_status' => 'publish' ],
			]
		);
		Functions\when( 'pll_get_post_language' )->alias( static fn( int $id ): string => 10 === $id ? 'uk' : 'ru' );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id ): int => 10 === $id ? 11 : 10 );
		Functions\when( 'get_post' )->alias( static fn( int $id ): object => (object) [ 'ID' => $id, 'post_title' => 'Осмотр', 'post_status' => 'publish' ] );

		$names  = [ 'title', 'price', 'cities', 'is_price_general' ];
		$stored = [ 10 => $uk, 11 => $ru ];
		Functions\when( 'get_field_object' )->justReturn(
			[
				'key'        => 'field_prices',
				'sub_fields' => array_map( static fn( string $name ): array => [ 'name' => $name, 'key' => 'field_' . $name ], $names ),
			]
		);
		Functions\when( 'get_field' )->alias(
			static function ( string $name, int $id ) use ( $stored ) {
				if ( 'prices' === $name ) {
					return $stored[ $id ];
				}
				// Raw, keyed by field key.
				return array_map(
					static fn( array $row ): array => array_combine( array_map( static fn( string $n ): string => 'field_' . $n, array_keys( $row ) ), $row ),
					$stored[ $id ]
				);
			}
		);

		$entries = Migration::plan();
		$this->assertIsArray( $entries );

		return $entries;
	}

	/**
	 * A dump that answers with a file name, or throws.
	 */
	private function dump( ?\Throwable $failure = null ): object {
		$test = $this;

		return new class( $test, $failure ) {
			public function __construct( private MigrationTest $test, private ?\Throwable $failure ) {
			}

			public function ensure( string $session ): string {
				$this->test->dumped();
				if ( null !== $this->failure ) {
					throw $this->failure;
				}
				return 'dovira-dovira.vet-2026-12-15-120000.sql.gz';
			}
		};
	}

	/** Counts a dump asked for. */
	public function dumped(): void {
		++$this->dumps;
	}

	/**
	 * @return array{0: list<array<string, mixed>>, 1: list<array<string, mixed>>}
	 */
	private static function per_city_service(): array {
		$row = static fn( string $title, array $cities ): array => [ 'title' => $title, 'price' => '450', 'cities' => $cities, 'is_price_general' => true ];

		return [
			[ $row( 'Огляд', [ 'city_4', 'city_7' ] ), $row( 'Огляд у Києві', [ 'city_7' ] ) ],
			[ $row( 'Осмотр', [ 'city_4' ] ), $row( 'Осмотр в Киеве', [ 'city_7' ] ) ],
		];
	}

	public function test_no_dump_no_write(): void {
		[ $uk, $ru ] = self::per_city_service();
		$entries     = $this->install( $uk, $ru );
		Actions\expectDone( Migration::CHANGED )->never();

		$result = Migration::write( $entries, $this->dump( new \RuntimeException( 'Папка дампів недоступна для запису.' ) ) );

		$this->assertInstanceOf( \WP_Error::class, $result );
		$this->assertSame( 'dovira_price_list_no_dump', $result->get_error_code() );
		$this->assertStringContainsString( 'Папка дампів недоступна для запису.', $result->get_error_message() );
		$this->assertSame( 1, $this->dumps );
		$this->assertSame( [], $this->writes, 'nothing is written without a dump' );
	}

	public function test_a_write_stores_each_changed_copy_and_announces_the_change_once(): void {
		[ $uk, $ru ] = self::per_city_service();
		$entries     = $this->install( $uk, $ru );
		Actions\expectDone( Migration::CHANGED )->once();

		$result = Migration::write( $entries, $this->dump() );

		$this->assertSame(
			[
				'dump'     => 'dovira-dovira.vet-2026-12-15-120000.sql.gz',
				'copies'   => 2,
				'services' => 1,
			],
			$result
		);
		$this->assertSame( 1, $this->dumps );
		$this->assertSame( [ 'update_field', 'update_field' ], array_column( $this->writes, 0 ) );
		[ $uk_write, $ru_write ] = array_column( $this->writes, 1 );
		$this->assertSame( [ 'field_prices', 10 ], [ $uk_write[0], $uk_write[2] ], 'the whole repeater, by its field key' );
		$this->assertSame( [ [ 'field_title' => 'Огляд', 'field_price' => 450, 'field_cities' => [ 'city_4' ], 'field_is_price_general' => 1 ] ], $uk_write[1] );
		$this->assertSame( 11, $ru_write[2] );
		$this->assertSame( [ 'Осмотр' ], array_column( $ru_write[1], 'field_title' ), 'the Russian row of the deleted Ukrainian row is gone with it' );
		$this->assertSame( 1, did_action( Migration::CHANGED ), 'the page copies and the kept list of price rows are dropped once' );
	}

	public function test_a_run_with_nothing_left_to_change_takes_no_dump_and_writes_nothing(): void {
		$settled = static fn( string $title ): array => [ 'title' => $title, 'price' => '450', 'cities' => [ 'city_4' ], 'is_price_general' => true ];
		$entries = $this->install( [ $settled( 'Огляд' ) ], [ $settled( 'Осмотр' ) ] );
		Actions\expectDone( Migration::CHANGED )->never();

		$result = Migration::write( $entries, $this->dump() );

		$this->assertSame( 0, $result['copies'] ?? null );
		$this->assertSame( 0, $this->dumps );
		$this->assertSame( [], $this->writes );
	}
}
