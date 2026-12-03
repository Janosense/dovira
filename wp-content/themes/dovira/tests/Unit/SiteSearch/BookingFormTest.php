<?php
/**
 * Tests for dovira\SiteSearch\BookingForm.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use dovira\SiteSearch\BookingForm;
use dovira\Tests\TestCase;
use StoutLogic\AcfBuilder\ChoiceFieldBuilder;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingForm.php';

foreach ( [ 'Builder', 'NamedBuilder', 'ParentDelegationBuilder', 'FieldBuilder', 'ChoiceFieldBuilder' ] as $dovira_builder ) {
	require_once dirname( __DIR__, 3 ) . '/vendor/stoutlogic/acf-builder/src/' . $dovira_builder . '.php';
}

/**
 * Which form the settings name.
 */
final class BookingFormTest extends TestCase {

	/**
	 * The settings as ACF answers them: in the language its filter gives at the time.
	 *
	 * @param array<string, mixed> $settings The value of `booking_form`, by language.
	 */
	private function settings( array $settings ): void {
		$lang = '';
		Filters\expectAdded( 'acf/settings/current_language' )->zeroOrMoreTimes()->whenHappen(
			static function ( callable $language ) use ( &$lang ): void {
				$lang = $language();
			}
		);
		Functions\when( 'dovira_get_acf_field' )->alias(
			static function () use ( $settings, &$lang ) {
				return $settings[ $lang ];
			}
		);
	}

	public function test_a_language_has_the_form_named_in_it(): void {
		$this->settings( [ 'uk' => '6', 'ru' => null ] );

		$this->assertSame( 6, BookingForm::in( 'uk' ) );
		$this->assertSame( 0, BookingForm::in( 'ru' ) );
	}

	public function test_the_form_named_in_either_language_is_the_booking_form(): void {
		$this->settings( [ 'uk' => '6', 'ru' => '1692' ] );

		$this->assertTrue( BookingForm::is( 6 ) );
		$this->assertTrue( BookingForm::is( 1692 ) );
		$this->assertFalse( BookingForm::is( 1430 ) );
	}

	public function test_without_a_setting_no_form_is_the_booking_form(): void {
		$this->settings( [ 'uk' => null, 'ru' => '' ] );

		$this->assertFalse( BookingForm::is( 6 ) );
		$this->assertFalse( BookingForm::is( 0 ) );
	}

	public function test_only_the_named_form_carries_the_hidden_fields(): void {
		$this->settings( [ 'uk' => '6', 'ru' => null ] );
		$current = null;
		Functions\when( 'wpcf7_get_current_contact_form' )->alias(
			static function () use ( &$current ): object {
				return new class( $current ) {
					public function __construct( private readonly int $id ) {
					}

					public function id(): int {
						return $this->id;
					}
				};
			}
		);

		$current = 6;
		$this->assertSame(
			[ 'other' => '1', 'price-row' => '', 'price-row-service' => '' ],
			BookingForm::hidden_fields( [ 'other' => '1' ] )
		);

		$current = 1430;
		$this->assertSame( [ 'other' => '1' ], BookingForm::hidden_fields( [ 'other' => '1' ] ) );
	}

	public function test_the_setting_stores_the_id_of_the_chosen_form(): void {
		Functions\when( 'get_posts' )->justReturn(
			[
				(object) [ 'ID' => 1692, 'post_title' => 'Контактна форма RU' ],
				(object) [ 'ID' => 6, 'post_title' => 'Контактна форма' ],
			]
		);

		// Through the builder that makes the field: the keys are what ACF stores.
		$field = ( new ChoiceFieldBuilder( 'booking_form', 'select', [ 'choices' => BookingForm::choices() ] ) )->build();

		$this->assertSame( [ 1692 => 'Контактна форма RU', 6 => 'Контактна форма' ], $field['choices'] );
	}
}
