<?php
/**
 * Tests for dovira\CityPopup\AdminStrip.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\CityPopup;

use Brain\Monkey\Functions;
use dovira\CityPopup\AdminStrip;
use dovira\CityPopup\Sites;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Pages.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Dialog.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/AdminStrip.php';

/**
 * The admin strip names the city the site URL decides, in Ukrainian, and is
 * hidden from screen readers.
 */
final class AdminStripTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();

		Functions\stubEscapeFunctions();
	}

	/**
	 * @return array<string, array{string, string, string, string}>
	 */
	public static function installs(): array {
		return [
			'Kharkiv' => [ 'https://dovira.vet', 'kharkiv', 'Харків', 'Київ' ],
			'Kyiv'    => [ 'https://kyiv.dovira.vet', 'kyiv', 'Київ', 'Харків' ],
		];
	}

	#[DataProvider( 'installs' )]
	public function test_the_strip_names_the_city_of_the_site_url( string $url, string $city, string $name, string $other ): void {
		ob_start();
		( new AdminStrip( new Sites( $url ) ) )->render();
		$html = (string) ob_get_clean();

		$this->assertStringContainsString( 'class="city-strip city-strip--' . $city . '"', $html );
		$this->assertStringContainsString( 'aria-hidden="true"', $html );
		$this->assertStringContainsString( '<span class="city-strip__name">' . $name . '</span>', $html );
		$this->assertStringNotContainsString( $other, $html );
	}
}
