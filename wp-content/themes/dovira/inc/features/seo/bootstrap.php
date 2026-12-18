<?php
/**
 * Feature seo: what each page says to search engines — home links, the
 * breadcrumb trail and structured data. See docs/features/seo/FEATURE.md.
 */

use dovira\Seo\ArticleAuthorFields;
use dovira\Seo\Breadcrumbs;
use dovira\Seo\ClinicPiece;
use dovira\Seo\ProfilePage;
use dovira\Seo\StaffMemberPiece;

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
