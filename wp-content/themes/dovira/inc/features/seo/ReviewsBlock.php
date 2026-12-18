<?php

namespace dovira\Seo;

/**
 * What the block «Відгуки» prints for one page of the list: each address's
 * rating, number and Google buttons, the page's reviews and the links to the
 * other pages. The words are Polylang strings.
 */
final class ReviewsBlock {

	/**
	 * @param string $page_url The address of the page that carries the block.
	 */
	public static function html( string $heading, ReviewsPage $page, string $page_url ): string {
		$several = count( $page->all->addresses ) > 1;

		ob_start();
		require __DIR__ . '/blocks/reviews/view.php';

		return (string) ob_get_clean();
	}

	/**
	 * Five stars, the rating's filled, with the rating for a screen reader.
	 */
	public static function stars( float $rating ): string {
		$filled = (int) max( 0, min( 5, round( $rating ) ) );

		return sprintf(
			'<span class="reviews__stars" role="img" aria-label="%s">%s</span>',
			esc_attr( sprintf( dovira_translate_string( 'Rating: %s of 5' ), self::number( $rating ) ) ),
			str_repeat( '★', $filled ) . str_repeat( '☆', 5 - $filled )
		);
	}

	/** A rating as the page's language writes it: 4,8 in Ukrainian. */
	public static function number( float $rating ): string {
		return floor( $rating ) === $rating ? (string) (int) $rating : (string) number_format_i18n( $rating, 1 );
	}

	/** A review's date as the site writes dates, from ACF's `Y-m-d`. */
	public static function date( string $date ): string {
		$parsed = \DateTimeImmutable::createFromFormat( '!Y-m-d', $date );

		return false === $parsed ? $date : $parsed->format( 'd.m.Y' );
	}
}
