<?php

use dovira\TelegramController;
use dovira\QuestionaryController;
use dovira\SearchStats\ClickController;
use dovira\SearchStats\RecordController;
use dovira\SiteSearch\SuggestionsController;

require_once TEMPLATE_DIR . '/inc/rest-api/TelegramController.php';
require_once TEMPLATE_DIR . '/inc/rest-api/QuestionaryController.php';

add_action( 'rest_api_init', function () {
	$telegram = new TelegramController();
	$telegram->register_routes();

	$questionary = new QuestionaryController();
	$questionary->register_routes();

	// Feature search-stats: the classes are required by the feature's bootstrap.php.
	$search_stats = new RecordController();
	$search_stats->register_routes();

	$search_stats_clicks = new ClickController();
	$search_stats_clicks->register_routes();

	// Feature site-search: the class is required by the feature's bootstrap.php.
	$suggestions = new SuggestionsController();
	$suggestions->register_routes();
} );
