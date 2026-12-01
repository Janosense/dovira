<?php

namespace dovira\SearchStats;

use WP_Error;
use WP_REST_Controller;
use WP_REST_Request;
use WP_REST_Response;

/**
 * POST dovira/v1/search-stats/click — public, JSON body only, the only writer
 * of the table of clicks. Everything is validated before the one insert, so a
 * refused request leaves no row (DECISIONS "A click on a search result is a
 * row of a second table").
 */
final class ClickController extends WP_REST_Controller {

	/** The width of row_position. */
	private const MAX_ROW = 65535;

	public function __construct() {
		$this->namespace = 'dovira/v1';
		$this->rest_base = 'search-stats';
	}

	/** No 'args', as in RecordController. */
	public function register_routes(): void {
		register_rest_route( $this->namespace, "/$this->rest_base/click", [
			'methods'             => 'POST',
			'callback'            => [ $this, 'record' ],
			'permission_callback' => '__return_true',
		] );
	}

	/**
	 * @return WP_REST_Response|WP_Error 204 with no body; 400 before any write; 500 when the row was not written.
	 */
	public function record( WP_REST_Request $request ): WP_REST_Response|WP_Error {
		$params = $request->get_json_params();

		if ( ! is_array( $params ) ) {
			return RecordController::refusal( 'search_stats_not_json', __( 'The body must be a JSON object.', 'dovira' ) );
		}

		$level = $params['level'] ?? null;

		if ( ! in_array( $level, RecordController::LEVELS, true ) ) {
			return RecordController::refusal( 'search_stats_invalid_level', __( 'The level must be site, services or service.', 'dovira' ) );
		}

		$query = RecordController::query( $level, $params['query'] ?? null );

		if ( is_wp_error( $query ) ) {
			return $query;
		}

		$kind = $params['kind'] ?? null;

		if ( ! is_string( $kind ) || ! isset( ResultLink::POST_TYPES[ $kind ] ) ) {
			return RecordController::refusal( 'search_stats_invalid_kind', __( 'The kind must be one of what a search finds.', 'dovira' ) );
		}

		$post_id = $params['post_id'] ?? null;

		if ( ! self::is_opened( $kind, $post_id ) ) {
			return RecordController::refusal( 'search_stats_invalid_post', __( 'The post must be published and of the kind.', 'dovira' ) );
		}

		$row = $params['row'] ?? null;

		if ( ! self::is_row( $kind, $row, array_key_exists( 'row', $params ) ) ) {
			return RecordController::refusal( 'search_stats_invalid_row', __( 'A price, and nothing else, needs its row, a whole number from one.', 'dovira' ) );
		}

		if ( ! ClickRepository::insert( $level, $query, $kind, $post_id, $row ) ) {
			return new WP_Error( 'search_stats_not_recorded', __( 'The click could not be recorded.', 'dovira' ), [ 'status' => 500 ] );
		}

		return new WP_REST_Response( null, 204 );
	}

	/**
	 * @param mixed $post_id As the JSON body carries it; only an integer passes.
	 */
	private static function is_opened( string $kind, mixed $post_id ): bool {
		// Checked before get_post_status(): get_post( 0 ) falls back to the global post.
		if ( ! is_int( $post_id ) || $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
			return false;
		}

		$type = ResultLink::POST_TYPES[ $kind ];

		return '' === $type || get_post_type( $post_id ) === $type;
	}

	/**
	 * @param mixed $row As the JSON body carries it.
	 */
	private static function is_row( string $kind, mixed $row, bool $is_sent ): bool {
		return ResultLink::PRICE === $kind
			? is_int( $row ) && $row >= 1 && $row <= self::MAX_ROW
			: ! $is_sent;
	}
}
