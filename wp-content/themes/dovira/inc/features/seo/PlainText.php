<?php

namespace dovira\Seo;

/**
 * Text as a visitor reads it. WordPress and ACF give a title or a field as
 * HTML, where an apostrophe is an entity and a new line a tag; structured
 * data carries none of that.
 */
final class PlainText {

	public static function of( string $html ): string {
		// A line break is a space between words, written with or without a new line after it.
		$html = (string) preg_replace( '/<br\s*\/?>/i', ' ', $html );
		$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );

		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}
}
