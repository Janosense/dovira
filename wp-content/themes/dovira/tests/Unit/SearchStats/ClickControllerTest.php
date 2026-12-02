<?php
/**
 * Tests for dovira\SearchStats\ClickController, with Normalizer and ClickRepository running for real.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SearchStats;

use Brain\Monkey\Functions;
use dovira\SearchStats\ClickController;
use dovira\Tests\TestCase;
use dovira\Tests\WpdbDouble;
use PHPUnit\Framework\Attributes\DataProvider;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Schema.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ResultLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/RecordController.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ClickRepository.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/search-stats/ClickController.php';

/**
 * The route's registration, the row a click writes, and every refusal leaving no row.
 */
final class ClickControllerTest extends TestCase {

	private const NOW = '2026-12-01 12:00:00';

	/** Status and type by id; id 0 answers as get_post( 0 ) would with a global post set. */
	private const POSTS = [
		0   => [ 'publish', 'page' ],
		101 => [ 'publish', 'page' ],
		202 => [ 'publish', 'service' ],
		303 => [ 'draft', 'service' ],
		404 => [ 'publish', 'post' ],
		505 => [ 'publish', 'employee' ],
		606 => [ 'publish', 'vacancy' ],
	];

	private const PRICE = [ 'level' => 'site', 'query' => 'кіт', 'kind' => 'price', 'post_id' => 202, 'row' => 4 ];

	private WpdbDouble $wpdb;

	protected function setUp(): void {
		parent::setUp();

		$this->wpdb      = new WpdbDouble( 'wp_' );
		$GLOBALS['wpdb'] = $this->wpdb;

		Functions\stubTranslationFunctions();
		Functions\when( 'is_wp_error' )->alias( static fn ( $thing ): bool => $thing instanceof WP_Error );
		Functions\when( 'wp_is_json_media_type' )->alias( static fn ( string $type ): bool => 'application/json' === $type );
		Functions\when( 'get_post_status' )->alias( static fn ( $id ) => self::POSTS[ $id ][0] ?? false );
		Functions\when( 'get_post_type' )->alias( static fn ( $id ) => self::POSTS[ $id ][1] ?? false );
		Functions\when( 'current_time' )->justReturn( self::NOW );
	}

	protected function tearDown(): void {
		unset( $GLOBALS['wpdb'] );
		parent::tearDown();
	}

	/**
	 * @param array<string, mixed>|string $payload A string is the body as it is.
	 */
	private function record( array|string $payload ): WP_REST_Response|WP_Error {
		$request = new WP_REST_Request( 'POST', '/dovira/v1/search-stats/click' );
		$request->set_header( 'Content-Type', 'application/json' );
		$request->set_body( is_string( $payload ) ? $payload : json_encode( $payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR ) );

		return ( new ClickController() )->record( $request );
	}

	private function assertRefused( WP_REST_Response|WP_Error $response, string $code, int $status ): void {
		$this->assertInstanceOf( WP_Error::class, $response );
		$this->assertSame( $code, $response->get_error_code() );
		$this->assertSame( [ 'status' => $status ], $response->get_error_data() );
	}

	public function test_the_route_is_registered_as_a_public_post(): void {
		$calls = [];
		Functions\when( 'register_rest_route' )->alias(
			function ( ...$args ) use ( &$calls ): bool {
				$calls[] = $args;

				return true;
			}
		);
		$controller = new ClickController();

		$controller->register_routes();

		$this->assertSame(
			[
				[
					'dovira/v1',
					'/search-stats/click',
					[
						'methods'             => 'POST',
						'callback'            => [ $controller, 'record' ],
						'permission_callback' => '__return_true',
					],
				],
			],
			$calls
		);
	}

	/**
	 * @return array<string, array{array<string, mixed>, array<string, mixed>}>
	 */
	public static function clicks(): array {
		$row = [ 'level' => 'site', 'query_text' => 'кіт', 'kind' => 'page', 'post_id' => 101, 'row_position' => null, 'created_at' => self::NOW ];
		$of  = static fn ( string $kind, int $post_id ): array => [
			[ 'level' => 'site', 'query' => 'кіт', 'kind' => $kind, 'post_id' => $post_id ],
			[ 'kind' => $kind, 'post_id' => $post_id ] + $row,
		];

		return [
			'a price with its row'         => [
				[ 'query' => '  Кіт  ' ] + self::PRICE,
				[ 'kind' => 'price', 'post_id' => 202, 'row_position' => 4 ] + $row,
			],
			'a price page'                 => $of( 'price_page', 202 ),
			'a service'                    => $of( 'service', 202 ),
			'a page'                       => $of( 'page', 101 ),
			'an article'                   => $of( 'post', 404 ),
			'a team member'                => $of( 'employee', 505 ),
			'a quick link to anything'     => $of( 'quick_link', 606 ),
			'a tile of the services list'  => [
				[ 'level' => 'services', 'query' => 'кіт', 'kind' => 'service', 'post_id' => 202 ],
				[ 'level' => 'services', 'kind' => 'service', 'post_id' => 202 ] + $row,
			],
			'a row of a price list'        => [
				[ 'level' => 'service' ] + self::PRICE,
				[ 'level' => 'service', 'kind' => 'price', 'post_id' => 202, 'row_position' => 4 ] + $row,
			],
		];
	}

