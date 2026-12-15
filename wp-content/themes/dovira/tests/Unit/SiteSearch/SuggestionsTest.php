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
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/StaffSearch.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Suggestions.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/RowPrice.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultLink.php';

/**
 * The Kharkiv install (term 4). The services 60 and 70 have the Russian copies
 * 160 and 170; the pages of 500 and 600 are copies of one another. STAFF are
 * the published staff members of the city, in the team's order.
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

	/** By id: the name and the position. */
	private const STAFF = [
		901 => [ 'Форкун Валерія', 'Лікар-хірург' ],
		902 => [ 'Казанцев Роман', 'Лікар-хірург' ],
		903 => [ 'Хірургова Олена', 'Терапевт' ],
		904 => [ 'Борзаков Михайло', 'Хірург, ортопед' ],
		905 => [ 'Суворов Роман', 'Лікар-хірург' ],
		906 => [ 'Щука Марина', 'Лікар-хірург' ],
		907 => [ 'Стерненко Ігор', 'Анестезіолог' ],
	];

	/**
	 * A row of the price list, with its one price.
	 *
	 * @param array<string, mixed> $row
	 * @return array<string, mixed>
	 */
	private static function row( string $title, string $price, array $row = [] ): array {
		return $row + [ 'title' => $title, 'price' => $price ];
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private static function rows( int $post_id ): array {
		return match ( $post_id ) {
			60 => [
				self::row( 'Гастроскопія', '900' ),
				self::row( 'Стерилізація лапароскопічно', '3500' ),
				// Still stored from the time of the city tabs: ticked for Kyiv alone.
				self::row( 'Стерилізація у Києві', '100', [ 'is_price_general' => true, 'cities' => [ 'city_3' ] ] ),
			],
			70 => [
				self::row( 'Стерилізація кішки', '4000', [ 'price_page' => 500 ] ),
				self::row( 'Стерилізація суки до 5 кг', '4200', [ 'price_page' => 501 ] ),
				self::row( 'Стерилізація суки понад 5 кг', '4600', [ 'price_page' => 501 ] ),
				// Its old Kyiv column is no price of its own.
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

		// No list is kept: every read of the price rows reads the services.
		Functions\when( 'get_option' )->justReturn( '' );
		Functions\when( 'get_transient' )->justReturn( false );
		Functions\when( 'set_transient' )->justReturn( true );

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
			static fn( string $name, $id ): mixed => match ( $name ) {
				'prices'   => self::rows( $id ),
				'position' => self::STAFF[ $id ][1],
				default    => [],
			}
		);
		Functions\when( 'get_posts' )->alias(
			static function ( array $args ): array {
				if ( 'employee' === $args['post_type'] ) {
					// The staff cards are Ukrainian.
					return 'uk' !== $args['lang'] ? [] : array_map(
						static fn( int $id ): object => (object) [ 'ID' => $id, 'post_title' => self::STAFF[ $id ][0] ],
						array_keys( self::STAFF )
					);
				}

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
		Filters\expectApplied( 'dovira_site_search_suggestions_size' )->andReturn( -1 );
	}

	/**
	 * @return array<string, list<array<string, mixed>>> The items of each group by its name.
	 */
	private static function find( string $query, string $lang = 'uk' ): array {
		return array_column( (array) Suggestions::find( $query, $lang ), 'items', 'name' );
	}

	public function test_the_groups_come_in_their_order_and_only_those_with_anything(): void {
		$this->assertSame( [ 'price_pages', 'prices' ], array_column( (array) Suggestions::find( 'стери', 'uk' ), 'name' ) );
		$this->assertSame( [ 'prices' ], array_keys( self::find( 'гастроскопія' ) ), 'A service found by its title is not suggested.' );
		$this->assertSame( [], Suggestions::find( 'эндоскопия', 'uk' ), 'Nor is one found only by its title.' );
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

	public function test_every_row_of_a_published_service_is_suggested_whatever_was_stored_for_its_cities(): void {
		$this->assertSame( [ 'Стерилізація у Києві' ], array_column( self::find( 'стерилізація києві' )['prices'], 'title' ) );
		$this->assertSame( 100, self::find( 'стерилізація києві' )['prices'][0]['price'] );
	}

	public function test_a_row_without_a_price_here_carries_no_amount(): void {
		$this->assertSame(
			[ [ 'title' => 'Стерилізація за оглядом', 'service' => 'Репродуктологія', 'price' => null, 'url' => 'https://dovira.vet/p70/#price-kharkiv-4', 'post' => 70, 'row' => 4 ] ],
			self::find( 'за оглядом' )['prices']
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
		$this->assertSame( [ 'prices' => [ 'Стерилізація лапароскопічно', 'Стерилізація у Києві' ] ], $titles( 70 ) );
		$this->assertSame( [ 'prices' => [ 'Стерилизация лапароскопически', 'Стерилизация в Киеве' ] ], $titles( 170, 'ru' ) );
		$this->assertSame( [], Suggestions::find( 'гастроскопія', 'uk', 60 ), 'Found only in the service itself.' );
	}

	public function test_the_filters_give_the_sizes_and_the_shortest_query(): void {
		$defaults = [];
		$sizes    = [];
		Filters\expectApplied( 'dovira_site_search_suggestions_size' )->andReturnUsing(
			static function ( int $size, string $group ) use ( &$defaults, &$sizes ): int {
				$defaults[ $group ] = $size;

				return $sizes[ $group ] ?? $size;
			}
		);
		$this->assertSame( [ 'price_pages' => 3, 'prices' => 6 ], array_map( 'count', self::find( 'стерилізація' ) ), 'Every price row, more than three.' );
		$this->assertSame( [ 'price_pages' => 3, 'prices' => -1, 'employees' => 5 ], $defaults, 'Three price pages, every price row, five staff members.' );

		$sizes = [ 'price_pages' => 0, 'prices' => 2 ];
		$this->assertSame( [ 'prices' => 2 ], array_map( 'count', self::find( 'стерилізація' ) ) );

		$sizes = [ 'price_pages' => 1, 'prices' => -7 ];
		$this->assertSame( [ 'price_pages' => 1, 'prices' => 6 ], array_map( 'count', self::find( 'стерилізація' ) ), 'A negative size is no limit.' );

		Filters\expectApplied( 'dovira_site_search_suggestions_length' )->andReturn( 6 );
		$this->assertNull( Suggestions::find( 'стери', 'uk' ) );
	}

	public function test_a_query_that_is_too_short_or_holds_only_ignored_words_is_not_searched(): void {
		Functions\when( 'get_posts' )->alias( static fn() => self::fail( 'Something was read.' ) );

		$this->assertNull( Suggestions::find( 'ст', 'uk' ) );
		$this->assertNull( Suggestions::find( '«ст!»', 'uk' ), 'Only letters and digits are counted.' );
		$this->assertNull( Suggestions::find( 'на до по', 'uk' ) );
	}

	public function test_staff_members_are_suggested_after_the_price_rows_with_their_page(): void {
		self::no_limit();
		$groups = Suggestions::find( 'стер', 'uk' );

		$this->assertSame( [ 'price_pages', 'prices', 'employees' ], array_column( (array) $groups, 'name' ) );
		$this->assertSame(
			[ [ 'title' => 'Стерненко Ігор', 'service' => 'Анестезіолог', 'url' => 'https://dovira.vet/p907/', 'post' => 907 ] ],
			self::find( 'стер' )['employees']
		);
	}

	public function test_a_query_that_finds_only_staff_members_suggests_the_first_of_them_up_to_the_size(): void {
		$this->assertSame( [ 'employees' ], array_column( (array) Suggestions::find( 'хірург', 'uk' ), 'name' ) );
		$this->assertSame(
			[ 903, 901, 902, 904, 905 ],
			array_column( self::find( 'хірург' )['employees'], 'post' ),
			'Five: the one found by the name first, then the team\'s order.'
		);

		self::no_limit();
		$this->assertCount( 6, self::find( 'хірург' )['employees'] );
	}

	public function test_staff_members_are_suggested_in_the_language_of_the_request(): void {
		$this->assertSame( [ 'employees' ], array_column( (array) Suggestions::find( 'хірург', 'uk' ), 'name' ) );
		$this->assertSame( [], Suggestions::find( 'хірург', 'ru' ), 'No Russian card holds the word.' );
	}

	public function test_the_answer_outside_a_service_holds_no_staff_member(): void {
		$this->assertSame( [ 'prices' ], array_column( (array) Suggestions::find( 'стер', 'uk', 70 ), 'name' ) );
		$this->assertSame( [], Suggestions::find( 'хірург', 'uk', 70 ) );
	}
}
