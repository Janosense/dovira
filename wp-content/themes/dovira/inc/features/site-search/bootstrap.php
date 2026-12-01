<?php
/**
 * Feature site-search: finds price rows, pages and services for what a
 * visitor types. See docs/features/site-search/FEATURE.md.
 */

use dovira\SiteSearch\BookingDialog;
use dovira\SiteSearch\BookingForm;

require_once __DIR__ . '/Normalizer.php';
require_once __DIR__ . '/Title.php';
require_once __DIR__ . '/Limits.php';
require_once __DIR__ . '/Matcher.php';
require_once __DIR__ . '/PriceRow.php';
require_once __DIR__ . '/PriceRows.php';
require_once __DIR__ . '/PriceSearch.php';

// Used by PriceSearch. content-mcp loads its own classes only while the MCP
// adapter is active, and the search must not depend on that.
require_once __DIR__ . '/../city-popup/Sites.php';
require_once __DIR__ . '/../content-mcp/CityPrice.php';

require_once __DIR__ . '/BookingForm.php';
require_once __DIR__ . '/BookingRow.php';
require_once __DIR__ . '/BookingDialog.php';
require_once __DIR__ . '/BookingButton.php';

// The inputs that carry a price row, without an edit of the form in Contact Form 7.
add_filter( 'wpcf7_form_hidden_fields', [ BookingForm::class, 'hidden_fields' ] );
// The closed <dialog>, only on a page that printed «Записатись»; before the footer scripts (20).
add_action( 'wp_footer', [ BookingDialog::class, 'print_if_needed' ] );
