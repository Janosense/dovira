<?php

namespace dovira\SiteSearch;

/**
 * The place of the suggestions under a search form of the header, printed
 * closed. The browser module asks the route, fills the list in and opens it;
 * every text it shows is in the data attributes.
 */
final class SuggestionsBox {

	private const ROUTE = 'dovira/v1/site-search/suggestions';

	/** The texts by the name the module reads them under; those of a number of prices by its plural form. */
	private const TEXTS = [
		'price-pages' => 'Service pages',
		'prices'      => 'Prices',
		'services'    => 'Services',
		'all'         => 'All results',
		'from'        => 'from',
		'currency'    => 'UAH',
		'by-phone'    => 'by phone',
		'count-one'   => '%d price for your query',
		'count-few'   => '%d prices for your query (2–4)',
		'count-many'  => '%d prices for your query',
	];

	private const LABEL = 'Suggestions';
	private const NOTHING = 'Nothing found. Call us and we will help';

	private const BOOKING_CLASS = 'suggestions__booking';

	/**
	 * @param string $id The id of the list, one for each form on the page.
	 */
	public static function html( string $id ): string {
		$texts = '';
		foreach ( self::TEXTS as $name => $text ) {
			$texts .= sprintf( ' data-text-%s="%s"', $name, esc_attr( dovira_translate_string( $text ) ) );
		}

		return sprintf(
			'<div class="suggestions" hidden data-suggestions data-endpoint="%s" data-lang="%s" data-shortest="%d"%s>'
			. '<div class="suggestions__list" id="%s" role="listbox" aria-label="%s" data-suggestions-list></div>'
			. '<div class="suggestions__none" role="status" hidden data-suggestions-none><p>%s%s</p>%s</div>'
			. '</div>',
			esc_url( rest_url( self::ROUTE ) ),
			esc_attr( (string) pll_current_language( 'slug' ) ),
			Suggestions::shortest_query(),
			$texts,
			esc_attr( $id ),
			esc_attr( dovira_translate_string( self::LABEL ) ),
			esc_html( dovira_translate_string( self::NOTHING ) ),
			self::phone(),
			BookingButton::without_row( self::BOOKING_CLASS )
		);
	}

	/** The city's phone after the message, '' when the contacts have none. */
	private static function phone(): string {
		$phone = (string) SiteCity::current()?->phone();

		return '' === $phone ? '' : sprintf(
			': <a class="suggestions__phone" href="tel:%s">%s</a>',
			esc_attr( str_replace( [ ' ', '-', '(', ')' ], '', $phone ) ),
			esc_html( $phone )
		);
	}
}
