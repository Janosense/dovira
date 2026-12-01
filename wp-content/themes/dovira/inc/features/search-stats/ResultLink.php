<?php

namespace dovira\SearchStats;

/**
 * What a found item is, as the browser module reads it from the page and the
 * route accepts it.
 */
final class ResultLink {

	public const PRICE_PAGE = 'price_page';
	public const PRICE = 'price';
	public const SERVICE = 'service';
	public const PAGE = 'page';
	public const POST = 'post';
	public const EMPLOYEE = 'employee';
	public const QUICK_LINK = 'quick_link';

	/** The post type each kind is of; '' for any. */
	public const POST_TYPES = [
		self::PRICE_PAGE => 'service',
		self::PRICE      => 'service',
		self::SERVICE    => 'service',
		self::PAGE       => 'page',
		self::POST       => 'post',
		self::EMPLOYEE   => 'employee',
		self::QUICK_LINK => '',
	];

	/**
	 * The attributes, with a space before them, of an item or of its link.
	 *
	 * @param int $index For a price row, its place in the price list of the service's copy, from 0.
	 */
	public static function attributes( string $kind, int $post_id, int $index = 0 ): string {
		$row = self::PRICE === $kind ? sprintf( ' data-result-row="%d"', $index + 1 ) : '';

		return sprintf( ' data-result-kind="%s" data-result-post="%d"%s', esc_attr( $kind ), $post_id, $row );
	}
}
