<?php

namespace dovira\SiteSearch;

/**
 * The services staff chose to offer on a results page that found nothing (the
 * setting `search_popular_services`, one list for both languages).
 */
final class PopularServices {

	public const SETTING = 'search_popular_services';

	/**
	 * The chosen services in their order, each as its copy in the language;
	 * without one published there it is left out.
	 *
	 * @return list<object> The posts.
	 */
	public static function in( string $lang ): array {
		$chosen = Settings::in( PriceRows::SOURCE, self::SETTING );

		$services = [];
		foreach ( is_array( $chosen ) ? $chosen : [] as $id ) {
			$copy    = (int) pll_get_post( (int) $id, $lang );
			$service = $copy > 0 ? get_post( $copy ) : null;

			if ( is_object( $service ) && 'publish' === $service->post_status && ! PricePageLink::is_price_page( $copy ) ) {
				$services[] = $service;
			}
		}

		return $services;
	}

	/**
	 * The query behind the choice: the published Ukrainian services that are
	 * tiles of the results, so neither inside another one nor a price page.
	 *
	 * @param array<string, mixed> $args The query ACF is about to make.
	 * @return array<string, mixed>
	 */
	public static function choice_args( array $args ): array {
		$args['post_status'] = 'publish';
		$args['lang']        = PriceRows::SOURCE;
		$args['post_parent'] = 0;
		$args['meta_query']  = [
			'relation' => 'OR',
			[
				'key'     => '_wp_page_template',
				'compare' => 'NOT EXISTS',
			],
			[
				'key'     => '_wp_page_template',
				'value'   => PricePageFields::TEMPLATE,
				'compare' => '!=',
			],
		];

		return $args;
	}
}
