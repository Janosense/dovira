<?php
/**
 * Tests for dovira\Seo\ReviewsBlock — what the block «Відгуки» prints.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\Reviews;
use dovira\Seo\ReviewsBlock;
use dovira\Seo\ReviewsPage;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/Reviews.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ReviewsPage.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ReviewsBlock.php';

/**
 * An address is named only where the city has several, a review without text
 * still shows who rated it, when and how, and a button needs its Google address.
 */
final class ReviewsBlockTest extends TestCase {

	private const KYIV = [
		'city'                   => 'Київ',
		'address'                => 'вул. Юлії Здановської, 58',
		'google_rating'          => '4.9',
		'google_reviews_count'   => '120',
		'google_reviews_url'     => 'https://maps.app.goo.gl/all',
		'google_review_form_url' => '',
		'reviews'                => [
			[ 'author' => 'Оксана', 'rating' => '4', 'date' => '2026-12-10', 'text' => '', 'reply' => '' ],
		],
	];

	protected function setUp(): void {
		parent::setUp();

		Functions\stubEscapeFunctions();
		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'number_format_i18n' )->alias( static fn( float $n, int $d ): string => str_replace( '.', ',', number_format( $n, $d ) ) );
	}

	public function test_a_city_with_one_address_shows_no_address_label(): void {
		$html = $this->html( [ self::KYIV ] );

		$this->assertStringNotContainsString( 'вул. Юлії Здановської', $html );

		$two = $this->html( [ self::KYIV, [ 'city' => 'Київ', 'address' => 'просп. Науки, 1', 'reviews' => false ] ] );
		$this->assertStringContainsString( 'reviews__address-name">вул. Юлії Здановської, 58<', $two );
		$this->assertStringContainsString( 'reviews__item-address">вул. Юлії Здановської, 58<', $two );
	}

	public function test_a_review_without_text_shows_its_author_rating_and_date(): void {
		$html = $this->html( [ self::KYIV ] );

		$this->assertStringContainsString( 'reviews__author">Оксана<', $html );
		$this->assertStringContainsString( 'aria-label="Rating: 4 of 5">★★★★☆<', $html );
		$this->assertStringContainsString( '>10.12.2026</time>', $html );
		$this->assertStringNotContainsString( 'reviews__text', $html );
	}

	public function test_an_address_without_a_google_address_shows_no_button(): void {
		$html = $this->html( [ self::KYIV ] );

		$this->assertStringContainsString( 'All reviews in Google', $html );
		$this->assertStringNotContainsString( 'Leave a review', $html );

		$none = self::KYIV;
		$none['google_reviews_url'] = '';
		$this->assertStringNotContainsString( 'reviews__buttons', $this->html( [ $none ] ) );
	}

	/**
	 * @param list<array<string, mixed>> $rows
	 */
	private function html( array $rows ): string {
		return ReviewsBlock::html( 'Відгуки', ReviewsPage::of( Reviews::from( $rows, $rows ), 10, 1 ), 'https://kyiv.dovira.vet/reviews/' );
	}
}
