<?php
/**
 * Tests for dovira\Seo\Trail.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\Trail;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/HomeLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Trail.php';

/**
 * The trail leads from the home page through the section and the parents to
 * the open page, which is last and has no address.
 */
final class TrailTest extends TestCase {

	private const HOME = [ 'name' => 'Home', 'url' => 'https://dovira.vet/' ];

	private const TITLES = [
		60   => 'Ендоскопія',
		1823 => 'Стерилізація кішки',
		456  => 'Журбенко Дар&#8217;я  Олегівна',
		219  => 'Контакти',
	];

	/** @var array<string, string> The section pages of the page's language. */
	private array $sections = [
		'services'  => 'https://dovira.vet/services/',
		'employees' => 'https://dovira.vet/employees/',
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'pll_home_url' )->justReturn( 'https://dovira.vet/' );
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'dovira_page_url' )->alias( fn( string $slug ): string => $this->sections[ $slug ] ?? '' );
		Functions\when( 'get_the_title' )->alias( static fn( int $id ): string => self::TITLES[ $id ] );
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => "https://dovira.vet/?p={$id}" );
		Functions\when( 'get_post_ancestors' )->alias( static fn( int $id ): array => 1823 === $id ? [ 60 ] : [] );
		Functions\when( 'is_front_page' )->justReturn( false );
		Functions\when( 'is_search' )->justReturn( false );
		Functions\when( 'is_page' )->justReturn( false );
		Functions\when( 'is_singular' )->justReturn( false );
	}

	public function test_a_service_under_another_passes_through_the_services_page_and_the_parent(): void {
		$this->open( 1823, 'service' );

		$this->assertSame(
			[
				self::HOME,
				[ 'name' => 'Services', 'url' => 'https://dovira.vet/services/' ],
				[ 'name' => 'Ендоскопія', 'url' => 'https://dovira.vet/?p=60' ],
				[ 'name' => 'Стерилізація кішки', 'url' => null ],
			],
			Trail::of_page()
		);
	}

	public function test_a_staff_members_page_passes_through_the_team_page(): void {
		$this->open( 456, 'employee' );

		$this->assertSame(
			[
				self::HOME,
				[ 'name' => 'Team', 'url' => 'https://dovira.vet/employees/' ],
				// The name as a visitor reads it, not as HTML.
				[ 'name' => 'Журбенко Дар’я Олегівна', 'url' => null ],
			],
			Trail::of_page()
		);
	}

	public function test_a_section_page_missing_in_this_language_is_left_out(): void {
		$this->sections = [];
		$this->open( 60, 'service' );

		$this->assertSame( [ self::HOME, [ 'name' => 'Ендоскопія', 'url' => null ] ], Trail::of_page() );
	}

	public function test_the_page_itself_is_last_without_an_address(): void {
		Functions\when( 'is_page' )->justReturn( true );
		Functions\when( 'get_queried_object_id' )->justReturn( 219 );
		$this->assertSame( [ self::HOME, [ 'name' => 'Контакти', 'url' => null ] ], Trail::of_page() );

		Functions\when( 'is_search' )->justReturn( true );
		$this->assertSame( [ self::HOME, [ 'name' => 'Search', 'url' => null ] ], Trail::of_page() );

		Functions\when( 'is_front_page' )->justReturn( true );
		$this->assertSame( [ [ 'name' => 'Home', 'url' => null ] ], Trail::of_page() );
	}

	private function open( int $id, string $type ): void {
		Functions\when( 'get_queried_object_id' )->justReturn( $id );
		Functions\when( 'get_post_type' )->justReturn( $type );
		Functions\when( 'is_singular' )->alias( static fn( array $types ): bool => in_array( $type, $types, true ) );
	}
}
