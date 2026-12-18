<?php
/**
 * Tests for dovira\Seo\ArticleDates.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use dovira\Seo\ArticleDates;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleDates.php';

/**
 * An article shows its update only when it falls on another day.
 */
final class ArticleDatesTest extends TestCase {

	public function test_the_update_is_shown_only_when_it_falls_on_another_day(): void {
		$this->assertNull( ArticleDates::updated( '2026-11-08 16:50:45', '2026-11-08 20:28:17' ) );
		$this->assertSame( '2026-11-13 00:02:37', ArticleDates::updated( '2026-11-08 17:14:46', '2026-11-13 00:02:37' ) );
	}
}
