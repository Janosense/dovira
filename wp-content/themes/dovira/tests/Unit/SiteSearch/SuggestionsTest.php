<?php
/**
 * Tests for dovira\SiteSearch\Suggestions — what the header search suggests
 * (test-critical zones «per-city price grouping of a Service» and «REST routes
 * under dovira/v1», root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use dovira\SiteSearch\Suggestions;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Limits.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Synonyms.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Matcher.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRowAddress.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SiteCity.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceSearch.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePage.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Suggestions.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/content-mcp/CityPrice.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultLink.php';

/**
 * The Kharkiv install (term 4). The services 60 and 70 have the Russian copies
 * 160 and 170; the pages of 500 and 600 are copies of one another.
 */
final class SuggestionsTest extends TestCase {

	/** Title, parent, language, the copy in the other language. */
	private const POSTS = [
		60  => [ 'Ендоскопія', 0, 'uk', 160 ],
		160 => [ 'Эндоскопия', 0, 'ru', 60 ],
		70  => [ 'Репродуктологія', 0, 'uk', 170 ],
		170 => [ 'Репродуктология', 0, 'ru', 70 ],
		80  => [ 'Стерилізація в Києві', 60, 'uk', 0 ],
		500 => [ 'Планова операція', 70, 'uk', 600 ],
		600 => [ 'Плановая операция', 170, 'ru', 500 ],
		501 => [ 'Стерилізація собаки', 70, 'uk', 0 ],
		502 => [ 'Стерилізація за записом', 60, 'uk', 0 ],
	];

	private const PRICE_PAGES = [ 500, 600, 501, 502 ];

