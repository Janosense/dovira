<?php
/**
 * Tests for dovira\Seo\ProfilePage.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\ProfilePage;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/StaffMember.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ProfilePage.php';

/**
 * A staff member's page is about the person; every other page is as Yoast says.
 */
final class ProfilePageTest extends TestCase {

	private const YOAST = [
		'@type' => 'WebPage',
		'@id'   => 'https://dovira.vet/employees/dolzhnikov/',
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'get_queried_object_id' )->justReturn( 302 );
		Functions\when( 'get_permalink' )->justReturn( 'https://dovira.vet/employees/dolzhnikov/' );
	}

	public function test_a_staff_members_page_is_the_profile_of_the_person(): void {
		Functions\when( 'is_singular' )->alias( static fn( string $type ): bool => 'employee' === $type );

		$this->assertSame(
			[
				'@type'      => 'ProfilePage',
				'@id'        => 'https://dovira.vet/employees/dolzhnikov/',
				'mainEntity' => [ '@id' => 'https://dovira.vet/employees/dolzhnikov/#person' ],
			],
			ProfilePage::piece( self::YOAST )
		);
	}

	public function test_any_other_page_keeps_yoasts_piece(): void {
		Functions\when( 'is_singular' )->justReturn( false );

		$this->assertSame( self::YOAST, ProfilePage::piece( self::YOAST ) );
	}
}
