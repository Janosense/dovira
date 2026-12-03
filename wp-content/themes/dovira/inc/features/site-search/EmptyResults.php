<?php

namespace dovira\SiteSearch;

/**
 * What a results page that lists nothing offers: «Записатись», this city's
 * phone and the popular services.
 */
final class EmptyResults {

	private const HEADING = 'Nothing found';
	private const TEXT = 'Try another word or call us: the administrator will tell you the price and book an appointment.';
	private const POPULAR = 'Popular services';

	private const BOOKING_CLASS = 'button button--violet empty-results__booking';

	/**
	 * @param int    $count How many results the page lists.
	 * @param string $lang  The language of the page.
	 * @return string '' when it lists any.
	 */
	public static function html( int $count, string $lang ): string {
		if ( $count > 0 ) {
			return '';
		}

		return sprintf(
			'<div class="search-results__holder"><div class="empty-results"><h3 class="heading heading--h5">%s</h3><p class="empty-results__text">%s</p>'
			. '<div class="empty-results__actions">%s%s</div></div></div>%s',
			esc_html( dovira_translate_string( self::HEADING ) ),
			esc_html( dovira_translate_string( self::TEXT ) ),
			BookingButton::without_row( self::BOOKING_CLASS ),
			self::phone(),
			self::popular( $lang )
		);
	}

	/** The city and its first phone, '' when the contacts have none. */
	private static function phone(): string {
		$city  = SiteCity::current();
		$phone = (string) $city?->phone();

		return '' === $phone ? '' : sprintf(
			'<a class="empty-results__phone" href="tel:%s"><small>%s</small>%s</a>',
			esc_attr( (string) preg_replace( '/[^+\d]/', '', $phone ) ),
			esc_html( (string) $city?->name ),
			esc_html( $phone )
		);
	}

	private static function popular( string $lang ): string {
		$services = PopularServices::in( $lang );

		return [] === $services ? '' : sprintf(
			'<div class="search-results__holder"><h3 class="heading heading--h5 search-results__subheading">%s:</h3><ul class="services__list services__list--3">%s</ul></div>',
			esc_html( dovira_translate_string( self::POPULAR ) ),
			implode(
				'',
				array_map(
					static fn( object $service ): string => ServiceTile::html( $service, (string) get_permalink( $service->ID ) ),
					$services
				)
			)
		);
	}
}
