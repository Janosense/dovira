<?php

namespace dovira\ContentMcp;

/**
 * The `dovira` MCP server at `/wp-json/mcp/dovira`, created on
 * `mcp_adapter_init` through the adapter's `create_server()`.
 */
final class Server {

	public const ID = 'dovira';
	public const ROUTE_NAMESPACE = 'mcp';
	public const ROUTE = 'dovira';
	public const VERSION = '0.1.0';

	/**
	 * What the agent is told at `initialize`. The adapter has no instructions
	 * argument: it sends the server description as `instructions`
	 * (docs/API.md → Exposed).
	 */
	public const INSTRUCTIONS = 'Dovira veterinary clinic site (one city install). Call dovira-describe-site first in every conversation: it names the city, the languages, the connected person and whether they may delete, the post types with their ACF fields, the blocks and the taxonomies. To find content, list it with dovira-list-posts (by type, search, language, terms) and open one post with dovira-get-post; to price something, find the row with dovira-find-price-rows; dovira-list-terms lists categories, tags and cities, and dovira-list-media the media library. Price rows are changed, added, deleted and moved only with dovira-change-price-rows, never through dovira-update-post: first find the rows (dovira-find-price-rows, or dovira-get-post for a service\'s whole price list) and use their service ids and row_index values; then send every row change of one request, in one service or several, as the actions of one dovira-change-price-rows call, with every position counted in the lists as they stand before that call; a new row ("add") always carries its Russian title_ru and description_ru, which you write, so the Russian page gets the row too. To edit a post, open it with dovira-get-post and call dovira-update-post with only what changes (in an acf/* block, name only the fields that change; the others stay; a repeater value replaces the whole repeater). What a new post needs comes first: a new category or tag is created with dovira-create-term (dovira-update-term edits one), and an image is uploaded with dovira-upload-media from a public URL (or base64 if you have the file\'s bytes); its returned id is then set in the post (acf.photo, acf.image, a block\'s image field). To create a post, call dovira-create-post in exactly the status the person names (never assume one). A Ukrainian post without a Russian copy gets one with dovira-create-translation, only when the person asks for it: you write the Russian title and every text (ACF text fields, block fields, price-row titles and descriptions); whatever you leave out is carried over in Ukrainian, prices always are; an existing Russian copy is changed with dovira-update-post. A price page («Сторінка ціни») is a page of one priced item: create it with dovira-create-post as a service with "template": "templates/price-page.php", a parent service, and acf {lead, picture}; it takes its price from the price rows that name it, so never write a price on it. If the person wants it in Russian, make its Russian copy with dovira-create-translation. Then name it in its row with dovira-change-price-rows "price_page" (0 clears it) on the Ukrainian service: the Russian row follows with the page\'s Russian copy, and a page that gets its Russian copy later is named in the row once more. Deleting is dovira-trash-post: administrators only, to the WordPress trash, never permanently. Every write is previewed first: call the write tool without "confirmation", show the person the returned diff and warnings, and call it again with the same arguments and the returned confirmation only after they agree. If the person changes anything (another amount, another wording), call without confirmation again for a new preview; a confirmation is valid once, for exactly the previewed change, for 15 minutes. Ukrainian is the source language: a price is changed in the Ukrainian copy and follows into the Russian copy by itself; a post\'s Russian copy changes only when the person agrees to it, passed as "translation" with its own preview.';

	private const TRANSPORT = 'WP\MCP\Transport\HttpTransport';
	private const ERROR_HANDLER = 'WP\MCP\Infrastructure\ErrorHandling\ErrorLogMcpErrorHandler';

	/**
	 * Creates the server on the adapter instance `mcp_adapter_init` passes.
	 *
	 * The transport permission is left null, so the adapter's own gate decides:
	 * a logged-in user with `read` (application password over Basic auth).
	 *
	 * @param object $adapter `WP\MCP\Core\McpAdapter`.
	 */
	public static function register( object $adapter ): void {
		$result = $adapter->create_server(
			self::ID,
			self::ROUTE_NAMESPACE,
			self::ROUTE,
			'Dovira',
			self::INSTRUCTIONS,
			self::VERSION,
			[ self::TRANSPORT ],
			self::ERROR_HANDLER,
			null,
			Catalogue::TOOLS,
			[],
			[],
			null
		);

		if ( is_wp_error( $result ) ) {
			error_log( 'dovira content-mcp: the MCP server was not created: ' . $result->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
	}
}
