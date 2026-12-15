<?php
/**
 * Feature site-search: finds price rows, pages and services for what a
 * visitor types. See docs/features/site-search/FEATURE.md.
 */

use dovira\SiteSearch\BookingDialog;
use dovira\SiteSearch\BookingForm;
use dovira\SiteSearch\PopularServices;
use dovira\SiteSearch\PricePageFields;
use dovira\SiteSearch\QuickLink;
use dovira\SiteSearch\Settings;
use dovira\SiteSearch\Synonyms;

require_once __DIR__ . '/Normalizer.php';
require_once __DIR__ . '/Title.php';
require_once __DIR__ . '/Limits.php';
require_once __DIR__ . '/Settings.php';
require_once __DIR__ . '/Synonyms.php';
require_once __DIR__ . '/Matcher.php';
require_once __DIR__ . '/TitleOrder.php';
require_once __DIR__ . '/PricePageFields.php';
require_once __DIR__ . '/PricePageLink.php';
require_once __DIR__ . '/PriceRow.php';
require_once __DIR__ . '/PriceRows.php';
require_once __DIR__ . '/QuickLink.php';
require_once __DIR__ . '/PopularServices.php';
require_once __DIR__ . '/PriceRowAddress.php';
require_once __DIR__ . '/SiteCity.php';
require_once __DIR__ . '/PriceSearch.php';
require_once __DIR__ . '/StaffSearch.php';
require_once __DIR__ . '/SearchText.php';

// Used by SiteCity. content-mcp loads its own classes only while the MCP
// adapter is active, and the search must not depend on that.
require_once __DIR__ . '/../city-popup/Sites.php';
require_once __DIR__ . '/../price-list/RowPrice.php';

require_once __DIR__ . '/BookingForm.php';
require_once __DIR__ . '/BookingRow.php';
require_once __DIR__ . '/BookingDialog.php';
require_once __DIR__ . '/BookingButton.php';

require_once __DIR__ . '/ServiceTile.php';
require_once __DIR__ . '/EmptyResults.php';

require_once __DIR__ . '/PricePage.php';
require_once __DIR__ . '/Suggestions.php';
require_once __DIR__ . '/SuggestionsController.php';
require_once __DIR__ . '/SuggestionsBox.php';
require_once __DIR__ . '/ElsewhereBox.php';

// The inputs that carry a price row, without an edit of the form in Contact Form 7.
add_filter( 'wpcf7_form_hidden_fields', [ BookingForm::class, 'hidden_fields' ] );
// The closed <dialog>, only on a page that printed «Записатись»; before the footer scripts (20).
add_action( 'wp_footer', [ BookingDialog::class, 'print_if_needed' ] );
// The dictionary, the quick links and the popular services are one list each for both languages.
add_filter( 'acf/prepare_field/name=' . Synonyms::SETTING, [ Settings::class, 'only_in_source' ] );
add_filter( 'acf/prepare_field/name=' . QuickLink::SETTING, [ Settings::class, 'only_in_source' ] );
add_filter( 'acf/prepare_field/name=' . PopularServices::SETTING, [ Settings::class, 'only_in_source' ] );
add_filter( 'acf/fields/post_object/query/name=' . QuickLink::PAGE_FIELD, [ QuickLink::class, 'choice_args' ] );
add_filter( 'acf/fields/relationship/query/name=' . PopularServices::SETTING, [ PopularServices::class, 'choice_args' ] );
// The price page: its own fields, and the pages a price row may name.
add_action( 'acf/init', [ PricePageFields::class, 'register' ] );
add_filter( 'acf/fields/post_object/query/name=' . PricePageFields::ROW_FIELD, [ PricePageFields::class, 'choice_args' ], 10, 3 );
add_filter( 'acf/fields/post_object/result/name=' . PricePageFields::ROW_FIELD, [ PricePageFields::class, 'choice_title' ] );
