<?php
/**
 * Tests for dovira\SiteSearch\SuggestionsController (test-critical zone «REST
 * routes under dovira/v1», root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\SuggestionsController;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Limits.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Synonyms.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Matcher.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRowAddress.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SiteCity.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceSearch.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePage.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Suggestions.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SuggestionsController.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/content-mcp/CityPrice.php';

/**
 * The route's registration, its answer, and every refusal reading nothing.
 */
final class SuggestionsControllerTest extends TestCase {

	/** Whether anything was read for the answer. */
	private bool $read = false;

	protected function setUp(): void {
		parent::setUp();

		Functions\stubTranslationFunctions();
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->alias(
			function (): bool {
				$this->read = true;

				return false;
			}
		);
		Functions\when( 'get_posts' )->alias(
			function ( array $args ): array {
				$this->read = true;

				return isset( $args['meta_value'] ) ? [] : [ (object) [ 'ID' => 60, 'post_title' => 'Ендоскопія', 'post_parent' => 0 ] ];
			}
		);
		Functions\when( 'dovira_get_acf_field' )->justReturn( false );
		Functions\when( 'get_page_template_slug' )->justReturn( '' );
		Functions\when( 'pll_get_post' )->justReturn( 0 );
		Functions\when( 'get_permalink' )->justReturn( 'https://dovira.vet/services/endoscopy/' );
		Functions\when( 'pll_home_url' )->alias( static fn( string $lang ): string => 'https://dovira.vet/' . ( 'ru' === $lang ? 'ru/' : '' ) );
		Functions\when( 'add_query_arg' )->alias( static fn( string $key, string $value, string $url ): string => "$url?$key=$value" );
	}

	/**
	 * @param array<string, mixed> $params
	 */
	private function suggest( array $params ): WP_REST_Response|WP_Error {
		$request = new WP_REST_Request( 'GET', '/dovira/v1/site-search/suggestions' );
		$request->set_query_params( $params );

		return ( new SuggestionsController() )->suggest( $request );
	}

	public function test_the_route_is_public_and_only_reads(): void {
		Functions\expect( 'register_rest_route' )->once()->andReturnUsing(
			function ( string $namespace, string $route, array $args ): bool {
				$this->assertSame( 'dovira/v1/site-search/suggestions', $namespace . $route );
				$this->assertSame( [ 'GET', '__return_true' ], [ $args['methods'], $args['permission_callback'] ] );

				return true;
			}
		);

		( new SuggestionsController() )->register_routes();
	}

	public function test_a_query_is_answered_with_the_groups_and_the_results_address(): void {
		$service = [ 'title' => 'Ендоскопія', 'count' => 0, 'url' => 'https://dovira.vet/services/endoscopy/', 'post' => 60 ];

		$this->assertSame(
			[
				'groups'  => [ [ 'name' => 'services', 'items' => [ $service ] ] ],
				'results' => 'https://dovira.vet/?s=%D0%B5%D0%BD%D0%B4%D0%BE%26',
			],
			$this->suggest( [ 'q' => 'ендо&', 'lang' => 'uk' ] )->get_data()
		);
		$this->assertSame(
			[ 'groups' => [], 'results' => 'https://dovira.vet/ru/?s=zzz' ],
			$this->suggest( [ 'q' => 'zzz', 'lang' => 'ru' ] )->get_data(),
			'Searched, and nothing found.'
		);
	}

	public function test_a_short_query_is_answered_with_nothing(): void {
		$this->assertSame( [ 'groups' => [], 'results' => null ], $this->suggest( [ 'q' => 'ст', 'lang' => 'uk' ] )->get_data() );
		$this->assertFalse( $this->read );
	}

	/**
	 * @param array<string, mixed> $params
	 */
	#[DataProvider( 'malformed' )]
	public function test_a_malformed_request_is_refused_and_nothing_is_read( array $params, string $code ): void {
		$refusal = $this->suggest( $params );

		$this->assertInstanceOf( WP_Error::class, $refusal );
		$this->assertSame( [ $code, [ 'status' => 400 ] ], [ $refusal->get_error_code(), $refusal->get_error_data() ] );
		$this->assertFalse( $this->read );
	}

	/**
	 * @return array<string, array{array<string, mixed>, string}>
	 */
	public static function malformed(): array {
		return [
			'no query'         => [ [ 'lang' => 'uk' ], 'site_search_invalid_query' ],
			'a list'           => [ [ 'q' => [ 'стери' ], 'lang' => 'uk' ], 'site_search_invalid_query' ],
			'not UTF-8'        => [ [ 'q' => "\xD1\xD1\xD1\xD1", 'lang' => 'uk' ], 'site_search_invalid_query' ],
			'too long'         => [ [ 'q' => str_repeat( 'с', 101 ), 'lang' => 'uk' ], 'site_search_invalid_query' ],
			'no language'      => [ [ 'q' => 'стери' ], 'site_search_invalid_language' ],
			'another language' => [ [ 'q' => 'стери', 'lang' => 'en' ], 'site_search_invalid_language' ],
			'no service'       => [ [ 'q' => 'стери', 'lang' => 'uk', 'outside' => '0' ], 'site_search_invalid_service' ],
			'not an id'        => [ [ 'q' => 'стери', 'lang' => 'uk', 'outside' => '60 or 1' ], 'site_search_invalid_service' ],
			'several services' => [ [ 'q' => 'стери', 'lang' => 'uk', 'outside' => [ '60' ] ], 'site_search_invalid_service' ],
		];
	}
}
