<?php
/**
 * Tests for dovira\ContentMcp\PriceRows — finding a service's price rows,
 * each with one price or none. What a list of actions changes:
 * PriceRowActionsTest.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\ContentMcp;

use Brain\Monkey\Functions;
use dovira\ContentMcp\FindPriceRows;
use dovira\ContentMcp\PriceRows;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';

require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/RowPrice.php';

foreach ( [ 'Catalogue', 'Scope', 'DescribeSite', 'Diff', 'ReadTools', 'PriceRows', 'FindPriceRows' ] as $dovira_class ) {
	require_once dirname( __DIR__, 3 ) . "/inc/features/content-mcp/{$dovira_class}.php";
}

/**
 * A row's one price is read from `price`, and a row without one is found
 * with none.
 */
final class PriceRowsTest extends TestCase {

	private const UK = 18;
	private const RU = 1641;

	/** @var array<int, list<array<string, mixed>>> Raw rows (keyed by field key) per post. */
	private array $raw = [];

	/** @var array<int, string> */
	private array $langs = [ self::UK => 'uk', self::RU => 'ru', 500 => 'uk', 501 => 'uk', 503 => 'uk', 600 => 'ru' ];

	protected function setUp(): void {
		parent::setUp();

		$this->raw = [
			self::UK => [
				self::row( 'Екстрений прийом', '450' ),
				self::row( 'Аналіз крові', '300' ),
				self::row( 'УЗД', '' ),
			],
			self::RU => [
				self::row( 'Экстренный приём', '450' ),
				self::row( 'Анализ крови', '300' ),
				self::row( 'УЗИ', '' ),
			],
		];

		Functions\when( 'get_site_url' )->justReturn( 'https://dev.dovira.vet' );
		Functions\when( 'get_post' )->alias(
			static fn( int $id ) => match ( $id ) {
				self::UK, self::RU => (object) [ 'ID' => $id, 'post_type' => 'service', 'post_title' => 'Терапія' ],
				500, 600, 501, 503 => (object) [ 'ID' => $id, 'post_type' => 'service', 'post_status' => 503 === $id ? 'draft' : 'publish', 'post_title' => "Сторінка $id" ],
				3                  => (object) [ 'ID' => 3, 'post_type' => 'page', 'post_title' => 'Про нас' ],
				default            => null,
			}
		);
		Functions\when( 'get_field_object' )->justReturn( self::field() );
		Functions\when( 'get_field' )->alias(
			function ( string $selector, int $id, bool $format = true ) {
				if ( $format ) {
					return array_map( [ self::class, 'formatted' ], $this->raw[ $id ] ?? [] );
				}
				return 'field_prices' === $selector ? ( $this->raw[ $id ] ?? false ) : null;
			}
		);
		Functions\when( 'pll_get_post_language' )->alias( fn( int $id ) => $this->langs[ $id ] ?? false );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ) => 'ru' === $lang ? ( [ self::UK => self::RU, 500 => 600 ][ $id ] ?? 0 ) : 0 );
		// 500 (Russian copy 600), 501 and the draft 503 are price pages.
		Functions\when( 'get_page_template_slug' )->alias( static fn( object $post ) => in_array( $post->ID, [ 500, 501, 503, 600 ], true ) ? 'templates/price-page.php' : '' );
		Functions\when( 'get_the_title' )->alias( static fn( int $id ) => "Сторінка $id" );
	}

	public function test_a_found_row_is_returned_with_its_price_or_none(): void {
		$rows = $this->rows()->find( 'АНАЛІЗ' );

		$this->assertSame(
			[
				[
					'service'     => [ 'id' => self::UK, 'title' => 'Терапія' ],
					'row_index'   => 1,
					'title'       => 'Аналіз крові',
					'description' => 'Опис: Аналіз крові',
					'price'       => 300,
					'price_page'  => null,
				],
			],
			$rows
		);
		$this->assertCount( 3, $this->rows()->find( 'опис' ), 'the description matches too' );
		$this->assertSame( [], $this->rows()->find( '   ' ) );
	}

	public function test_a_row_without_a_price_is_found_with_none_never_a_number(): void {
		// Still stored from the time of the city tabs: a Kyiv column, which is no price of the row.
		$this->raw[ self::UK ][2]['field_cp'] = [ 'field_c7' => '700' ];

		$by_title = array_column( $this->rows()->find( 'опис' ), 'price', 'title' );

		$this->assertSame( [ 'Екстрений прийом' => 450, 'Аналіз крові' => 300, 'УЗД' => null ], $by_title );
	}

	public function test_only_ukrainian_services_are_searched(): void {
		$asked = [];
		Functions\when( 'get_posts' )->alias(
			static function ( array $args ) use ( &$asked ): array {
				$asked = $args;
				return [];
			}
		);

		( new PriceRows( true ) )->find( 'x' );

		$this->assertSame( 'service', $asked['post_type'] );
		$this->assertSame( 'uk', $asked['lang'] );
		$this->assertSame( -1, $asked['numberposts'] );
		$this->assertNotContains( 'trash', $asked['post_status'] );
	}

	public function test_find_price_rows_pages_the_rows(): void {
		$result = ( new FindPriceRows() )->execute( [ 'text' => 'опис', 'page' => 2, 'per_page' => 1 ], $this->rows() );

		$this->assertSame( 3, $result['total'] );
		$this->assertSame( 'Аналіз крові', $result['items'][0]['title'] );
		$this->assertSame( [ 2, 1 ], [ $result['page'], $result['per_page'] ] );
	}

	private function rows(): PriceRows {
		return new PriceRows(
			true,
			static fn() => [ (object) [ 'ID' => self::UK, 'post_title' => 'Терапія' ] ]
		);
	}

	/**
	 * A stored row, raw.
	 *
	 * @return array<string, mixed>
	 */
	private static function row( string $title, string $price ): array {
		return [
			'field_t'  => $title,
			'field_d'  => "Опис: {$title}",
			'field_p'  => $price,
			'field_pp' => '',
		];
	}

	/**
	 * A raw row as ACF formats it: by name.
	 *
	 * @param array<string, mixed> $raw
	 * @return array<string, mixed>
	 */
	public static function formatted( array $raw ): array {
		return [
			'title'       => $raw['field_t'],
			'description' => $raw['field_d'],
			'city_prices' => [
				'price_city_4' => $raw['field_cp']['field_c4'] ?? '',
				'price_city_7' => $raw['field_cp']['field_c7'] ?? '',
			],
			'price'       => $raw['field_p'],
			'price_page'  => (int) $raw['field_pp'] ?: false,
		];
	}

	/**
	 * @return array<string, mixed>
	 */
	private static function field(): array {
		return [
			'key'        => 'field_prices',
			'name'       => 'prices',
			'type'       => 'repeater',
			'sub_fields' => [
				[ 'key' => 'field_t', 'name' => 'title' ],
				[ 'key' => 'field_d', 'name' => 'description' ],
				[
					'key'        => 'field_cp',
					'name'       => 'city_prices',
					'sub_fields' => [
						[ 'key' => 'field_c4', 'name' => 'price_city_4' ],
						[ 'key' => 'field_c7', 'name' => 'price_city_7' ],
					],
				],
				[ 'key' => 'field_p', 'name' => 'price' ],
				[ 'key' => 'field_l', 'name' => 'linked_page' ],
				[ 'key' => 'field_cities', 'name' => 'cities' ],
				[ 'key' => 'field_g', 'name' => 'is_price_general' ],
				[ 'key' => 'field_pp', 'name' => 'price_page' ],
			],
		];
	}
}
