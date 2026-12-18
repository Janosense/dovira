<?php

namespace dovira\Seo;

use dovira\SiteSearch\PricePage;
use dovira\SiteSearch\PricePageFields;

/**
 * The price of a price page as a phrase for its Yoast title and description,
 * the way the page itself shows it: «4000 грн», «від 4000 грн» when several
 * rows name it — or nothing (DECISIONS 2026-12-17 — [seo] The price variable
 * of a Yoast title gives the whole price phrase or nothing).
 */
final class PricePhrase {

	/** The variable staff choose in Yoast's editors. */
	public const VARIABLE = 'dovira_price';

	/**
	 * @param object $page A `WP_Post`, or what Yoast passes for a page that has none.
	 */
	public static function of( object $page ): string {
		$id = (int) ( $page->ID ?? 0 );
		if ( $id <= 0 || 'service' !== ( $page->post_type ?? '' ) || PricePageFields::TEMPLATE !== get_page_template_slug( $id ) ) {
			return '';
		}

		$lang  = (string) pll_get_post_language( $id );
		$price = PricePage::of( $id, $lang );

		return self::phrase( $price->priced()['price'] ?? null, $price->has_several(), $lang );
	}

	/**
	 * The words the page prints around its price, in the page's language.
	 *
	 * @param int|float|null $amount  The price the page shows (`PricePage::priced()`), null for none.
	 * @param bool           $several Whether several rows name the page, so the price is the lowest.
	 */
	public static function phrase( int|float|null $amount, bool $several, string $lang ): string {
		if ( null === $amount ) {
			return '';
		}

		$words = [ (string) $amount, pll_translate_string( 'UAH', $lang ) ];
		if ( $several ) {
			array_unshift( $words, pll_translate_string( 'from', $lang ) );
		}

		return implode( ' ', $words );
	}

	/**
	 * Yoast's callback: the variable's name, then the page.
	 *
	 * @param mixed $variable
	 * @param mixed $page
	 */
	public static function replacement( $variable, $page ): string {
		return is_object( $page ) ? self::of( $page ) : '';
	}
}
