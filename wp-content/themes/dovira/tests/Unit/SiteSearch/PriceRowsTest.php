<?php
/**
 * Tests for dovira\SiteSearch\PriceRows.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\PriceRow;
use dovira\SiteSearch\PriceRowAddress;
use dovira\SiteSearch\PriceRows;
use dovira\SiteSearch\Title;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/RowPrice.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRowAddress.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';

/**
 * Which rows there are to find, and how the copies' rows pair up.
 */
final class PriceRowsTest extends TestCase {

	private const UK_ID = 60;
	private const RU_ID = 160;

	/** @var array<string, string> The kept lists, serialized as the database keeps a transient. */
	private array $transients = [];
	private string $generation = '';

	protected function setUp(): void {
		parent::setUp();

		// No list is kept: every read of the price rows reads the services.
		Functions\when( 'get_option' )->justReturn( '' );
		Functions\when( 'get_transient' )->justReturn( false );
		Functions\when( 'set_transient' )->justReturn( true );
	}

	/**
	 * Keeps the lists in a store of the test's own instead.
	 */
	private function keep_lists(): void {
		Functions\when( 'get_option' )->alias( fn( string $name, $fallback = false ) => PriceRows::GENERATION_OPTION === $name ? $this->generation : $fallback );
		Functions\when( 'update_option' )->alias(
			function ( string $name, $value ): bool {
				$this->generation = (string) $value;
				return true;
			}
		);
		Functions\when( 'get_transient' )->alias( fn( string $key ) => isset( $this->transients[ $key ] ) ? unserialize( $this->transients[ $key ] ) : false );
		Functions\when( 'set_transient' )->alias(
			function ( string $key, $value ): bool {
				$this->transients[ $key ] = serialize( $value );
				return true;
			}
		);
		Functions\when( 'delete_transient' )->alias(
			function ( string $key ): bool {
				unset( $this->transients[ $key ] );
				return true;
			}
		);
	}

	/**
	 * One service with the given rows in each copy.
	 *
	 * @param list<array<string, mixed>> $uk
	 * @param list<array<string, mixed>> $ru
	 */
	private function service( array $uk, array $ru, string $ru_status = 'publish' ): void {
		Functions\when( 'get_posts' )->alias(
			static function ( array $args ): array {
				self::assertSame( [ 'service', 'publish', 'uk' ], [ $args['post_type'], $args['post_status'], $args['lang'] ] );

				return [ (object) [ 'ID' => self::UK_ID, 'post_title' => 'Ендоскопія' ] ];
			}
		);
		Functions\when( 'pll_get_post' )->justReturn( self::RU_ID );
		Functions\when( 'get_post' )->justReturn( (object) [ 'ID' => self::RU_ID, 'post_title' => 'Эндоскопия', 'post_status' => $ru_status ] );
		Functions\when( 'dovira_get_acf_field' )->alias(
			static fn( string $name, int $id ): array => self::RU_ID === $id ? $ru : $uk
		);
	}

	public function test_a_row_links_to_the_page_its_own_copy_names(): void {
		$this->service(
			[ [ 'title' => 'Вакцинація', 'price_page' => 500 ], [ 'title' => 'Чіпування', 'price_page' => 500 ] ],
			[ [ 'title' => 'Вакцинация', 'price_page' => 600 ], [ 'title' => 'Чипирование', 'price_page' => '' ] ]
		);
		Functions\when( 'get_page_template_slug' )->justReturn( 'templates/price-page.php' );
		Functions\when( 'pll_get_post_language' )->alias( static fn( int $id ): string => 600 === $id ? 'ru' : 'uk' );
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => "https://dovira.vet/?p=$id" );

		$links = static fn( string $lang ): array => array_map( static fn( PriceRow $row ): ?string => $row->link?->url, PriceRows::all( $lang ) );

