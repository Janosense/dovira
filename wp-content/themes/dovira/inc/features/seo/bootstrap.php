<?php
/**
 * Feature seo: what each page says to search engines — home links, the
 * breadcrumb trail and structured data. See docs/features/seo/FEATURE.md.
 */

use dovira\Seo\ArticleAuthor;
use dovira\Seo\ArticleAuthorFields;
use dovira\Seo\ArticleMarkup;
use dovira\Seo\Breadcrumbs;
use dovira\Seo\ClinicPiece;
use dovira\Seo\ProfilePage;
use dovira\Seo\HomeLink;
use dovira\Seo\PlainText;
use dovira\Seo\PricePhrase;
use dovira\Seo\Reviews;
use dovira\Seo\ReviewsPage;
use dovira\Seo\StaffMemberPiece;
use dovira\SiteSearch\Settings;
use Yoast\WP\SEO\Config\Schema_IDs;

// A title or a field as plain text, for structured data.
require_once __DIR__ . '/PlainText.php';
// The address of the home page, for every template that links to it.
require_once __DIR__ . '/HomeLink.php';
// The opening hours of a clinic address, for its fields in «Settings» → Contacts and for the markup.
require_once __DIR__ . '/OpeningHours.php';
// The breadcrumb trail of the open page, for the row on the page and for the markup.
require_once __DIR__ . '/Trail.php';
require_once __DIR__ . '/Breadcrumbs.php';

add_filter( 'wpseo_breadcrumb_links', [ Breadcrumbs::class, 'links' ] );

// The clinic and the addresses of this site's city.
require_once __DIR__ . '/Clinic.php';

// A staff member as a person, on their page and wherever they are named.
require_once __DIR__ . '/StaffMember.php';
require_once __DIR__ . '/ProfilePage.php';

// An article's author, chosen in its editor.
require_once __DIR__ . '/ArticleAuthorFields.php';
require_once __DIR__ . '/ArticleAuthor.php';
require_once __DIR__ . '/ArticleDates.php';
require_once __DIR__ . '/ArticleMarkup.php';

add_action( 'acf/init', [ ArticleAuthorFields::class, 'register' ] );

add_filter( 'wpseo_schema_webpage', [ ProfilePage::class, 'piece' ] );

add_filter(
	'wpseo_schema_graph_pieces',
	static function ( array $pieces ): array {
		require_once __DIR__ . '/ClinicPiece.php';
		require_once __DIR__ . '/StaffMemberPiece.php';
		array_push( $pieces, new ClinicPiece(), new StaffMemberPiece() );

		return $pieces;
	}
);

// An article's markup names the author, the publisher and the dates the article shows.
add_filter(
	'wpseo_schema_article',
	static function ( $piece, $context ) {
		if ( ! is_array( $piece ) || ! is_singular( 'post' ) ) {
			return $piece;
		}
		$article = get_queried_object();

		return ArticleMarkup::article(
			$piece,
			ArticleAuthor::of( $article ),
			$article,
			[
				'@type' => 'Organization',
				'@id'   => $context->site_url . Schema_IDs::ORGANIZATION_HASH,
				'name'  => PlainText::of( (string) $context->company_name ),
				'url'   => HomeLink::url(),
			]
		);
	},
	10,
	2
);
add_filter(
	'wpseo_schema_webpage',
	static function ( $piece ) {
		if ( ! is_array( $piece ) || ! is_singular( 'post' ) ) {
			return $piece;
		}
		$article = get_queried_object();

		return ArticleMarkup::page( $piece, ArticleAuthor::of( $article ), $article );
	}
);
// Yoast's person of the publishing user only for an article that names them.
add_filter(
	'wpseo_schema_needs_author',
	static fn( $needed ) => $needed && ! ( is_singular( 'post' ) && ! ArticleMarkup::by_user( ArticleAuthor::of( get_queried_object() ) ) )
);

// The price of a price page, for its Yoast title and description.
require_once __DIR__ . '/PricePhrase.php';

add_action(
	'wpseo_register_extra_replacements',
	static function (): void {
		wpseo_register_var_replacement(
			PricePhrase::VARIABLE,
			[ PricePhrase::class, 'replacement' ],
			'advanced',
			'Ціна сторінки ціни так, як її показує сторінка: «4000 грн», «від 4000 грн», або нічого.'
		);
	}
);

// The reviews staff enter for each clinic address, kept in Ukrainian for both languages.
require_once __DIR__ . '/Reviews.php';

foreach ( Reviews::FIELDS as $dovira_reviews_field ) {
	add_filter( 'acf/prepare_field/name=' . $dovira_reviews_field, [ Settings::class, 'only_in_source' ] );
}
require_once __DIR__ . '/ReviewsPage.php';
require_once __DIR__ . '/ReviewsBlock.php';

// The block «Відгуки», in the feature's own directory (the scan of inc/acf.php reads inc/acf/blocks/ only).
add_action(
	'acf/init',
	static function (): void {
		register_block_type( __DIR__ . '/blocks/reviews/block.json' );
		$fields = require __DIR__ . '/blocks/reviews/fields.php';
		acf_add_local_field_group( $fields->build() );
	}
);

// Each page of the reviews is a page of its own: a number past the last is not found,
// and a paged address is its own canonical (WordPress answers any /page/N/ of a page).
add_filter(
	'pre_handle_404',
	static function ( $preempt, $query ) {
		$paged = (int) $query->get( 'paged' );
		if ( $preempt || $paged <= 1 || ! $query->is_page() ) {
			return $preempt;
		}
		$page     = $query->get_queried_object();
		$per_page = ReviewsPage::per_page_in( (string) ( $page->post_content ?? '' ) );
		if ( null === $per_page || null !== ReviewsPage::of( Reviews::of( (string) pll_get_post_language( (int) $page->ID ) ), $per_page, $paged ) ) {
			return $preempt;
		}

		$query->set_404();
		status_header( 404 );
		nocache_headers();

		return true;
	},
	10,
	2
);
add_filter(
	'wpseo_canonical',
	static function ( $canonical ) {
		$paged = (int) get_query_var( 'paged' );
		$page  = get_queried_object();
		if ( $paged <= 1 || ! is_page() || null === ReviewsPage::per_page_in( (string) ( $page->post_content ?? '' ) ) ) {
			return $canonical;
		}

		return ReviewsPage::url( (string) get_permalink( $page ), $paged );
	}
);
