<?php

namespace dovira\SiteSearch;

/**
 * «Записатись» of a price row. The browser module opens the dialog on it and
 * reads the row from its data attributes.
 */
final class BookingButton {

	/** The button of a row in a list of rows. */
	private const ROW_CLASS = 'sub-service__booking';
	private const LABEL = 'Book an appointment';

	/**
	 * The button, or '' when the settings name no form in the page's language.
	 *
	 * @param array{service: string, title: string, price: int|float|string|null, phone: string} $row A row of SiteCity::shown(), or of a tab of a service's price list with its price as the page prints it.
	 * @param string $class What the button is in the place it stands.
	 */
	public static function html( array $row, string $class = self::ROW_CLASS ): string {
		return self::button(
			$class,
			sprintf(
				' data-booking-title="%s" data-booking-service="%s" data-booking-price="%s"',
				esc_attr( $row['title'] ),
				esc_attr( $row['service'] ),
				esc_attr( self::price( $row ) )
			)
		);
	}

	/**
	 * A button that is for no row, or '' under the same rule.
	 *
	 * @param string $class What the button is in the place it stands.
	 */
	public static function without_row( string $class ): string {
		return self::button( $class, '' );
	}

	private static function button( string $class, string $row ): string {
		if ( 0 === BookingForm::available( (string) pll_current_language( 'slug' ) ) ) {
			return '';
		}

		BookingDialog::need();

		return sprintf(
			'<button type="button" class="button button--violet %s" data-booking%s>%s</button>',
			esc_attr( $class ),
			$row,
			esc_html( dovira_translate_string( self::LABEL ) )
		);
	}

	/**
	 * The amount, or the city's phone when the row has no price here.
	 *
	 * @param array{price: int|float|string|null, phone: string} $row
	 */
	private static function price( array $row ): string {
		if ( null === $row['price'] ) {
			return dovira_translate_string( 'Get a price' ) . ': ' . $row['phone'];
		}

		return $row['price'] . ' ' . dovira_translate_string( 'UAH' );
	}
}
