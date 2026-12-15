<?php
/**
 * Tests for dovira\PriceList\RowPrice.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PriceList;

use dovira\PriceList\RowPrice;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/RowPrice.php';

/**
 * A row shows its one price, or none and the city's phone.
 */
final class RowPriceTest extends TestCase {

	public function test_a_row_with_a_price_above_zero_shows_it(): void {
		$this->assertSame( 450, RowPrice::of( [ 'title' => 'Огляд', 'price' => '450' ] ) );
		$this->assertSame( 12.5, RowPrice::of( [ 'price' => '12.5' ] ) );
		$this->assertSame( 300, RowPrice::of( [ 'price' => 300 ] ) );
	}

	/**
	 * @return array<string, array{array<string, mixed>}>
	 */
	public static function without_a_price(): array {
		return [
			'empty'         => [ [ 'price' => '' ] ],
			'no price kept' => [ [ 'title' => 'Огляд' ] ],
			'null'          => [ [ 'price' => null ] ],
			'zero'          => [ [ 'price' => '0' ] ],
			'below zero'    => [ [ 'price' => '-5' ] ],
			'not a number'  => [ [ 'price' => 'договірна' ] ],
		];
	}

	/**
	 * @param array<string, mixed> $row
	 */
	#[DataProvider( 'without_a_price' )]
	public function test_a_row_whose_price_is_empty_zero_or_not_a_number_shows_none( array $row ): void {
		$this->assertNull( RowPrice::of( $row ) );
	}
}
