<?php
/**
 * Feature page-cache: keeps a copy of every public page for visitors who are
 * not signed in, and drops every copy when content changes. See
 * docs/features/page-cache/FEATURE.md.
 */

use dovira\PageCache\Capture;
use dovira\PageCache\Changes;
use dovira\SiteSearch\PriceRows;

require_once __DIR__ . '/Rule.php';
require_once __DIR__ . '/Store.php';
require_once __DIR__ . '/Capture.php';
require_once __DIR__ . '/Changes.php';

// Priority 0: the buffer opens before every other one of the page, so it
// receives the page after their rewrites (dovira-seo's at 2 and 3).
add_action( 'template_redirect', [ Capture::class, 'start' ], 0 );

// Every change of what a page shows drops the copies, once per request.
Changes::register();

// The search's kept lists of price rows go with the copies (site-search is
// loaded before this feature in functions.php).
if ( class_exists( PriceRows::class ) ) {
	add_action( Changes::ACTION, [ PriceRows::class, 'forget' ], 10, 0 );
}
