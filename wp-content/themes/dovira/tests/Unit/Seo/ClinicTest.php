<?php
/**
 * Tests for dovira\Seo\Clinic.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\Clinic;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/OpeningHours.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Clinic.php';

/**
 * The clinic is described by its brand and by the addresses of its city, with
 * nothing staff left empty.
 */
final class ClinicTest extends TestCase {

	private const BRAND = 'Ветеринарна клініка Довіра';
	private const URL   = 'https://dovira.vet/';
	private const LOGO  = [ '@id' => 'https://dovira.vet/#/schema/logo/image/' ];
	private const TYPES = [ 'VeterinaryCare', 'LocalBusiness' ];

	/** Every field filled, as ACF gives them. */
	private const FIRST = [
		'city'               => 'Харків',
		'phones'             => [ [ 'number' => '+38 (068) 079-39-82' ], [ 'number' => '066 692 79 23' ], [ 'number' => '' ] ],
		'address'            => "вул. Клочківська,<br />\r\n191 Д",
		'note'               => 'Резервний номер',
		'schedule'           => 'цілодобово',
		'postal_code'        => '61145',
		'photo'              => 77,
		'is_round_the_clock' => true,
	];

	/** Only what Contacts has had from the beginning. */
	private const SECOND = [
		'city'        => 'Харків',
		'phones'      => false,
		'address'     => 'просп. Перемоги 53-А',
		'note'        => '',
		'postal_code' => '',
		'photo'       => false,
	];

	private const FIRST_ADDRESS = [
		'@type'           => 'PostalAddress',
		'streetAddress'   => 'вул. Клочківська, 191 Д',
		'addressLocality' => 'Харків',
		'postalCode'      => '61145',
		'addressCountry'  => 'UA',
	];

	private const ROUND_THE_CLOCK = [
		'@type'     => 'OpeningHoursSpecification',
		'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ],
		'opens'     => '00:00',
		'closes'    => '23:59',
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'wp_get_attachment_image_url' )->alias( static fn( int $id ): string => "https://dovira.vet/{$id}.jpg" );
	}

	public function test_a_city_with_one_address_is_described_by_it_without_departments(): void {
		$this->assertSame(
			[
				'@type'                     => self::TYPES,
				'@id'                       => 'https://dovira.vet/#clinic',
				'name'                      => self::BRAND,
				'url'                       => self::URL,
				'logo'                      => self::LOGO,
				'address'                   => self::FIRST_ADDRESS,
				'telephone'                 => [ '+380680793982', '+380666927923' ],
				'image'                     => 'https://dovira.vet/77.jpg',
				'openingHoursSpecification' => self::ROUND_THE_CLOCK,
			],
			Clinic::describe( self::BRAND, self::URL, self::LOGO, [ self::FIRST ] )
		);
	}

	public function test_a_city_with_two_addresses_has_a_department_for_each_and_stands_at_the_first(): void {
		$clinic = Clinic::describe( self::BRAND, self::URL, self::LOGO, [ self::FIRST, self::SECOND ] );

		$this->assertSame( self::FIRST_ADDRESS, $clinic['address'] );
		$this->assertArrayNotHasKey( 'openingHoursSpecification', $clinic );
		$this->assertSame(
			[
				[
					'@type'                     => self::TYPES,
					'name'                      => 'Ветеринарна клініка Довіра, Харків, вул. Клочківська, 191 Д',
					'address'                   => self::FIRST_ADDRESS,
					'telephone'                 => [ '+380680793982', '+380666927923' ],
					'image'                     => 'https://dovira.vet/77.jpg',
					'openingHoursSpecification' => self::ROUND_THE_CLOCK,
				],
				// What staff left empty is not there.
				[
					'@type'   => self::TYPES,
					'name'    => 'Ветеринарна клініка Довіра, Харків, просп. Перемоги 53-А',
					'address' => [
						'@type'           => 'PostalAddress',
						'streetAddress'   => 'просп. Перемоги 53-А',
						'addressLocality' => 'Харків',
						'addressCountry'  => 'UA',
					],
				],
			],
			$clinic['department']
		);
	}

	public function test_a_city_without_an_address_and_a_brand_without_a_logo_say_nothing_of_them(): void {
		$this->assertNull( Clinic::describe( self::BRAND, self::URL, self::LOGO, [] ) );
		$this->assertArrayNotHasKey( 'logo', (array) Clinic::describe( self::BRAND, self::URL, null, [ self::SECOND ] ) );
	}
}
