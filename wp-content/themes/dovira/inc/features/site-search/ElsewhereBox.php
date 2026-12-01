<?php

namespace dovira\SiteSearch;

/**
 * The place, under a service's price list, of what the other services have
 * when its filter finds nothing, printed closed. The browser module asks the
 * route, fills the list in and opens it; every text it shows is in the data
 * attributes.
 */
final class ElsewhereBox {

	private const TEXT = 'This service has nothing for “%s”. Found in other services:';

	/** @param int $post_id The service's copy shown. */
	public static function html( int $post_id ): string {
		return sprintf(
			'<div class="elsewhere" hidden data-elsewhere data-endpoint="%s" data-lang="%s" data-service="%d" data-phone="%s"'
			. ' data-text-found="%s" data-text-currency="%s" data-text-no-price="%s">'
			. '<p class="elsewhere__text" role="status" data-elsewhere-text></p><ul class="elsewhere__list" data-elsewhere-list></ul></div>',
			esc_url( rest_url( SuggestionsBox::ROUTE ) ),
			esc_attr( (string) pll_current_language( 'slug' ) ),
			$post_id,
			esc_attr( (string) SiteCity::current()?->phone() ),
			esc_attr( dovira_translate_string( self::TEXT ) ),
			esc_attr( dovira_translate_string( 'UAH' ) ),
			esc_attr( dovira_translate_string( 'Get a price' ) )
		);
	}
}
