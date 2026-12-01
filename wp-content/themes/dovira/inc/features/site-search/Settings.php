<?php

namespace dovira\SiteSearch;

/**
 * Reads the «Settings» options page, whose values are stored per language.
 */
final class Settings {

	/** After the theme's own filter, which gives the language of the page (inc/polylang.php). */
	private const PRIORITY = 20;

	/**
	 * A setting in a language, whatever the language of the request: a REST
	 * request has not that of the page it came from.
	 */
	public static function in( string $lang, string $name ): mixed {
		$language = static fn(): string => $lang;

		add_filter( 'acf/settings/current_language', $language, self::PRIORITY );
		$value = dovira_get_acf_field( $name, 'option' );
		remove_filter( 'acf/settings/current_language', $language, self::PRIORITY );

		return $value;
	}

	/**
	 * A list both languages share is kept in Ukrainian, and the Russian
	 * «Settings» do not offer it. Callback of `acf/prepare_field`.
	 *
	 * @param array<string, mixed>|false $field
	 * @return array<string, mixed>|false
	 */
	public static function only_in_source( array|false $field ): array|false {
		return PriceRows::COPY === acf_get_setting( 'current_language' ) ? false : $field;
	}
}
