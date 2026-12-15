<?php
/**
 * Tests for dovira\PriceList\ServicePlan.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use dovira\PriceList\ServicePlan;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/StoredRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/ServicePlan.php';

/**
 * A service of this install's city (term 4) keeps the rows it shows, each
 * with the price it shows, in both copies.
 */
final class ServicePlanTest extends TestCase {

	private const CITY = 4;

	/**
	 * @param array<string, mixed> $extra
	 * @return array<string, mixed>
	 */
	private static function row( string $title, array $extra = [] ): array {
		return $extra + [
			'title'            => $title,
			'description'      => '',
			'is_price_general' => true,
			'price'            => '100',
			'city_prices'      => [ 'price_city_4' => '', 'price_city_7' => '' ],
			'cities'           => [ 'city_4' ],
			'linked_page'      => '',
			'price_page'       => 0,
		];
	}

	public function test_a_row_not_ticked_for_this_city_is_deleted_and_its_link_listed_as_lost(): void {
		$plan = ServicePlan::of(
			[
				self::row( 'Огляд' ),
				self::row( 'Огляд у Києві', [ 'cities' => [ 'city_7' ], 'linked_page' => [ 'url' => 'https://dovira.vet/kyiv/', 'title' => '', 'target' => '' ] ] ),
				self::row( 'Аналіз', [ 'is_price_general' => false, 'price' => '', 'city_prices' => [ 'price_city_4' => '550' ] ] ),
			],
			null,
			self::CITY
		);

		$this->assertSame( [ [ 'index' => 1, 'title' => 'Огляд у Києві' ] ], $plan->uk['deleted'] ?? null );
		$this->assertSame( [ 0, 2 ], array_column( $plan->uk['kept'] ?? [], 'index' ) );
		$this->assertSame( [ 100, 550 ], array_column( $plan->uk['kept'] ?? [], 'price' ) );
		$this->assertSame( [ false, true ], array_column( $plan->uk['kept'] ?? [], 'from_city' ), 'the second price moves out of the city column' );
		$this->assertSame( [ [ 'index' => 1, 'title' => 'Огляд у Києві', 'url' => 'https://dovira.vet/kyiv/' ] ], $plan->uk['links'] ?? null );
		$this->assertNull( $plan->ru );
		$this->assertFalse( $plan->unpaired(), 'a service without a Russian copy has nothing to pair' );
	}

	public function test_a_russian_row_takes_the_ukrainian_rows_price_and_is_deleted_with_it(): void {
		$plan = ServicePlan::of(
			[
				self::row( 'Огляд', [ 'is_price_general' => false, 'price' => '', 'city_prices' => [ 'price_city_4' => '550' ] ] ),
				self::row( 'Огляд у Києві', [ 'cities' => [ 'city_7' ] ] ),
			],
			[
				self::row( 'Осмотр', [ 'price' => '480', 'cities' => [ 'city_7' ] ] ),
				self::row( 'Осмотр в Киеве', [ 'cities' => [ 'city_4' ] ] ),
			],
			self::CITY
		);

		$this->assertFalse( $plan->unpaired() );
		$this->assertSame( [ [ 'index' => 0, 'title' => 'Осмотр', 'price' => 550, 'was' => 480, 'from_city' => true, 'settled' => false ] ], $plan->ru['kept'] ?? null );
		$this->assertSame( [ [ 'index' => 1, 'title' => 'Осмотр в Киеве' ] ], $plan->ru['deleted'] ?? null );
		$this->assertSame( [ 1 ], array_column( $plan->uk['deleted'] ?? [], 'index' ) );
	}

	public function test_a_row_stored_without_the_old_values_is_kept_with_its_price_and_has_nothing_left_to_change(): void {
		// As ACF reads it with the old sub-fields given back: no tick and no flag were stored.
		$plan = ServicePlan::of(
			[ [ 'title' => 'Новий рядок', 'description' => '', 'price' => '300', 'price_page' => 0, 'cities' => [ 'city_4' ], 'is_price_general' => 1, 'city_prices' => [], 'linked_page' => '' ] ],
			null,
			self::CITY
		);

		$this->assertSame( [ 300 ], array_column( $plan->uk['kept'] ?? [], 'price' ) );
		$this->assertFalse( $plan->changes() );
	}

	public function test_a_service_whose_copies_differ_in_rows_is_planned_copy_by_copy_and_reported(): void {
		$plan = ServicePlan::of(
			[
				self::row( 'Огляд' ),
				self::row( 'Огляд у Києві', [ 'cities' => [ 'city_7' ] ] ),
			],
			[
				self::row( 'Осмотр', [ 'price' => '480', 'cities' => [ 'city_7' ] ] ),
			],
			self::CITY
		);

		$this->assertTrue( $plan->unpaired() );
		$this->assertSame( [ 0 ], array_column( $plan->uk['kept'] ?? [], 'index' ) );
		$this->assertSame( [], $plan->ru['kept'] ?? null, 'the Russian row is decided by its own ticks' );
		$this->assertSame( [ [ 'index' => 0, 'title' => 'Осмотр' ] ], $plan->ru['deleted'] ?? null );
	}
}
