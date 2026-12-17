<?php

namespace dovira\Seo;

/**
 * Gives Yoast's breadcrumb piece the trail the page shows, in place of the
 * chain Yoast works out from the post hierarchy.
 */
final class Breadcrumbs {

	/**
	 * The `wpseo_breadcrumb_links` filter.
	 *
	 * @param mixed $links Yoast's own chain.
	 * @return mixed The page's trail, or the chain as it came for a page without one.
	 */
	public static function links( $links ) {
		$trail = Trail::of_page();
		if ( [] === $trail ) {
			return $links;
		}

		// Yoast prints no list at all when an item lacks the key `url`.
		$links = array_map( static fn( array $item ): array => [ 'text' => $item['name'], 'url' => (string) $item['url'] ], $trail );

		// On a paged address Yoast takes the last item for its own «Page 2»
		// and drops it, so the open page stands there twice.
		if ( is_paged() && count( $links ) > 1 ) {
			$links[] = $links[ count( $links ) - 1 ];
		}

		return $links;
	}
}
