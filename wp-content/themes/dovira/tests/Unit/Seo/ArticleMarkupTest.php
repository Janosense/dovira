<?php
/**
 * Tests for dovira\Seo\ArticleMarkup.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\ArticleAuthor;
use dovira\Seo\ArticleMarkup;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/StaffMember.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleAuthorFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleAuthor.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleDates.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleMarkup.php';

/**
 * An article's markup names the author, the publisher and the dates the
 * article shows.
 */
final class ArticleMarkupTest extends TestCase {

	private const CARD = 302;

	/** Yoast's piece of an article by the user who published it. */
	private const YOAST = [
		'@type'         => 'Article',
		'author'        => [ 'name' => 'Форкун Валерія', '@id' => 'https://dovira.vet/#/schema/person/3feb' ],
		'datePublished' => '2026-11-08T13:50:45+00:00',
		'dateModified'  => '2026-11-13T17:28:17+00:00',
	];

	private const PUBLISHER = [
		'@type' => 'Organization',
		'@id'   => 'https://dovira.vet/#organization',
		'name'  => 'Ветеринарна клініка Довіра',
		'url'   => 'https://dovira.vet/',
	];

	/** Published on the 8th, changed on the 13th. */
	private object $article;

	/** @var array<string, mixed> The article's author fields. */
	private array $fields = [];

	protected function setUp(): void {
		parent::setUp();

		$this->article = (object) [
			'ID'            => 1827,
			'post_author'   => 7,
			'post_date'     => '2026-11-08 16:50:45',
			'post_modified' => '2026-11-13 20:28:17',
		];

		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'dovira_get_acf_field' )->alias(
			fn( string $name, int $id ): mixed => self::CARD === $id ? [ 'position' => 'Лікар-хірург', 'photo' => [ 'id' => 303 ] ][ $name ] : ( $this->fields[ $name ] ?? null )
		);
		Functions\when( 'get_post_type' )->justReturn( 'employee' );
		Functions\when( 'get_post_status' )->justReturn( 'publish' );
		Functions\when( 'get_the_title' )->justReturn( 'Должніков Юрій' );
		Functions\when( 'get_permalink' )->justReturn( 'https://dovira.vet/employees/dolzhnikov/' );
		Functions\when( 'get_the_author_meta' )->justReturn( 'Форкун Валерія' );
	}

	public function test_an_article_by_a_staff_member_references_their_page(): void {
		$this->fields = [ 'author_kind' => 'staff', 'author_staff' => self::CARD ];

		$this->assertSame(
			[
				'@type'    => 'Person',
				'@id'      => 'https://dovira.vet/employees/dolzhnikov/#person',
				'name'     => 'Должніков Юрій',
				'url'      => 'https://dovira.vet/employees/dolzhnikov/',
				'jobTitle' => 'Лікар-хірург',
			],
			$this->piece()['author']
		);
		$this->assertFalse( ArticleMarkup::by_user( $this->author() ) );
	}

	public function test_an_article_by_a_typed_author_has_a_person_with_no_page(): void {
		$this->fields = [ 'author_kind' => 'typed', 'author_name' => 'Олена Коваль', 'author_position' => 'Кінолог' ];

		$person = [ '@type' => 'Person', 'name' => 'Олена Коваль', 'jobTitle' => 'Кінолог' ];
		$this->assertSame( $person, $this->piece()['author'] );
		// The page names the same person where Yoast names an author there.
		$this->assertSame( $person, ArticleMarkup::page( [ 'author' => self::YOAST['author'] ], $this->author(), $this->article )['author'] );
	}

	public function test_an_article_with_no_author_chosen_keeps_yoasts_author(): void {
		$this->assertSame( self::YOAST['author'], $this->piece()['author'] );
		$this->assertTrue( ArticleMarkup::by_user( $this->author() ) );
	}

	public function test_the_publisher_is_the_organisation(): void {
		$this->assertSame( self::PUBLISHER, $this->piece()['publisher'] );
	}

	public function test_the_dates_are_the_dates_the_article_shows(): void {
		$this->assertSame( '2026-11-13T17:28:17+00:00', $this->piece()['dateModified'] );

		// Changed the day it was published: the page shows no update.
		$this->article->post_modified = '2026-11-08 20:28:17';
		$this->assertArrayNotHasKey( 'dateModified', $this->piece() );
		$this->assertSame( '2026-11-08T13:50:45+00:00', $this->piece()['datePublished'] );
		$this->assertArrayNotHasKey( 'dateModified', ArticleMarkup::page( [ 'dateModified' => 'x' ], $this->author(), $this->article ) );
	}

	/**
	 * @return array<string, mixed>
	 */
	private function piece(): array {
		return ArticleMarkup::article( self::YOAST, $this->author(), $this->article, self::PUBLISHER );
	}

	private function author(): ArticleAuthor {
		return ArticleAuthor::of( $this->article );
	}
}
