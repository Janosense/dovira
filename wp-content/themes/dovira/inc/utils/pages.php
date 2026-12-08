<?php
/**
 * The theme's fixed pages in the language of the request.
 *
 * A page is found by its Ukrainian slug and then through Polylang, so a
 * Russian request gets /ru/uslugi/ for `services` (DECISIONS 2026-09-23
 * "The blog, services and contacts pages are found by their Ukrainian slugs
 * and Polylang translations").
 */

/**
 * The address of the page at the Ukrainian slug in the current language.
 *
 * @param string $slug The path of the Ukrainian page, e.g. `services`.
 *
 * @return string The permalink, or '' when the page, its copy in the current
 *                language or that copy's publication is missing.
 */
function dovira_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );

	if ( ! is_object( $page ) ) {
		return '';
	}

	$id = (int) pll_get_post( (int) $page->ID );

	if ( $id <= 0 || 'publish' !== get_post_status( $id ) ) {
		return '';
	}

	$url = get_permalink( $id );

	return is_string( $url ) ? $url : '';
}
