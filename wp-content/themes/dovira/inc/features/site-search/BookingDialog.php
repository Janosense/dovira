<?php

namespace dovira\SiteSearch;

/**
 * The screen «BookingDialog»: one native <dialog> with the contact form of the
 * page's language, printed closed in the footer of a page that printed
 * «Записатись». The browser module opens it and puts the row in.
 */
final class BookingDialog {

	private const TITLE = 'Booking an appointment';
	private const THANKS = 'Thank you!';
	private const RECEIVED = 'Your request has been received. The administrator will call you to agree on the time.';
	private const CLOSE = 'Закрити';

	private static bool $needed = false;

	/** Called by whatever prints a button. */
	public static function need(): void {
		self::$needed = true;
	}

	/** The wp_footer callback. */
	public static function print_if_needed(): void {
		if ( ! self::$needed ) {
			return;
		}

		self::$needed = false;
		$form_id      = BookingForm::available( (string) pll_current_language( 'slug' ) );
		?>
<dialog class="booking" aria-labelledby="booking-title" data-booking-dialog>
	<div data-booking-view="form">
		<h2 class="booking__title" id="booking-title"><?= esc_html( dovira_translate_string( self::TITLE ) ); ?></h2>
		<?php self::print_row(); ?>
		<div class="booking__form contacts-form7">
			<?= do_shortcode( '[contact-form-7 id="' . $form_id . '"]' ); ?>
			<div class="contacts-form7__google-disclaimer"><?= dovira_recaptcha_disclaimer(); ?></div>
		</div>
	</div>
	<div class="booking__sent" data-booking-view="sent" hidden>
		<h2 class="booking__title"><?= esc_html( dovira_translate_string( self::THANKS ) ); ?></h2>
		<p class="booking__received"><?= esc_html( dovira_translate_string( self::RECEIVED ) ); ?></p>
		<?php self::print_row(); ?>
		<button type="button" class="button button--black" data-booking-close><?= esc_html( dovira_translate_string( self::CLOSE ) ); ?></button>
	</div>
	<button type="button" class="booking__close" data-booking-close aria-label="<?= esc_attr( dovira_translate_string( self::CLOSE ) ); ?>"><span aria-hidden="true">×</span></button>
</dialog>
		<?php
	}

	/** The row's title, and its amount and currency, hidden by the module when the row has no price. */
	private static function print_row(): void {
		?>
		<div class="booking__row"><span data-booking-row="title"></span><span class="booking__price" data-booking-price><span class="booking__amount" data-booking-row="price"></span> <span class="booking__currency"><?= esc_html( dovira_translate_string( 'UAH' ) ); ?></span></span></div>
		<?php
	}
}
