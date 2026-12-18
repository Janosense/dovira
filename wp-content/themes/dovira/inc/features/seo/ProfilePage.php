<?php

namespace dovira\Seo;

/**
 * Makes Yoast's piece of a staff member's page the profile of that person.
 */
final class ProfilePage {

	/**
	 * The `wpseo_schema_webpage` filter. The type is changed on the piece and
	 * not through `wpseo_schema_webpage_type`, after which Yoast would name
	 * the organisation as what the page is about.
	 *
	 * @param mixed $piece Yoast's `WebPage`.
	 * @return mixed
	 */
	public static function piece( $piece ) {
		if ( ! is_array( $piece ) || ! is_singular( StaffMember::POST_TYPE ) ) {
			return $piece;
		}

		$piece['@type']      = 'ProfilePage';
		$piece['mainEntity'] = [ '@id' => StaffMember::identifier( (int) get_queried_object_id() ) ];

		return $piece;
	}
}
