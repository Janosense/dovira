<?php
/**
 * Tests for dovira\SiteSearch\PriceSearch — what the results page lists as
 * prices (test-critical zone «per-city price grouping of a Service», root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SearchStats\ResultsCount;
use dovira\SiteSearch\PriceSearch;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Limits.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Matcher.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SiteCity.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceSearch.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/content-mcp/CityPrice.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultsCount.php';

/**
 * A service of the Kharkiv (term 4) and Kyiv (term 3) installs, searched on each.
 */
final class PriceSearchTest extends TestCase {

	private const RU_ID = 160;

	private const TERMS = [
		'kharkiv' => [ 'term_id' => 4, 'name' => 'Харків' ],
		'kyiv'    => [ 'term_id' => 3, 'name' => 'Київ' ],
	];

	private const CONTACTS = [
		'uk' => [
			[ 'city' => 'Київ', 'phones' => [ [ 'number' => '097' ] ] ],
			[ 'city' => 'Харків', 'phones' => [ [ 'number' => '068' ], [ 'number' => '050' ] ] ],
		],
		'ru' => [
			[ 'city' => 'Киев', 'phones' => [ [ 'number' => '097' ] ] ],
			[ 'city' => 'Харьков', 'phones' => [ [ 'number' => '068' ], [ 'number' => '050' ] ] ],
		],
	];

	/**
	 * @return list<array<string, mixed>>
	 */
	private static function rows( string $lang ): array {
		$titles = [
			'uk' => [ 'Стерилізація кішки', 'Стерилізація суки', 'Стерилізація у Києві' ],
			'ru' => [ 'Стерилизация кошки', 'Стерилизация суки', 'Стерилизация в Киеве' ],
		][ $lang ];

		return [
			[ 'title' => $titles[0], 'is_price_general' => true, 'price' => 'uk' === $lang ? '4000' : '1', 'cities' => [ 'city_4', 'city_3' ] ],
			[ 'title' => $titles[1], 'is_price_general' => false, 'price' => '', 'city_prices' => [ 'price_city_4' => '', 'price_city_3' => '4200' ], 'cities' => [ 'city_4', 'city_3' ] ],
			[ 'title' => $titles[2], 'is_price_general' => true, 'price' => '900', 'cities' => [ 'city_3' ] ],
		];
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private function find( string $query, string $lang = 'uk', string $city = 'kharkiv' ): array {
		Functions\when( 'get_site_url' )->justReturn( 'kyiv' === $city ? 'https://kyiv.dovira.vet' : 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->alias(
			static fn( string $by, string $slug ): object => (object) self::TERMS[ $slug ]
		);
		Functions\when( 'dovira_translate_string' )->alias(
			static fn( string $name ): string => 'ru' === $lang ? [ 'Харків' => 'Харьков', 'Київ' => 'Киев' ][ $name ] : $name
		);
		Functions\when( 'get_posts' )->justReturn( [ (object) [ 'ID' => 60, 'post_title' => 'Репродуктологія' ] ] );
		Functions\when( 'pll_get_post' )->justReturn( self::RU_ID );
		Functions\when( 'get_post' )->justReturn( (object) [ 'ID' => self::RU_ID, 'post_title' => 'Репродуктология', 'post_status' => 'publish' ] );
		Functions\when( 'dovira_get_acf_field' )->alias(
			static fn( string $name, $id ): array => 'contacts_cities' === $name
				? self::CONTACTS[ $lang ]
				: self::rows( self::RU_ID === $id ? 'ru' : 'uk' )
		);

		return PriceSearch::find( $query, $lang );
	}

	public function test_a_found_row_is_shown_in_the_language_of_the_page(): void {
		$expected = [
			'service'     => 'Репродуктологія',
			'title'       => 'Стерилізація кішки',
			'description' => '',
			'linked_page' => [],
			'link'        => null,
			'city'        => 'Харків',
			'price'       => 4000,
			'phone'       => '',
		];

		$this->assertSame( [ $expected ], $this->find( 'Стерилизация кошки' ), 'Found by its Russian title on a Ukrainian page.' );
		$this->assertSame(
			[ array_merge( $expected, [ 'service' => 'Репродуктология', 'title' => 'Стерилизация кошки', 'city' => 'Харьков' ] ) ],
			$this->find( 'стерилізація кішки', 'ru' ),
			'On a Russian page in Russian, with the Ukrainian row\'s price.'
		);
	}

	public function test_a_row_not_offered_in_this_city_is_not_listed(): void {
		$titles = static fn( array $rows ): array => array_column( $rows, 'title' );

		$this->assertSame( [ 'Стерилізація кішки', 'Стерилізація суки' ], $titles( $this->find( 'стерилізація' ) ) );
		$this->assertSame(
			[ 'Стерилізація кішки', 'Стерилізація суки', 'Стерилізація у Києві' ],
			$titles( $this->find( 'стерилізація', 'uk', 'kyiv' ) )
		);
	}

	public function test_a_row_without_a_price_here_carries_the_phone_of_the_city(): void {
		foreach ( [ 'uk', 'ru' ] as $lang ) {
			$row = $this->find( 'суки', $lang )[0];

			$this->assertNull( $row['price'] );
			$this->assertSame( '068', $row['phone'] );
		}

		$this->assertSame( 4200, $this->find( 'суки', 'uk', 'kyiv' )[0]['price'] );
	}

	public function test_the_statistics_count_the_rows_listed(): void {
		$this->assertSame( 2, ResultsCount::shown( $this->find( 'стерилізація' ), [] ) );
		$this->assertSame( 0, ResultsCount::shown( $this->find( 'паспорт' ), [] ) );
	}
}
