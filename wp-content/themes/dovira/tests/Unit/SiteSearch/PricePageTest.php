<?php
/**
 * Tests for dovira\SiteSearch\PricePage — the price a page shows (test-critical
 * zone «per-city price grouping of a Service», root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\PricePage;
use dovira\SiteSearch\SiteCity;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SiteCity.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePage.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/RowPrice.php';

/**
 * The page 500 (Russian copy 600) on the Kharkiv install (term 4).
 */
final class PricePageTest extends TestCase {

	private const PAGE = 500;
	private const RU_PAGE = 600;
	private const RU_ID = 160;

	private const CONTACTS = [
		'uk' => [
			[ 'city' => 'Київ', 'phones' => [ [ 'number' => '097' ] ], 'address' => 'вул. Здановської' ],
			[ 'city' => 'Харків', 'phones' => [ [ 'number' => '068' ], [ 'number' => '050' ] ], 'address' => 'вул. Клочківська' ],
		],
		'ru' => [
			[ 'city' => 'Киев', 'phones' => [ [ 'number' => '097' ] ], 'address' => 'ул. Здановской' ],
			[ 'city' => 'Харьков', 'phones' => [ [ 'number' => '068' ] ], 'address' => 'ул. Клочковская' ],
		],
	];

	protected function setUp(): void {
		parent::setUp();

		// No list is kept: every read of the price rows reads the services.
		Functions\when( 'get_option' )->justReturn( '' );
		Functions\when( 'get_transient' )->justReturn( false );
		Functions\when( 'set_transient' )->justReturn( true );
	}

	/**
	 * A row of the price list, named by the page unless said otherwise.
	 *
	 * @param array<string, mixed> $row
	 * @return array<string, mixed>
	 */
	private static function row( string $title, string $price, array $row = [] ): array {
		return $row + [
			'title'            => $title,
			'description'      => "Про: $title",
			'price'            => $price,
			'price_page'       => self::PAGE,
		];
	}

	/**
	 * @param list<array<string, mixed>> $uk The rows of the Ukrainian copy.
	 * @param list<array<string, mixed>> $ru The rows of the Russian copy.
	 */
	private function page( array $uk, array $ru = [], string $lang = 'uk' ): PricePage {
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->justReturn( (object) [ 'term_id' => 4, 'name' => 'Харків' ] );
		Functions\when( 'dovira_translate_string' )->justReturn( 'ru' === $lang ? 'Харьков' : 'Харків' );
		Functions\when( 'get_posts' )->justReturn( [ (object) [ 'ID' => 60, 'post_title' => 'Репродуктологія' ] ] );
		Functions\when( 'pll_get_post' )->justReturn( self::RU_ID );
		Functions\when( 'get_page_template_slug' )->justReturn( '' );
		Functions\when( 'get_post' )->justReturn( (object) [ 'ID' => self::RU_ID, 'post_title' => 'Репродуктология', 'post_status' => 'publish' ] );
		Functions\when( 'dovira_get_acf_field' )->alias(
			static fn( string $name, $id ): array => 'contacts_cities' === $name
				? self::CONTACTS[ $lang ]
				: ( self::RU_ID === $id ? $ru : $uk )
		);

		return PricePage::of( 'ru' === $lang ? self::RU_PAGE : self::PAGE, $lang );
	}

	public function test_a_page_named_by_one_row_shows_its_price(): void {
		$page = $this->page( [
			self::row( 'Кастрація', '2000', [ 'price_page' => false ] ),
			self::row( 'Стерилізація кішки', '4000' ),
			self::row( 'Інше', '1000', [ 'price_page' => 501 ] ),
		] );

		$this->assertSame( 4000, $page->priced()['price'] );
		$this->assertSame( 'Про: Стерилізація кішки', $page->priced()['description'] );
		$this->assertFalse( $page->has_several() );
		$this->assertSame( 'Стерилізація кішки', $page->booked()['title'] );
	}