	/**
	 * A row offered in Kharkiv unless said otherwise.
	 *
	 * @param array<string, mixed> $row
	 * @return array<string, mixed>
	 */
	private static function row( string $title, string $price, array $row = [] ): array {
		return $row + [ 'title' => $title, 'is_price_general' => true, 'price' => $price, 'cities' => [ 'city_4' ] ];
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private static function rows( int $post_id ): array {
		return match ( $post_id ) {
			60 => [
				self::row( 'Гастроскопія', '900' ),
				self::row( 'Стерилізація лапароскопічно', '3500' ),
				self::row( 'Стерилізація у Києві', '100', [ 'cities' => [ 'city_3' ] ] ),
			],
			70 => [
				self::row( 'Стерилізація кішки', '4000', [ 'price_page' => 500 ] ),
				self::row( 'Стерилізація суки до 5 кг', '4200', [ 'price_page' => 501 ] ),
				self::row( 'Стерилізація суки понад 5 кг', '4600', [ 'price_page' => 501 ] ),
				self::row( 'Стерилізація за оглядом', '', [ 'is_price_general' => false, 'city_prices' => [ 'price_city_3' => '7' ] ] ),
			],
			160 => [ self::row( 'Гастроскопия', '1' ), self::row( 'Стерилизация лапароскопически', '1' ), self::row( 'Стерилизация в Киеве', '1' ) ],
			170 => [
				self::row( 'Стерилизация кошки', '1', [ 'price_page' => 600 ] ),
				self::row( 'Стерилизация суки до 5 кг', '1', [ 'price_page' => 501 ] ),
				self::row( 'Стерилизация суки более 5 кг', '1' ),
				self::row( 'Стерилизация по осмотру', '1' ),
			],
			default => [],
		};
	}

	private static function post( int $id ): object {
		return (object) [
			'ID'          => $id,
			'post_title'  => self::POSTS[ $id ][0],
			'post_parent' => self::POSTS[ $id ][1],
			'post_status' => 'publish',
		];
	}

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->justReturn( (object) [ 'term_id' => 4, 'name' => 'Харків' ] );
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'get_post' )->alias( static fn( int $id ): object => self::post( $id ) );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id ): int => self::POSTS[ $id ][3] );
		Functions\when( 'pll_get_post_language' )->alias( static fn( int $id ): string => self::POSTS[ $id ][2] );
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => "https://dovira.vet/p$id/" );
		Functions\when( 'get_page_template_slug' )->alias(
			static fn( int $id ): string => in_array( $id, self::PRICE_PAGES, true ) ? 'templates/price-page.php' : ''
		);
		Functions\when( 'dovira_get_acf_field' )->alias(
			static fn( string $name, $id ): array => 'prices' === $name ? self::rows( $id ) : []
		);
		Functions\when( 'get_posts' )->alias(
			static function ( array $args ): array {
				self::assertSame( [ 'service', 'publish' ], [ $args['post_type'], $args['post_status'] ] );

				$ids = array_filter(
					array_keys( self::POSTS ),
					static fn( int $id ): bool => self::POSTS[ $id ][2] === $args['lang']
						&& ( ! isset( $args['meta_value'] ) || in_array( $id, self::PRICE_PAGES, true ) )
				);

				return array_map( [ self::class, 'post' ], array_values( $ids ) );
			}
		);
	}

	/** Every group as large as it can be, so that a test sees what is found. */
	private static function no_limit(): void {
		Filters\expectApplied( 'dovira_site_search_suggestions_size' )->andReturn( 100 );
	}

	/**
	 * @return array<string, list<array<string, mixed>>> The items of each group by its name.
	 */
	private static function find( string $query, string $lang = 'uk' ): array {
		return array_column( (array) Suggestions::find( $query, $lang ), 'items', 'name' );
	}

	public function test_the_groups_come_in_their_order_and_only_those_with_anything(): void {
		$this->assertSame( [ 'price_pages', 'prices', 'services' ], array_column( (array) Suggestions::find( 'стери', 'uk' ), 'name' ) );
		$this->assertSame( [ 'prices', 'services' ], array_keys( self::find( 'гастроскопія' ) ) );
		$this->assertSame( [], Suggestions::find( 'паспорт', 'uk' ), 'Searched, and nothing found.' );
	}

	public function test_a_price_page_is_suggested_by_its_title_or_a_found_row_with_its_price(): void {
		self::no_limit();

		$page = [ 'title' => 'Планова операція', 'service' => 'Репродуктологія', 'price' => 4000, 'is_from' => false, 'url' => 'https://dovira.vet/p500/', 'post' => 500 ];

		$this->assertSame( [ $page ], self::find( 'планова' )['price_pages'], 'By its title.' );
		$this->assertSame(
			[
				$page,
				[ 'title' => 'Стерилізація собаки', 'service' => 'Репродуктологія', 'price' => 4200, 'is_from' => true, 'url' => 'https://dovira.vet/p501/', 'post' => 501 ],
				[ 'title' => 'Стерилізація за записом', 'service' => 'Ендоскопія', 'price' => null, 'is_from' => false, 'url' => 'https://dovira.vet/p502/', 'post' => 502 ],
			],
			self::find( 'стерилізація' )['price_pages'],
			'Through a row, with the lowest of several prices, and with none.'
		);
		$this->assertSame(
			[ [ 'title' => 'Плановая операция', 'service' => 'Репродуктология', 'price' => 4000, 'is_from' => false, 'url' => 'https://dovira.vet/p600/', 'post' => 600 ] ],
			self::find( 'стерилізація', 'ru' )['price_pages'],
			'In the language of the page, with the Ukrainian rows\' price.'
		);
	}

	public function test_a_row_not_offered_here_is_suggested_nowhere(): void {
		$this->assertSame( [], self::find( 'стерилізація києві' ) );

		self::no_limit();
		$groups = self::find( 'стерилізація' );

		$this->assertNotContains( 'Стерилізація у Києві', array_column( $groups['prices'], 'title' ) );
		$this->assertSame( [ 'Репродуктологія' => 4, 'Ендоскопія' => 1 ], array_column( $groups['services'], 'count', 'title' ) );
	}

	public function test_a_row_without_a_price_here_carries_no_amount(): void {
		$this->assertSame(
			[ [ 'title' => 'Стерилізація за оглядом', 'service' => 'Репродуктологія', 'price' => null, 'url' => 'https://dovira.vet/p70/#price-kharkiv-4', 'post' => 70, 'row' => 4 ] ],
			self::find( 'за оглядом' )['prices']
		);
	}

	public function test_a_service_is_suggested_by_its_title_or_its_rows_and_leads_to_the_first_of_them(): void {
		$this->assertSame(
			[ [ 'title' => 'Ендоскопія', 'count' => 0, 'url' => 'https://dovira.vet/p60/', 'post' => 60 ] ],
			self::find( 'эндоскопия' )['services'],
			'By its title in the other language, without a row.'
		);
		$this->assertSame(
			[
				[ 'title' => 'Репродуктологія', 'count' => 4, 'url' => 'https://dovira.vet/p70/#price-kharkiv-1', 'post' => 70 ],
				[ 'title' => 'Ендоскопія', 'count' => 1, 'url' => 'https://dovira.vet/p60/#price-kharkiv-2', 'post' => 60 ],
			],
			self::find( 'стерилізація' )['services'],
			'Those with more rows first; a page below a service is not one.'
		);
	}

	public function test_outside_a_service_every_found_row_of_the_others_is_answered_and_nothing_else(): void {
		Filters\expectApplied( 'dovira_site_search_suggestions_size' )->never();
		$titles = static fn( int $outside, string $lang = 'uk' ): array => array_map(
			static fn( array $items ): array => array_column( $items, 'title' ),
			array_column( (array) Suggestions::find( 'стерилізація', $lang, $outside ), 'items', 'name' )
		);

		$this->assertSame(
			[ 'prices' => [ 'Стерилізація кішки', 'Стерилізація суки до 5 кг', 'Стерилізація суки понад 5 кг', 'Стерилізація за оглядом' ] ],
			$titles( 60 ),
			'More than a group of the suggestions holds.'
		);
		$this->assertSame( [ 'prices' => [ 'Стерилізація лапароскопічно' ] ], $titles( 70 ) );
		$this->assertSame( [ 'prices' => [ 'Стерилизация лапароскопически' ] ], $titles( 170, 'ru' ) );
		$this->assertSame( [], Suggestions::find( 'гастроскопія', 'uk', 60 ), 'Found only in the service itself.' );
	}

	public function test_the_filters_give_the_sizes_and_the_shortest_query(): void {
		$this->assertCount( 3, self::find( 'стерилізація' )['prices'] );

		Filters\expectApplied( 'dovira_site_search_suggestions_size' )->andReturnUsing(
			static fn( int $size, string $group ): int => [ 'price_pages' => 0, 'prices' => 2, 'services' => 1 ][ $group ]
		);
		$this->assertSame( [ 'prices' => 2, 'services' => 1 ], array_map( 'count', self::find( 'стерилізація' ) ) );

		Filters\expectApplied( 'dovira_site_search_suggestions_length' )->andReturn( 6 );
		$this->assertNull( Suggestions::find( 'стери', 'uk' ) );
	}

	public function test_a_query_that_is_too_short_or_holds_only_ignored_words_is_not_searched(): void {
		Functions\when( 'get_posts' )->alias( static fn() => self::fail( 'Something was read.' ) );

		$this->assertNull( Suggestions::find( 'ст', 'uk' ) );
		$this->assertNull( Suggestions::find( '«ст!»', 'uk' ), 'Only letters and digits are counted.' );
		$this->assertNull( Suggestions::find( 'на до по', 'uk' ) );
	}
}
