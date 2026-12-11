<?php
/**
 * Feature page-cache: answers a good copy of a public page before WordPress
 * loads, and otherwise returns so that WordPress builds the page. See
 * docs/features/page-cache/FEATURE.md.
 *
 * Loaded only by an install's `wp-content/advanced-cache.php` (outside git),
 * which WordPress includes when `wp-config.php` defines `WP_CACHE` as true.
 * The drop-in's whole content:
 *
 *     <?php
 *     $dovira_serve = WP_CONTENT_DIR . '/themes/dovira/inc/features/page-cache/serve.php';
 *     if ( is_readable( $dovira_serve ) ) {
 *         require $dovira_serve;
 *     }
 *
 * Without the two set-up items this file never runs and every page is built.
 */

namespace dovira\PageCache;

require_once __DIR__ . '/Rule.php';
require_once __DIR__ . '/Store.php';
require_once __DIR__ . '/Answer.php';

( static function (): void {
	$copy = ( new Answer(
		new Store( WP_CONTENT_DIR . '/' . Store::FOLDER ),
		dirname( __DIR__, 3 ) . '/assets/.vite/manifest.json'
	) )->for_request( $_SERVER, array_keys( $_COOKIE ), time() );

	if ( null === $copy ) {
		return;
	}

	http_response_code( 200 );
	$sent = [];
	foreach ( $copy['headers'] as $line ) {
		$name = strtolower( trim( (string) strstr( $line, ':', true ) ) );
		header( $line, ! isset( $sent[ $name ] ) );
		$sent[ $name ] = true;
	}
	echo $copy['page']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the page as WordPress built it.
	exit;
} )();
