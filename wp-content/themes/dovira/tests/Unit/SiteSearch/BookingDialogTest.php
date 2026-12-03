<?php
/**
 * Tests for dovira\SiteSearch\BookingDialog.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\BookingDialog;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingForm.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingDialog.php';

/**
 * On which page the dialog is printed.
 */
final class BookingDialogTest extends TestCase {

	private static function footer(): string {
		ob_start();
		BookingDialog::print_if_needed();

		return (string) ob_get_clean();
	}

	public function test_the_dialog_is_printed_once_and_only_where_a_button_is(): void {
		Functions\stubEscapeFunctions();
		Functions\when( 'pll_current_language' )->justReturn( 'uk' );
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'dovira_get_acf_field' )->justReturn( '6' );
		Functions\when( 'get_post_type' )->justReturn( 'wpcf7_contact_form' );
		Functions\when( 'do_shortcode' )->returnArg();
		Functions\when( 'dovira_recaptcha_disclaimer' )->justReturn( '' );

		$this->assertSame( '', self::footer(), 'No button, no dialog.' );

		// Two buttons of one page.
		BookingDialog::need();
		BookingDialog::need();
		$html = self::footer();

		$this->assertSame( 1, substr_count( $html, '<dialog' ) );
		$this->assertStringContainsString( '[contact-form-7 id="6"]', $html );
		$this->assertSame( '', self::footer(), 'Not a second time.' );
	}
}
