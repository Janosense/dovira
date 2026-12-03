<?php
/**
 * Tests for dovira\SiteSearch\PricePageFields.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\PricePageFields;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';

/**
 * Which pages a price row may name.
 */
final class PricePageFieldsTest extends TestCase {

	public function test_a_row_names_a_page_on_the_template_in_its_copys_language(): void {
		Functions\when( 'pll_get_post_language' )->alias( static fn( int $id ): string => 160 === $id ? 'ru' : 'uk' );

		$query    = [ 'post_type' => [ 'service' ], 'paged' => 1 ];
		$template = [ [ 'key' => '_wp_page_template', 'value' => 'templates/price-page.php' ] ];

		foreach ( [ 60 => 'uk', 160 => 'ru' ] as $post_id => $lang ) {
			$this->assertSame(
				$query + [ 'meta_query' => $template, 'lang' => $lang ],
				PricePageFields::choice_args( $query, [ 'name' => 'price_page' ], (string) $post_id )
			);
		}
	}
}