	/**
	 * @param array<string, mixed> $payload
	 * @param array<string, mixed> $row
	 */
	#[DataProvider( 'clicks' )]
	public function test_a_click_is_stored_with_its_query_and_what_was_opened( array $payload, array $row ): void {
		$response = $this->record( $payload + [ 'address' => '127.0.0.1', 'user' => 1 ] );

		$this->assertInstanceOf( WP_REST_Response::class, $response );
		$this->assertSame( 204, $response->get_status() );
		$this->assertNull( $response->get_data() );
		$this->assertCount( 1, $this->wpdb->inserts );
		$this->assertSame( 'wp_dovira_search_clicks', $this->wpdb->inserts[0][0] );
		$this->assertEquals( $row, $this->wpdb->inserts[0][1], 'And nothing else of what was sent.' );
		$this->assertSame( [ '%s', '%s', '%s', '%d', '%d', '%s' ], $this->wpdb->inserts[0][2] );
	}

	/**
	 * @return array<string, array{array<string, mixed>|string, string}>
	 */
	public static function refusals(): array {
		$service = [ 'kind' => 'service', 'post_id' => 202 ] + array_diff_key( self::PRICE, [ 'row' => 0 ] );

		return [
			'not a JSON object'             => [ '"кіт"', 'search_stats_not_json' ],
			'level unknown'                 => [ [ 'level' => 'x' ] + self::PRICE, 'search_stats_invalid_level' ],
			'query empty'                   => [ [ 'query' => '  ' ] + self::PRICE, 'search_stats_invalid_query' ],
			'query not a string'            => [ [ 'query' => 12 ] + self::PRICE, 'search_stats_invalid_query' ],
			'query too short for a filter'  => [ [ 'level' => 'service', 'query' => 'кі' ] + self::PRICE, 'search_stats_invalid_query' ],
			'query too long'                => [ [ 'query' => str_repeat( 'а', 101 ) ] + self::PRICE, 'search_stats_invalid_query' ],
			'kind missing'                  => [ array_diff_key( self::PRICE, [ 'kind' => 0 ] ), 'search_stats_invalid_kind' ],
			'kind unknown'                  => [ [ 'kind' => 'vacancy' ] + self::PRICE, 'search_stats_invalid_kind' ],
			'kind not a string'             => [ [ 'kind' => [ 'price' ] ] + self::PRICE, 'search_stats_invalid_kind' ],
			'post missing'                  => [ array_diff_key( $service, [ 'post_id' => 0 ] ), 'search_stats_invalid_post' ],
			'post zero'                     => [ [ 'kind' => 'page', 'post_id' => 0 ] + $service, 'search_stats_invalid_post' ],
			'post not an integer'           => [ [ 'post_id' => '202' ] + $service, 'search_stats_invalid_post' ],
			'post unknown'                  => [ [ 'post_id' => 999 ] + $service, 'search_stats_invalid_post' ],
			'post unpublished'              => [ [ 'post_id' => 303 ] + $service, 'search_stats_invalid_post' ],
			'post of another kind'          => [ [ 'post_id' => 101 ] + $service, 'search_stats_invalid_post' ],
			'a price without its row'       => [ array_diff_key( self::PRICE, [ 'row' => 0 ] ), 'search_stats_invalid_row' ],
			'row zero'                      => [ [ 'row' => 0 ] + self::PRICE, 'search_stats_invalid_row' ],
			'row a string'                  => [ [ 'row' => '4' ] + self::PRICE, 'search_stats_invalid_row' ],
			'row wider than its column'     => [ [ 'row' => 65536 ] + self::PRICE, 'search_stats_invalid_row' ],
			'a row of what is no price'     => [ $service + [ 'row' => 4 ], 'search_stats_invalid_row' ],
		];
	}

	/**
	 * @param array<string, mixed>|string $payload
	 */
	#[DataProvider( 'refusals' )]
	public function test_a_malformed_click_is_refused_before_any_write( array|string $payload, string $code ): void {
		$this->assertRefused( $this->record( $payload ), $code, 400 );
		$this->assertSame( [], $this->wpdb->inserts );
	}

	public function test_a_failed_insert_answers_500(): void {
		$this->wpdb->insert_result = false;

		$this->assertRefused( $this->record( self::PRICE ), 'search_stats_not_recorded', 500 );
	}
}
