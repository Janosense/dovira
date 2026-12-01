<?php
/**
 * Tests for dovira\SiteSearch\EmptyResults.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\BookingDialog;
use dovira\SiteSearch\EmptyResults;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PopularServices.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SiteCity.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingForm.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingDialog.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/BookingButton.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/ServiceTile.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/EmptyResults.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultLink.php';

/**
 * What a results page offers when it lists nothing.
 */
final class EmptyResultsTest extends TestCase {

	private const CONTACTS = [
		[ 'city' => 'Київ', 'phones' => [ [ 'number' => '+38 (097) 111-22-09' ] ] ],
		[ 'city' => 'Харків', 'phones' => [ [ 'number' => '+38 (068) 079-39-82' ], [ 'number' => '050' ] ] ],
	];

	/** @var array<string, mixed> What each field of the settings holds. */
	private array $settings;

	protected function setUp(): void {
		parent::setUp();

		$this->settings = [
			'booking_form'            => '6',
			'contacts_cities'         => self::CONTACTS,
			'search_popular_services' => [ 20, 10 ],
		];

		Functions\stubEscapeFunctions();
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->alias(
			static fn( string $by, string $slug ): object => (object) [ 'term_id' => 4, 'name' => [ 'kharkiv' => 'Харків', 'kyiv' => 'Київ' ][ $slug ] ]
		);
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'pll_current_language' )->justReturn( 'uk' );
		Functions\when( 'pll_get_post' )->returnArg();
		Functions\when( 'get_post_type' )->justReturn( 'wpcf7_contact_form' );
		Functions\when( 'get_page_template_slug' )->justReturn( '' );
		Functions\when( 'get_permalink' )->alias( static fn( int $id ): string => "https://dovira.vet/p$id/" );
		Functions\when( 'wp_get_attachment_image' )->justReturn( '' );
		Functions\when( 'get_post' )->alias(
			static fn( int $id ): object => (object) [ 'ID' => $id, 'post_title' => "Послуга <$id>", 'post_status' => 'publish' ]
		);
		Functions\when( 'dovira_get_acf_field' )->alias(
			fn( string $name ): mixed => 'prices' === $name ? [ [], [], [] ] : $this->settings[ $name ] ?? null
		);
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

	public function test_it_is_offered_only_when_nothing_is_listed(): void {
		$this->assertStringContainsString( '>Nothing found</h3>', EmptyResults::html( 0, 'uk' ) );
		$this->assertSame( '', EmptyResults::html( 1, 'uk' ) );
	}

	public function test_the_phone_is_the_first_of_this_city(): void {
		$this->assertStringContainsString(
			'<a class="empty-results__phone" href="tel:+380680793982"><small>Харків</small>+38 (068) 079-39-82</a>',
			EmptyResults::html( 0, 'uk' )
		);

		Functions\when( 'get_site_url' )->justReturn( 'https://kyiv.dovira.vet' );
		$this->assertStringContainsString( '<small>Київ</small>+38 (097) 111-22-09</a>', EmptyResults::html( 0, 'uk' ) );

		$this->settings['contacts_cities'] = false;
		$this->assertStringNotContainsString( 'empty-results__phone', EmptyResults::html( 0, 'uk' ) );
	}

	public function test_the_button_is_for_no_row_and_absent_without_a_form(): void {
		$this->assertStringContainsString(
			'<button type="button" class="button button--violet empty-results__booking" data-booking>Book an appointment</button>',
			EmptyResults::html( 0, 'uk' )
		);

		$this->settings['booking_form'] = null;
		$this->assertStringNotContainsString( '<button', EmptyResults::html( 0, 'uk' ) );
	}

	public function test_the_popular_services_are_those_chosen(): void {
		$html = EmptyResults::html( 0, 'uk' );

		$this->assertStringContainsString( '>Popular services:</h3>', $html );
		$this->assertSame( 1, preg_match( '~/p20/".*Services: 3.*Послуга &lt;20&gt;.*/p10/".*Послуга &lt;10&gt;~s', $html ), 'In their order, as tiles.' );

		$this->assertStringNotContainsString( 'data-result', $html, 'Offered, not found.' );

		$this->settings['search_popular_services'] = false;
		$this->assertStringNotContainsString( 'Popular services', EmptyResults::html( 0, 'uk' ) );
	}
}
