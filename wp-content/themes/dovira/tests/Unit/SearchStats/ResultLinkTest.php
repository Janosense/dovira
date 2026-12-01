<?php
/**
 * Tests for dovira\SearchStats\ResultLink.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SearchStats;

use Brain\Monkey\Functions;
use dovira\SearchStats\ResultLink;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultLink.php';

/**
 * What a found item says of itself on the page.
 */
final class ResultLinkTest extends TestCase {

	public function test_an_item_names_its_kind_and_post_and_a_price_its_row(): void {
		Functions\stubEscapeFunctions();

		$this->assertSame( ' data-result-kind="service" data-result-post="60"', ResultLink::attributes( ResultLink::SERVICE, 60 ) );
		$this->assertSame(
			' data-result-kind="price" data-result-post="60" data-result-row="1"',
			ResultLink::attributes( ResultLink::PRICE, 60, 0 ),
			'The first row is 1, as in its address.'
		);
	}
}
