<?php

namespace dovira\Seo;

use dovira\SiteSearch\SiteCity;
use Yoast\WP\SEO\Config\Schema_IDs;
use Yoast\WP\SEO\Generators\Schema\Abstract_Schema_Piece;

/**
 * The clinic as a piece of Yoast's graph, on the home page of each language.
 * It stands on Yoast's class, so it is loaded only when Yoast asks for the
 * pieces; what it says is decided by `Clinic`.
 */
final class ClinicPiece extends Abstract_Schema_Piece {

	/** @var string */
	public $identifier = 'dovira_clinic';

	public function is_needed(): bool {
		return is_front_page();
	}

	/**
	 * @return array<string, mixed>|false
	 */
	public function generate() {
		// Yoast describes the logo in its organisation, which it prints only with a name and a logo.
		$logo = 'company' === $this->context->site_represents
			? [ '@id' => $this->context->site_url . Schema_IDs::ORGANIZATION_LOGO_HASH ]
			: null;

		return Clinic::describe(
			(string) $this->context->company_name,
			HomeLink::url(),
			$logo,
			SiteCity::current()->contacts ?? []
		) ?? false;
	}
}
