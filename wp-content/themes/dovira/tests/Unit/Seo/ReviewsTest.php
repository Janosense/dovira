<?php
/**
 * Tests for dovira\Seo\Reviews.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\Reviews;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Reviews.php';

/**
 * A city's reviews are those of its addresses, newest first, the same on the
 * Russian page as on the Ukrainian one.
 */
final class ReviewsTest extends TestCase {

	/** The Kharkiv rows of the Ukrainian Contacts, as ACF gives them. */
	private const SOURCE = [
		[
			'city'                   => 'Харків',
			'address'                => 'вул. Клочківська,<br />191 Д',
			'google_rating'          => '4.8',
			'google_reviews_count'   => '512',
			'google_reviews_url'     => 'https://maps.app.goo.gl/all',
			'google_review_form_url' => 'https://g.page/r/form',
			'reviews'                => [
				[ 'author' => 'Олена', 'rating' => '5', 'date' => '2026-11-02', 'text' => 'Дякую лікарям!', 'reply' => 'Дякуємо!' ],
				[ 'author' => 'Ігор', 'rating' => '4', 'date' => '2026-12-10', 'text' => '', 'reply' => '' ],
			],
		],
		[
			'city'                   => 'Харків',
			'address'                => 'просп. Перемоги 53-А',
			'google_rating'          => '',
			'google_reviews_count'   => '',
			'google_reviews_url'     => '',
			'google_review_form_url' => '',
			'reviews'                => [
				[ 'author' => 'Марина', 'rating' => '5', 'date' => '2026-11-20', 'text' => 'Все добре', 'reply' => '' ],
				[ 'author' => 'Петро', 'rating' => '3', 'date' => '2026-11-02', 'text' => 'Довго чекали', 'reply' => 'Вибачте' ],
			],
		],
	];

	/** The same places in the Russian Contacts, where the reviews are not kept. */
	private const SHOWN_RU = [
		[ 'city' => 'Харьков', 'address' => 'ул. Клочковская, 191 Д', 'reviews' => false ],
		[ 'city' => 'Харьков', 'address' => 'просп. Победы 53-А', 'reviews' => false ],
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
	}

	public function test_the_reviews_of_a_city_are_those_of_its_addresses_newest_first(): void {
		$reviews = Reviews::from( self::SOURCE, self::SOURCE );

		$this->assertSame(
			[
				[ 'Ігор', '2026-12-10', 'вул. Клочківська, 191 Д' ],
				[ 'Марина', '2026-11-20', 'просп. Перемоги 53-А' ],
				// The same day: the order they were entered in.
				[ 'Олена', '2026-11-02', 'вул. Клочківська, 191 Д' ],
				[ 'Петро', '2026-11-02', 'просп. Перемоги 53-А' ],
			],
			array_map( static fn( array $r ): array => [ $r['author'], $r['date'], $r['address'] ], $reviews->reviews )
		);
	}

	public function test_a_review_without_a_reply_or_text_is_given_as_such(): void {
		$igor = Reviews::from( self::SOURCE, self::SOURCE )->reviews[0];

		$this->assertSame(
			[ 'author' => 'Ігор', 'rating' => 4, 'date' => '2026-12-10', 'text' => '', 'reply' => '', 'address' => 'вул. Клочківська, 191 Д' ],
			$igor
		);
	}

	public function test_each_address_has_its_figures_and_one_without_a_rating_has_none(): void {
		$this->assertSame(
			[
				[ 'address' => 'вул. Клочківська, 191 Д', 'rating' => 4.8, 'count' => 512, 'all_url' => 'https://maps.app.goo.gl/all', 'form_url' => 'https://g.page/r/form' ],
				[ 'address' => 'просп. Перемоги 53-А', 'rating' => null, 'count' => null, 'all_url' => '', 'form_url' => '' ],
			],
			Reviews::from( self::SOURCE, self::SOURCE )->addresses
		);
	}

	public function test_the_russian_page_is_given_the_same_reviews_with_its_addresses_in_russian(): void {
		$uk = Reviews::from( self::SOURCE, self::SOURCE );
		$ru = Reviews::from( self::SOURCE, self::SHOWN_RU );

		$strip = static fn( array $list ): array => array_map( static fn( array $r ): array => array_diff_key( $r, [ 'address' => 0 ] ), $list );
		$this->assertSame( $strip( $uk->reviews ), $strip( $ru->reviews ) );
		$this->assertSame( [ 'ул. Клочковская, 191 Д', 'просп. Победы 53-А' ], array_column( $ru->addresses, 'address' ) );
		$this->assertSame( 'ул. Клочковская, 191 Д', $ru->reviews[2]['address'] );
	}
}
