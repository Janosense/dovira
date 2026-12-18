<?php
/**
 * Tests for dovira\Seo\ReviewsPage.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\Reviews;
use dovira\Seo\ReviewsPage;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Reviews.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ReviewsPage.php';

/**
 * Each page of the list shows the newest reviews the pages before it did not;
 * there is no page past the last.
 */
final class ReviewsPageTest extends TestCase {

	private Reviews $five;

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );

		$list = [];
		foreach ( [ '2026-12-01', '2026-12-05', '2026-12-03', '2026-12-04', '2026-12-02' ] as $date ) {
			$list[] = [ 'author' => $date, 'rating' => '5', 'date' => $date, 'text' => '', 'reply' => '' ];
		}
		$rows       = [ [ 'city' => 'Харків', 'address' => 'вул. Клочківська', 'reviews' => $list ] ];
		$this->five = Reviews::from( $rows, $rows );
	}

	public function test_a_page_shows_the_newest_reviews_not_shown_before_it(): void {
		$dates = static fn( ?ReviewsPage $page ): array => array_column( (array) $page?->reviews, 'date' );

		$this->assertSame( [ '2026-12-05', '2026-12-04' ], $dates( ReviewsPage::of( $this->five, 2, 1 ) ) );
		$this->assertSame( [ '2026-12-03', '2026-12-02' ], $dates( ReviewsPage::of( $this->five, 2, 2 ) ) );
		$this->assertSame( [ '2026-12-01' ], $dates( ReviewsPage::of( $this->five, 2, 3 ) ) );
		$this->assertSame( 3, ReviewsPage::of( $this->five, 2, 3 )->pages );
	}

	public function test_a_page_past_the_last_is_no_page(): void {
		$this->assertNull( ReviewsPage::of( $this->five, 2, 4 ) );

		// A list with no review is one empty page, and still has no second.
		$none = Reviews::from( [], [] );
		$this->assertSame( [], ReviewsPage::of( $none, 10, 1 )->reviews );
		$this->assertNull( ReviewsPage::of( $none, 10, 2 ) );
	}
}
