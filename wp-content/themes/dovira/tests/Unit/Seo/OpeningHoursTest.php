<?php
/**
 * Tests for dovira\Seo\OpeningHours.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use dovira\Seo\OpeningHours;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/OpeningHours.php';

/**
 * The hours of an address are days with an opening and a closing time, and an
 * address that has not all of them has no hours.
 */
final class OpeningHoursTest extends TestCase {

	private const FILLED = [
		'is_round_the_clock' => false,
		'opening_days'       => [ 'Monday', 'Saturday' ],
		'opens_at'           => '09:00',
		'closes_at'          => '20:00',
	];

	public function test_an_address_has_its_days_with_their_times(): void {
		$this->assertSame(
			[
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Monday', 'Saturday' ],
				'opens'     => '09:00',
				'closes'    => '20:00',
			],
			OpeningHours::of( self::FILLED )
		);
	}

	public function test_a_round_the_clock_address_is_open_all_day_every_day(): void {
		$this->assertSame(
			[
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ],
				'opens'     => '00:00',
				'closes'    => '23:59',
			],
			// The days and times filled before the tick stay stored.
			OpeningHours::of( [ 'is_round_the_clock' => true ] + self::FILLED )
		);
	}

	/**
	 * @param array<string, mixed> $empty
	 */
	#[DataProvider( 'missing' )]
	public function test_an_address_without_all_of_its_hours_has_none( array $empty ): void {
		$this->assertNull( OpeningHours::of( $empty + self::FILLED ) );
	}

	/**
	 * @return array<string, array{array<string, mixed>}>
	 */
	public static function missing(): array {
		return [
			'no days'         => [ [ 'opening_days' => '' ] ],
			'no opening time' => [ [ 'opens_at' => '' ] ],
			'no closing time' => [ [ 'closes_at' => null ] ],
		];
	}
}
