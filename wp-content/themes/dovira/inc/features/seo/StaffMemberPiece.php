<?php

namespace dovira\Seo;

use Yoast\WP\SEO\Config\Schema_IDs;
use Yoast\WP\SEO\Generators\Schema\Abstract_Schema_Piece;

/**
 * The person as a piece of Yoast's graph, on their own page. Loaded only when
 * Yoast asks for the pieces; what it says is decided by `StaffMember`.
 */
final class StaffMemberPiece extends Abstract_Schema_Piece {

	/** @var string */
	public $identifier = 'dovira_staff_member';

	public function is_needed(): bool {
		return is_singular( StaffMember::POST_TYPE );
	}

	/**
	 * @return array<string, mixed>
	 */
	public function generate() {
		// Yoast's organisation, said in full, because Yoast prints its own only with a name and a logo.
		$clinic = [
			'@type' => 'Organization',
			'@id'   => $this->context->site_url . Schema_IDs::ORGANIZATION_HASH,
			'name'  => PlainText::of( (string) $this->context->company_name ),
			'url'   => HomeLink::url(),
		];

		return StaffMember::describe( (int) get_queried_object_id(), $clinic );
	}
}
