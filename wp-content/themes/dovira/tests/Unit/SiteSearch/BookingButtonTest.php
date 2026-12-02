<?php
/**
 * Tests for dovira\SiteSearch\BookingButton.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\BookingButton;
use dovira\SiteSearch\BookingDialog;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingForm.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingDialog.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingButton.php';

/**
 * When «Записатись» is offered, and for which row.
 */
final class BookingButtonTest extends TestCase {

	private const ROW = [
		'service' => 'Хірургія "А"',
		'title'   => 'Утворення <5 см',
		'price'   => 4000,
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\stubEscapeFunctions();
		Functions\when( 'pll_current_language' )->justReturn( 'uk' );
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'dovira_get_acf_field' )->justReturn( '6' );
		Functions\when( 'get_post_type' )->justReturn( 'wpcf7_contact_form' );
	}

	protected function tearDown(): void {
		// The button asks for the dialog, which is printed once and forgets it.
		Functions\when( 'do_shortcode' )->justReturn( '' );
		Functions\when( 'dovira_recaptcha_disclaimer' )->justReturn( '' );
		ob_start();
		BookingDialog::print_if_needed();
		ob_end_clean();
		parent::tearDown();
	}

	public function test_a_button_carries_its_row_escaped(): void {
		$html = BookingButton::html( self::ROW );

		$this->assertStringContainsString( ' data-booking data-booking-title="Утворення &lt;5 см"', $html );
		$this->assertStringContainsString( ' data-booking-service="Хірургія &quot;А&quot;"', $html );
		$this->assertStringContainsString( ' data-booking-price="4000 UAH"', $html );

		$this->assertStringContainsString(
			' data-booking-price=""',
			BookingButton::html( [ 'price' => null, 'phone' => '+38 (068) 079-39-82' ] + self::ROW ),
			'Without a price here the dialog repeats no amount and no phone.'
		);
	}

	public function test_a_button_without_a_row_carries_none(): void {
		$this->assertSame(
			'<button type="button" class="button button--violet suggestions__booking" data-booking>Book an appointment</button>',
			BookingButton::without_row( 'button button--violet suggestions__booking' )
		);
	}

	public function test_without_a_form_no_button_is_printed(): void {
		Functions\when( 'dovira_get_acf_field' )->justReturn( null );
		$this->assertSame( '', BookingButton::html( self::ROW ) );
		$this->assertSame( '', BookingButton::without_row( 'suggestions__booking' ) );

		Functions\when( 'dovira_get_acf_field' )->justReturn( '6' );
		Functions\when( 'get_post_type' )->justReturn( false );
		$this->assertSame( '', BookingButton::html( self::ROW ), 'The form was deleted.' );
	}
}
