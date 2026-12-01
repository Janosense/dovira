<?php

namespace dovira\SiteSearch;

/**
 * The Contact Form 7 form «Записатись» opens: the setting `booking_form`,
 * named per language on the «Settings» options page.
 */
final class BookingForm {

	public const SETTING = 'booking_form';

	/** After the theme's own filter, which gives the language of the page (inc/polylang.php). */
	private const PRIORITY = 20;

	/**
	 * The form of a language, 0 when its setting names none.
	 *
	 * The language is set for the read: a submission is a REST request, whose
	 * current language is not that of the page the form was on.
	 */
	public static function in( string $lang ): int {
		$language = static fn(): string => $lang;

		add_filter( 'acf/settings/current_language', $language, self::PRIORITY );
		$form_id = (int) dovira_get_acf_field( self::SETTING, 'option' );
		remove_filter( 'acf/settings/current_language', $language, self::PRIORITY );

		return $form_id;
	}

	/** Whether the form is the one named in any language. */
	public static function is( int $form_id ): bool {
		return $form_id > 0 && in_array( $form_id, [ self::in( PriceRows::SOURCE ), self::in( PriceRows::COPY ) ], true );
	}

	/** The form of a language while it exists, 0 otherwise: without it nothing offers «Записатись». */
	public static function available( string $lang ): int {
		$form_id = self::in( $lang );

		return $form_id > 0 && 'wpcf7_contact_form' === get_post_type( $form_id ) ? $form_id : 0;
	}

	/**
	 * The inputs of the price row, empty, in the form named in a setting; a
	 * button fills them. Callback of `wpcf7_form_hidden_fields`.
	 *
	 * @param array<string, string> $fields
	 * @return array<string, string>
	 */
	public static function hidden_fields( array $fields ): array {
		$form = wpcf7_get_current_contact_form();

		if ( is_object( $form ) && self::is( (int) $form->id() ) ) {
			$fields[ BookingRow::TITLE ]   = '';
			$fields[ BookingRow::SERVICE ] = '';
		}

		return $fields;
	}

	/**
	 * The forms the setting offers. Each is an array of its own: ACF Builder
	 * takes a numeric key of a plain list for a position and stores the label.
	 *
	 * @return list<array<string, string>> The title by the form's id.
	 */
	public static function choices(): array {
		$forms = get_posts(
			[
				'post_type'   => 'wpcf7_contact_form',
				'numberposts' => -1,
			]
		);

		return array_map( static fn( object $form ): array => [ (string) $form->ID => $form->post_title ], $forms );
	}
}
