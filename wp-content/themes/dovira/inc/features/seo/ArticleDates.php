<?php

namespace dovira\Seo;

/**
 * The dates an article shows (docs/DOMAIN.md → Search engines).
 */
final class ArticleDates {

	/**
	 * The moment of the update an article shows: its last change, when that
	 * falls on another day than the publication; null otherwise.
	 *
	 * @param string $published `post_date`, in the site's zone.
	 * @param string $modified  `post_modified`, in the site's zone.
	 */
	public static function updated( string $published, string $modified ): ?string {
		return substr( $modified, 0, 10 ) > substr( $published, 0, 10 ) ? $modified : null;
	}
}