		$this->assertSame( [ 'https://dovira.vet/?p=500', 'https://dovira.vet/?p=500' ], $links( 'uk' ) );
		$this->assertSame( [ 'https://dovira.vet/?p=600', null ], $links( 'ru' ) );
	}

	/**
	 * @return list<array{string, string}> The service and the title shown of every row.
	 */
	private static function shown( string $lang ): array {
		return array_map( static fn( PriceRow $row ): array => [ $row->service, $row->name ], PriceRows::all( $lang ) );
	}

	public function test_the_rows_of_one_position_are_one_row(): void {
		$this->service(
			[ [ 'title' => 'Вакцинація' ], [ 'title' => 'Чіпування', 'price' => '700' ] ],
			[ [ 'title' => 'Вакцинация' ], [ 'title' => 'Чипирование', 'price' => '650' ] ]
		);

		$this->assertSame( [ [ 'Ендоскопія', 'Вакцинація' ], [ 'Ендоскопія', 'Чіпування' ] ], self::shown( 'uk' ) );
		$this->assertSame( [ [ 'Эндоскопия', 'Вакцинация' ], [ 'Эндоскопия', 'Чипирование' ] ], self::shown( 'ru' ) );

		foreach ( [ 'uk', 'ru' ] as $lang ) {
			$row = PriceRows::all( $lang )[1];
			$this->assertEquals( new Title( 'Чіпування', 'Чипирование' ), $row->title );
			$this->assertSame( 700, $row->price, 'The price is the Ukrainian row\'s.' );
		}
	}

	public function test_copies_with_a_different_number_of_rows_are_not_paired(): void {
		$this->service(
			[ [ 'title' => 'Вакцинація', 'price' => '500' ], [ 'title' => 'Чіпування' ] ],
			[ [ 'title' => 'Чипирование', 'price' => '650' ] ]
		);

		$this->assertSame( [ [ 'Ендоскопія', 'Вакцинація' ], [ 'Ендоскопія', 'Чіпування' ] ], self::shown( 'uk' ) );
		$this->assertEquals( new Title( 'Вакцинація' ), PriceRows::all( 'uk' )[0]->title );

		$this->assertSame( [ [ 'Эндоскопия', 'Чипирование' ] ], self::shown( 'ru' ) );
		$this->assertEquals( new Title( '', 'Чипирование' ), PriceRows::all( 'ru' )[0]->title );
		$this->assertSame( 650, PriceRows::all( 'ru' )[0]->price );
	}

	public function test_the_address_of_a_row_is_its_place_in_the_copy_shown(): void {
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => "https://dovira.vet/?p=$id" );
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );

		$addresses = static fn( string $lang ): array => array_map( [ PriceRowAddress::class, 'of' ], PriceRows::all( $lang ) );

		$this->service( [ [ 'title' => 'Вакцинація' ], [ 'title' => 'Чіпування' ] ], [ [ 'title' => 'Вакцинация' ], [ 'title' => 'Чипирование' ] ] );
		$this->assertSame( [ 'https://dovira.vet/?p=60#price-kharkiv-1', 'https://dovira.vet/?p=60#price-kharkiv-2' ], $addresses( 'uk' ) );
		$this->assertSame( [ 'https://dovira.vet/?p=160#price-kharkiv-1', 'https://dovira.vet/?p=160#price-kharkiv-2' ], $addresses( 'ru' ) );

		$this->service( [ [ 'title' => 'Вакцинація' ], [ 'title' => 'Чіпування' ] ], [ [ 'title' => 'Чипирование' ] ] );
		$this->assertSame( [ 'https://dovira.vet/?p=160#price-kharkiv-1' ], $addresses( 'ru' ), 'The place in its own copy.' );
	}

	public function test_the_rows_of_one_service_carry_both_titles_while_the_copies_pair_up(): void {
		$both = new Title( 'Вакцинація', 'Вакцинация' );

		$this->service( [ [ 'title' => 'Вакцинація' ] ], [ [ 'title' => 'Вакцинация' ] ] );
		$this->copies( uk_status: 'publish' );
		$this->assertEquals( [ $both ], array_column( PriceRows::of( self::UK_ID, 'uk' ), 'title' ) );
		$this->assertEquals( [ $both ], array_column( PriceRows::of( self::RU_ID, 'ru' ), 'title' ) );

		$this->service( [ [ 'title' => 'Вакцинація' ], [ 'title' => 'Чіпування' ] ], [ [ 'title' => 'Вакцинация' ] ] );
		$this->copies( uk_status: 'publish' );
		$this->assertEquals( [ new Title( 'Вакцинація' ), new Title( 'Чіпування' ) ], array_column( PriceRows::of( self::UK_ID, 'uk' ), 'title' ) );
		$this->assertEquals( [ new Title( '', 'Вакцинация' ) ], array_column( PriceRows::of( self::RU_ID, 'ru' ), 'title' ) );

		$this->copies( uk_status: 'draft' );
		$this->assertSame( [], PriceRows::of( self::RU_ID, 'ru' ), 'The Ukrainian copy is not published.' );
	}

	/** The two copies as they name one another. */
	private function copies( string $uk_status ): void {
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ): int => 'uk' === $lang ? self::UK_ID : self::RU_ID );
		Functions\when( 'get_post' )->alias(
			static fn( int $id ): object => (object) [
				'ID'          => $id,
				'post_title'  => 'Ендоскопія',
				'post_status' => self::UK_ID === $id ? $uk_status : 'publish',
			]
		);
	}

	public function test_a_copy_that_is_not_published_gives_nothing(): void {
		$this->service( [ [ 'title' => 'Вакцинація' ] ], [ [ 'title' => 'Вакцинация' ] ], 'draft' );

		$this->assertEquals( new Title( 'Вакцинація' ), PriceRows::all( 'uk' )[0]->title );
		$this->assertSame( [], PriceRows::all( 'ru' ) );
	}

	public function test_the_kept_list_is_the_list_read_anew_and_answers_without_reading_the_services(): void {
		$this->keep_lists();
		$this->service(
			[ [ 'title' => 'Вакцинація', 'price' => '400' ], [ 'title' => 'Чіпування', 'price' => '700' ] ],
			[ [ 'title' => 'Вакцинация', 'price' => '400' ], [ 'title' => 'Чипирование', 'price' => '700' ] ]
		);
		$read = [ 'uk' => PriceRows::all( 'uk' ), 'ru' => PriceRows::all( 'ru' ) ];

		Functions\expect( 'get_posts' )->never();
		Functions\expect( 'dovira_get_acf_field' )->never();

		$this->assertEquals( $read['uk'], PriceRows::all( 'uk' ) );
		$this->assertEquals( $read['ru'], PriceRows::all( 'ru' ) );
		$this->assertSame( 'Чипирование', PriceRows::all( 'ru' )[1]->name );
	}

	public function test_after_a_change_the_next_read_reads_the_services_again(): void {
		$this->keep_lists();
		$this->service( [ [ 'title' => 'Вакцинація', 'price' => '400' ] ], [ [ 'title' => 'Вакцинация', 'price' => '400' ] ] );
		PriceRows::all( 'uk' );
		PriceRows::all( 'ru' );

		PriceRows::forget();
		$this->service( [ [ 'title' => 'Щеплення', 'price' => '425' ] ], [ [ 'title' => 'Прививка', 'price' => '425' ] ] );

		$this->assertSame( [ 'Щеплення', 425 ], [ PriceRows::all( 'uk' )[0]->name, PriceRows::all( 'uk' )[0]->price ] );
		$this->assertSame( 'Прививка', PriceRows::all( 'ru' )[0]->name );
	}

	public function test_a_list_whose_reading_spans_a_change_is_not_read_after_it(): void {
		$this->keep_lists();
		$this->service( [ [ 'title' => 'Вакцинація' ] ], [ [ 'title' => 'Вакцинация' ] ] );
		Functions\when( 'get_posts' )->alias(
			static function (): array {
				PriceRows::forget();

				return [ (object) [ 'ID' => self::UK_ID, 'post_title' => 'Ендоскопія' ] ];
			}
		);
		PriceRows::all( 'uk' );

		$this->service( [ [ 'title' => 'Щеплення' ] ], [ [ 'title' => 'Прививка' ] ] );

		$this->assertSame( 'Щеплення', PriceRows::all( 'uk' )[0]->name );
	}

	public function test_a_kept_list_made_by_older_code_is_made_anew(): void {
		$this->keep_lists();
		// What the code before the one-price rework kept for the Ukrainian page.
		$this->transients['dovira_price_rows_uk_'] = 'a:1:{i:0;O:26:"dovira\\SiteSearch\\PriceRow":10:{s:7:"post_id";i:60;s:5:"index";i:0;s:5:"title";O:23:"dovira\\SiteSearch\\Title":1:{s:5:"forms";a:1:{i:0;a:2:{i:0;s:12:"старий";i:1;s:10:"рядок";}}}s:7:"service";s:20:"Ендоскопія";s:4:"name";s:23:"Старий рядок";s:11:"description";s:0:"";s:11:"linked_page";a:0:{}s:10:"price_page";i:0;s:4:"link";N;s:6:"prices";a:4:{s:5:"title";s:23:"Старий рядок";s:16:"is_price_general";b:1;s:5:"price";s:3:"999";s:6:"cities";a:1:{i:0;s:6:"city_4";}}}}';
		$this->service( [ [ 'title' => 'Щеплення', 'price' => '425' ] ], [ [ 'title' => 'Прививка', 'price' => '425' ] ] );

		$this->assertSame( [ 'Щеплення' ], array_map( static fn( PriceRow $row ): string => $row->name, PriceRows::all( 'uk' ) ) );
	}
}
