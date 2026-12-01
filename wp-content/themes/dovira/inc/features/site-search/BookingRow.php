<?php

namespace dovira\SiteSearch;

/**
 * The price row a request was made from, as its hidden fields carry it.
 */
final class BookingRow {

	public const TITLE = 'price-row';
	public const SERVICE = 'price-row-service';

	/**
	 * The row as one plain text, «{title} — {service}».
	 *
	 * @param array<string, mixed> $post The submission as WordPress gives it, slashed.
	 * @return string Empty when no row was named.
	 */
	public static function text( array $post ): string {
		$title   = self::plain( $post[ self::TITLE ] ?? '' );
		$service = self::plain( $post[ self::SERVICE ] ?? '' );

		if ( '' === $title || '' === $service ) {
			return $title;
		}

		return $title . ' — ' . $service;
	}

	private static function plain( mixed $value ): string {
		return is_string( $value ) ? sanitize_text_field( wp_unslash( $value ) ) : '';
	}
}