	public function test_a_page_named_by_several_rows_shows_the_lowest_and_lists_them_all(): void {
		$page = $this->page( [
			self::row( 'Понад 10 кг', '5200' ),
			self::row( 'До 5 кг', '4200' ),
			self::row( 'За оглядом', '' ),
		] );

		$this->assertTrue( $page->has_several() );
		$this->assertSame( [ 'До 5 кг', 4200 ], [ $page->priced()['title'], $page->priced()['price'] ] );
		$this->assertSame( [ [ 'Понад 10 кг', 5200, '' ], [ 'До 5 кг', 4200, '' ], [ 'За оглядом', null, '068' ] ], array_map(
			static fn( array $row ): array => [ $row['title'], $row['price'], $row['phone'] ],
			$page->rows
		) );
		$this->assertSame( 'Понад 10 кг', $page->booked()['title'], 'The first of the price list, not the cheapest.' );
	}

	public function test_a_row_without_a_price_here_gives_the_phone(): void {
		$page = $this->page( [ self::row( 'Стерилізація суки', '' ) ] );

		$this->assertNull( $page->priced() );
		$this->assertSame( '068', $page->booked()['phone'] );
	}

	public function test_every_row_that_names_the_page_counts_whatever_was_stored_for_its_cities(): void {
		$page = $this->page( [
			// Still stored from the time of the city tabs: ticked for Kyiv alone.
			self::row( 'У Києві', '900', [ 'is_price_general' => true, 'cities' => [ 'city_3' ] ] ),
			self::row( 'У Харкові', '4000' ),
		] );

		$this->assertSame( [ 'У Києві', 'У Харкові' ], array_column( $page->rows, 'title' ) );
		$this->assertSame( 900, $page->priced()['price'], 'The lowest of the rows that name it.' );
		$this->assertTrue( $page->has_several() );
	}

	public function test_a_page_no_row_names_has_no_price_and_nothing_to_book(): void {
		$page = $this->page( [ self::row( 'Стерилізація', '4000', [ 'price_page' => '' ] ) ] );

		$this->assertNull( $page->priced() );
		$this->assertNull( $page->booked() );
		$this->assertSame( 'вул. Клочківська', $page->city->addresses()[0]['address'], 'The city is still shown.' );
		$this->assertSame( '068', $page->city->phone() );
	}

	public function test_a_russian_page_is_named_by_the_russian_rows_with_the_ukrainian_prices(): void {
		$uk = [ self::row( 'Стерилізація кішки', '4000' ), self::row( 'Кастрація', '2000' ) ];
		$ru = [ self::row( 'Стерилизация кошки', '1', [ 'price_page' => self::RU_PAGE ] ), self::row( 'Кастрация', '2' ) ];

		$page = $this->page( $uk, $ru, 'ru' );

		$this->assertSame( [ 'Стерилизация кошки' ], array_column( $page->rows, 'title' ), 'A row that still names the Ukrainian page does not count.' );
		$this->assertSame( 4000, $page->priced()['price'] );
		$this->assertSame( [ 'ул. Клочковская' ], array_column( $page->city->addresses(), 'address' ) );
	}

	public function test_a_city_with_several_addresses_lists_them_all_and_its_phone_is_the_first_addresses_first(): void {
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->justReturn( (object) [ 'term_id' => 4, 'name' => 'Харків' ] );
		Functions\when( 'dovira_translate_string' )->justReturn( 'Харків' );
		Functions\when( 'dovira_get_acf_field' )->justReturn( [
			[ 'city' => 'Харків', 'phones' => [ [ 'number' => '068' ], [ 'number' => '050' ] ], 'address' => 'вул. Клочківська', 'schedule' => '24/7', 'map_link' => 'https://maps.example/klochkivska' ],
			[ 'city' => 'Київ', 'phones' => [ [ 'number' => '097' ] ], 'address' => 'вул. Здановської', 'schedule' => '9–21' ],
			[ 'city' => 'Харків', 'phones' => [ [ 'number' => '073' ] ], 'address' => 'просп. Науки', 'schedule' => '9–20' ],
		] );

		$city = SiteCity::current();

		$this->assertSame( [
			[ 'address' => 'вул. Клочківська', 'schedule' => '24/7', 'phone' => '068', 'map_link' => 'https://maps.example/klochkivska' ],
			[ 'address' => 'просп. Науки', 'schedule' => '9–20', 'phone' => '073', 'map_link' => '' ],
		], $city->addresses() );
		$this->assertSame( '068', $city->phone() );
		$this->assertSame( 'https://maps.example/klochkivska', $city->map_link() );
	}
}
