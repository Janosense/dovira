<?php
/**
 * Tests for dovira\PriceList\CleanUp.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use Brain\Monkey\Functions;
use dovira\PriceList\CleanUp;
use dovira\PriceList\ServicePlan;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/StoredRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/ServicePlan.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/CleanUp.php';

/**
 * Once every row of this install (Kharkiv, term 4) is migrated, the stored
 * values of the fields a row no longer has are deleted after a dump.
 */
final class CleanUpTest extends TestCase {

	/** @var array<int, array<string, mixed>> The stored meta of service 10 and its Russian copy 11. */
	private array $meta = [];

	private int $dumps = 0;

	protected function setUp(): void {
		parent::setUp();
		$row        = static fn( string $i, string $title ): array => [
			"prices_{$i}_title"                              => $title,
			"_prices_{$i}_title"                             => 'field_service_prices_title',
			"prices_{$i}_description"                        => '',
			"prices_{$i}_price"                              => '450',
			"_prices_{$i}_price"                             => 'field_service_prices_price',
			"prices_{$i}_price_page"                         => '1823',
			"prices_{$i}_cities"                             => [ 'city_4' ],
			"_prices_{$i}_cities"                            => 'field_service_prices_cities',
			"prices_{$i}_is_price_general"                   => '1',
			"_prices_{$i}_is_price_general"                  => 'field_service_prices_is_price_general',
			"prices_{$i}_linked_page"                        => '',
			"prices_{$i}_city_prices"                        => '',
			"prices_{$i}_city_prices_price_city_4"           => '450',
			"_prices_{$i}_city_prices_price_city_4"          => 'field_service_prices_city_prices_price_city_4',
		];
		$this->meta = [
			10 => [ 'prices' => '1', '_prices' => 'field_service_prices', 'key_words' => 'огляд' ] + $row( '0', 'Огляд' ),
			11 => [ 'prices' => '1', '_prices' => 'field_service_prices' ] + $row( '0', 'Осмотр' ),
		];

		Functions\when( 'get_post_stati' )->justReturn( array_fill_keys( [ 'publish', 'trash', 'auto-draft' ], 'x' ) );
		Functions\when( 'get_posts' )->justReturn( [ 10, 11 ] );
		Functions\when( 'get_post_meta' )->alias( fn( int $id ): array => array_map( static fn( $value ): array => [ $value ], $this->meta[ $id ] ?? [] ) );
		Functions\when( 'delete_post_meta' )->alias(
			function ( int $id, string $key ): bool {
				if ( ! array_key_exists( $key, $this->meta[ $id ] ?? [] ) ) {
					return false;
				}
				unset( $this->meta[ $id ][ $key ] );
				return true;
			}
		);
	}

	/**
	 * The migration's plan of service 10 and its copy 11.
	 *
	 * @return list<array<string, mixed>>
	 */
	private static function entries( bool $migrated ): array {
		$row = [ 'title' => 'Огляд', 'price' => '450', 'is_price_general' => 1, 'cities' => $migrated ? [ 'city_4' ] : [ 'city_4', 'city_7' ] ];

		return [
			[
				'service' => (object) [ 'ID' => 10 ],
				'copy'    => (object) [ 'ID' => 11 ],
				'plan'    => ServicePlan::of( [ $row ], [ $row ], 4 ),
			],
		];
	}

	private function dump( ?\Throwable $failure = null ): object {
		return new class( $this, $failure ) {
			public function __construct( private CleanUpTest $test, private ?\Throwable $failure ) {
			}

			public function ensure( string $session ): string {
				$this->test->dumped();
				if ( null !== $this->failure ) {
					throw $this->failure;
				}
				return 'dovira-dovira.vet-2026-12-15-130000.sql.gz';
			}
		};
	}

	/** Counts a dump asked for. */
	public function dumped(): void {
		++$this->dumps;
	}

	public function test_the_clean_up_is_refused_while_a_row_is_unmigrated(): void {
		$before = $this->meta;

		$result = CleanUp::run( self::entries( false ), $this->dump() );

		$this->assertInstanceOf( \WP_Error::class, $result );
		$this->assertSame( 'dovira_price_list_unmigrated', $result->get_error_code() );
		$this->assertSame( [ 0, $before ], [ $this->dumps, $this->meta ], 'no dump, nothing deleted' );
	}

	public function test_no_dump_no_clean_up(): void {
		$before = $this->meta;

		$result = CleanUp::run( self::entries( true ), $this->dump( new \RuntimeException( 'Папка дампів недоступна для запису.' ) ) );

		$this->assertSame( 'dovira_price_list_no_dump', $result->get_error_code() );
		$this->assertStringContainsString( 'Папка дампів недоступна для запису.', $result->get_error_message() );
		$this->assertSame( $before, $this->meta );
	}

	public function test_after_the_clean_up_a_row_has_its_title_description_price_and_price_page_and_nothing_else(): void {
		$result = CleanUp::run( self::entries( true ), $this->dump() );

		$this->assertSame( [ 'dump' => 'dovira-dovira.vet-2026-12-15-130000.sql.gz', 'deleted' => 16, 'services' => 2 ], $result );
		$this->assertSame(
			[ 'prices', '_prices', 'key_words', 'prices_0_title', '_prices_0_title', 'prices_0_description', 'prices_0_price', '_prices_0_price', 'prices_0_price_page' ],
			array_keys( $this->meta[10] )
		);
		$this->assertSame( '1823', $this->meta[11]['prices_0_price_page'] );
		$this->assertArrayNotHasKey( 'prices_0_cities', $this->meta[11] );
	}

	public function test_a_second_clean_up_changes_nothing(): void {
		CleanUp::run( self::entries( true ), $this->dump() );
		$after = $this->meta;

		$again = CleanUp::run( self::entries( true ), $this->dump() );

		$this->assertSame( [ 'dump' => '', 'deleted' => 0, 'services' => 0 ], $again );
		$this->assertSame( 1, $this->dumps, 'no second dump' );
		$this->assertSame( $after, $this->meta );
	}
}
