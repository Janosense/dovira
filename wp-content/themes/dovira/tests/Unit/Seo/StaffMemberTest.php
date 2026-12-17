<?php
/**
 * Tests for dovira\Seo\StaffMember.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\StaffMember;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/StaffMember.php';

/**
 * A staff member is described from their card alone, under one identifier per
 * page, and what the card leaves empty is absent.
 */
final class StaffMemberTest extends TestCase {

	private const CARD   = 302;
	private const COPY   = 1932;
	private const CLINIC = [ '@type' => 'Organization', 'name' => 'Ветеринарна клініка Довіра' ];

	private const PAGES = [
		self::CARD => 'https://dovira.vet/employees/dolzhnikov/',
		self::COPY => 'https://dovira.vet/ru/employees/dolzhnikov/',
	];

	/** @var array<string, mixed> The card's fields, as ACF gives them. */
	private array $card = [
		'photo'        => [ 'id' => 303 ],
		'position'     => 'Лікар-хірург',
		'title'        => 'Практикуючий спеціаліст з 2016 року ',
		'social_links' => [
			'facebook'  => 'https://www.facebook.com/yura',
			'instagram' => '',
			'linkedin'  => 'https://www.linkedin.com/in/yura',
		],
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => self::PAGES[ $id ] );
		Functions\when( 'get_the_title' )->justReturn( 'Должніков Юрій' );
		Functions\when( 'dovira_get_acf_field' )->alias( fn( string $name, int $id ): mixed => $this->card[ $name ] ?? null );
		Functions\when( 'wp_get_attachment_image_url' )->alias( static fn( int $id ): string => "https://dovira.vet/{$id}.jpg" );
	}

	public function test_the_identifier_is_the_address_of_the_page_in_its_language(): void {
		$this->assertSame( 'https://dovira.vet/employees/dolzhnikov/#person', StaffMember::identifier( self::CARD ) );
		$this->assertSame( 'https://dovira.vet/ru/employees/dolzhnikov/#person', StaffMember::identifier( self::COPY ) );
	}

	public function test_a_filled_card_describes_the_person(): void {
		$this->assertSame(
			[
				'@type'       => 'Person',
				'@id'         => 'https://dovira.vet/employees/dolzhnikov/#person',
				'name'        => 'Должніков Юрій',
				'url'         => 'https://dovira.vet/employees/dolzhnikov/',
				'image'       => 'https://dovira.vet/303.jpg',
				'jobTitle'    => 'Лікар-хірург',
				'description' => 'Практикуючий спеціаліст з 2016 року',
				'sameAs'      => [ 'https://www.facebook.com/yura', 'https://www.linkedin.com/in/yura' ],
				'worksFor'    => self::CLINIC,
			],
			StaffMember::describe( self::CARD, self::CLINIC )
		);
	}

	public function test_what_the_card_leaves_empty_is_absent(): void {
		$this->card = [
			'photo'        => false,
			// Many cards hold a space here.
			'position'     => ' ',
			'title'        => '',
			'social_links' => [ 'facebook' => '', 'instagram' => '', 'linkedin' => '' ],
		];

		$this->assertSame( [ '@type', '@id', 'name', 'url', 'worksFor' ], array_keys( StaffMember::describe( self::CARD, self::CLINIC ) ) );
	}
}
