<?php
/**
 * Feature seo: what each page says to search engines — home links, the
 * breadcrumb trail and structured data. See docs/features/seo/FEATURE.md.
 */

use dovira\Seo\Breadcrumbs;

// The address of the home page, for every template that links to it.
require_once __DIR__ . '/HomeLink.php';
// The opening hours of a clinic address, for its fields in «Settings» → Contacts and for the markup.
require_once __DIR__ . '/OpeningHours.php';
// The breadcrumb trail of the open page, for the row on the page and for the markup.
require_once __DIR__ . '/Trail.php';
require_once __DIR__ . '/Breadcrumbs.php';

add_filter( 'wpseo_breadcrumb_links', [ Breadcrumbs::class, 'links' ] );
