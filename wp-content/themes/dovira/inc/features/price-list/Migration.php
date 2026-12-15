<?php

namespace dovira\PriceList;

use dovira\CityPopup\Sites;

/**
 * The migration of this install's stored price rows to one price: every
 * service with rows, in every status (the trash included, so a restored
 * service brings back no old row), planned with its Russian copy. Planning
 * reads only; an install without a `service-city` term of its own city is
 * refused.
 *
 * @phpstan-type Entry array{service: object, copy: object|null, plan: ServicePlan}
 */
final class Migration {

	/**
	 * @return list<Entry>|\WP_Error
	 */
	public static function plan() {
		$city = ( new Sites( (string) get_site_url() ) )->city();
		$term = get_term_by( 'slug', $city, 'service-city' );
		if ( ! is_object( $term ) || ! isset( $term->term_id ) ) {
			return new \WP_Error(
				'dovira_price_list_no_city',
				sprintf( 'This install has no "service-city" term with the slug "%s", so it cannot tell which rows it shows. Nothing was changed.', $city )
			);
		}
		$term_id = (int) $term->term_id;

		$services = get_posts(
			[
				'post_type'        => 'service',
				'post_status'      => array_values( array_diff( array_keys( get_post_stati() ), [ 'auto-draft', 'inherit' ] ) ),
				'numberposts'      => -1,
				'orderby'          => [ 'menu_order' => 'ASC', 'title' => 'ASC' ],
				'lang'             => '',
				'suppress_filters' => false,
			]
		);

		$entries = [];
		foreach ( $services as $service ) {
			$id = (int) $service->ID;
			if ( 'ru' === pll_get_post_language( $id, 'slug' ) ) {
				if ( (int) pll_get_post( $id, 'uk' ) > 0 ) {
					continue; // Planned with its Ukrainian copy.
				}
				$rows = self::rows( $id );
				if ( [] !== $rows ) {
					$entries[] = [
						'service' => $service,
						'copy'    => null,
						'plan'    => ServicePlan::of( null, $rows, $term_id ),
					];
				}
				continue;
			}

			$copy_id = (int) pll_get_post( $id, 'ru' );
			$copy    = $copy_id > 0 ? get_post( $copy_id ) : null;
			$copy    = is_object( $copy ) ? $copy : null;
			$uk      = self::rows( $id );
			$ru      = null === $copy ? null : self::rows( $copy_id );
			if ( [] === $uk && [] === ( $ru ?? [] ) ) {
				continue;
			}

			$entries[] = [
				'service' => $service,
				'copy'    => $copy,
				'plan'    => ServicePlan::of( $uk, $ru, $term_id ),
			];
		}

		return $entries;
	}

	/**
	 * A copy's stored rows, formatted, as the service page reads them.
	 *
	 * @return list<array<string, mixed>>
	 */
	private static function rows( int $post_id ): array {
		$rows = get_field( 'prices', $post_id );

		return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [];
	}
}
