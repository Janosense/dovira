<?php

namespace dovira\SiteSearch;

use WP_Error;
use WP_REST_Controller;
use WP_REST_Request;
use WP_REST_Response;

/**
 * GET dovira/v1/site-search/suggestions — public, reads only and records
 * nothing: a search is recorded by the browser module of search-stats.
 */
final class SuggestionsController extends WP_REST_Controller {

	/** The longest query a search is recorded with, in letters. */
	public const MAX_LENGTH = 100;

	public function __construct() {
		$this->namespace = 'dovira/v1';
		$this->rest_base = 'site-search';
	}

	public function register_routes(): void {
		register_rest_route( $this->namespace, "/$this->rest_base/suggestions", [
			'methods'             => 'GET',
			'callback'            => [ $this, 'suggest' ],
			'permission_callback' => '__return_true',
		] );
	}

	/**
	 * @return WP_REST_Response|WP_Error 200 with `groups` and `results`, the address of the results page —
	 *                                   null when the query is too short to be searched; 400 before any read.
	 */
	public function suggest( WP_REST_Request $request ): WP_REST_Response|WP_Error {
		$query   = $request->get_param( 'q' );
		$lang    = $request->get_param( 'lang' );
		$outside = $request->get_param( 'outside' );

		if ( ! is_string( $query ) || ! mb_check_encoding( $query, 'UTF-8' ) || mb_strlen( $query ) > self::MAX_LENGTH ) {
			return self::refusal(
				'site_search_invalid_query',
				/* translators: %d: maximum length */
				sprintf( __( 'The query must be a text of at most %d characters.', 'dovira' ), self::MAX_LENGTH )
			);
		}

		if ( ! in_array( $lang, [ PriceRows::SOURCE, PriceRows::COPY ], true ) ) {
			return self::refusal( 'site_search_invalid_language', __( 'The language must be uk or ru.', 'dovira' ) );
		}

		if ( null !== $outside && ( ! is_string( $outside ) || 1 !== preg_match( '/^[1-9]\d{0,9}$/D', $outside ) ) ) {
			return self::refusal( 'site_search_invalid_service', __( 'The service must be an id.', 'dovira' ) );
		}

		$groups = Suggestions::find( $query, $lang, (int) $outside );

		return new WP_REST_Response(
			[
				'groups'  => $groups ?? [],
				'results' => null === $groups ? null : add_query_arg( 's', rawurlencode( $query ), pll_home_url( $lang ) ),
			]
		);
	}

	private static function refusal( string $code, string $message ): WP_Error {
		return new WP_Error( $code, $message, [ 'status' => 400 ] );
	}
}
