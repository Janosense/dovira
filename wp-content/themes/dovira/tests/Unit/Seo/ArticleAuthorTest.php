<?php
/**
 * Tests for dovira\Seo\ArticleAuthor.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Seo;

use Brain\Monkey\Functions;
use dovira\Seo\ArticleAuthor;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/PlainText.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/StaffMember.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleAuthorFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleAuthor.php';

/**
 * An article names the author chosen for it, and the user who published it
 * when the choice names nobody; only a published staff card is a page, and
 * only it is a link in the author block.
 */
final class ArticleAuthorTest extends TestCase {

	private const ARTICLE = 1827;
	private const CARD    = 302;
	private const USER    = 7;

	/** @var array<int, array<string, mixed>> The fields of each post, as ACF gives them. */
	private array $fields = [];

	/** @var array<int, array{string, string}> The type and status of each post. */
	private array $posts = [
		self::CARD => [ 'employee', 'publish' ],
		1827       => [ 'post', 'publish' ],
	];

	protected function setUp(): void {
		parent::setUp();

		$this->fields[ self::CARD ] = [
			'photo'    => [ 'id' => 303 ],
			'position' => 'Лікар-хірург',
		];

		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'dovira_get_acf_field' )->alias( fn( string $name, int $id ): mixed => $this->fields[ $id ][ $name ] ?? null );
		Functions\when( 'get_post_type' )->alias( fn( int $id ): string => $this->posts[ $id ][0] ?? '' );
		Functions\when( 'get_post_status' )->alias( fn( int $id ): string => $this->posts[ $id ][1] ?? '' );
		Functions\when( 'get_the_title' )->justReturn( 'Должніков Юрій Юрійович' );
		Functions\when( 'get_permalink' )->justReturn( 'https://dovira.vet/employees/dolzhnikov/' );
		Functions\when( 'get_the_author_meta' )->alias( static fn( string $field, int $user ): string => self::USER === $user ? 'Форкун Валерія' : '' );
	}

	/**
	 * @param array<string, mixed> $fields
	 */
	#[DataProvider( 'nobody' )]
	public function test_with_no_author_named_it_is_the_user_who_published_it( array $fields ): void {
		$this->fields[ self::ARTICLE ] = $fields;

		$author = $this->author();

		$this->assertSame( [ 'Форкун Валерія', '', 0, null ], [ $author->name, $author->position, $author->photo, $author->url ] );
	}

	/**
	 * @return array<string, array{array<string, mixed>}>
	 */
	public static function nobody(): array {
		return [
			'nothing chosen'           => [ [] ],
			'the publishing user'      => [ [ 'author_kind' => 'user' ] ],
			'a staff member not named' => [ [ 'author_kind' => 'staff', 'author_staff' => null ] ],
			'a deleted card'           => [ [ 'author_kind' => 'staff', 'author_staff' => 999 ] ],
			'a name not typed'         => [ [ 'author_kind' => 'typed', 'author_name' => ' ', 'author_position' => 'Лікар' ] ],
		];
	}

	public function test_a_staff_member_has_their_name_position_photo_and_page(): void {
		$this->fields[ self::ARTICLE ] = [ 'author_kind' => 'staff', 'author_staff' => self::CARD ];

		$author = $this->author();

		$this->assertSame(
			[ 'Должніков Юрій Юрійович', 'Лікар-хірург', 303, 'https://dovira.vet/employees/dolzhnikov/' ],
			[ $author->name, $author->position, $author->photo, $author->url ]
		);
	}

	public function test_a_staff_member_whose_card_is_not_published_has_no_page(): void {
		$this->fields[ self::ARTICLE ] = [ 'author_kind' => 'staff', 'author_staff' => self::CARD ];
		$this->posts[ self::CARD ][1]  = 'draft';

		$author = $this->author();

		$this->assertSame( 'Должніков Юрій Юрійович', $author->name );
		$this->assertFalse( $author->has_page() );
	}

	public function test_an_author_typed_by_hand_has_no_page(): void {
		$this->fields[ self::ARTICLE ] = [
			'author_kind'     => 'typed',
			'author_name'     => 'Олена Гість',
			'author_position' => 'Кінолог',
			'author_photo'    => 55,
		];

		$author = $this->author();

		$this->assertSame( [ 'Олена Гість', 'Кінолог', 55, null ], [ $author->name, $author->position, $author->photo, $author->url ] );
	}

	public function test_the_block_links_only_an_author_with_a_page(): void {
		Functions\stubEscapeFunctions();
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'wp_get_attachment_image' )->justReturn( '<img>' );

		$this->fields[ self::ARTICLE ] = [ 'author_kind' => 'staff', 'author_staff' => self::CARD ];
		$staff                         = $this->block();
		$this->assertSame( 2, substr_count( $staff, 'href="https://dovira.vet/employees/dolzhnikov/"' ) );
		$this->assertStringContainsString( 'About the doctor', $staff );

		$this->fields[ self::ARTICLE ] = [ 'author_kind' => 'typed', 'author_name' => 'Олена Гість' ];
		$typed                         = $this->block();
		$this->assertStringContainsString( 'Олена Гість', $typed );
		$this->assertStringNotContainsString( 'href=', $typed );
		$this->assertStringNotContainsString( 'About the doctor', $typed );
	}

	private function block(): string {
		$args = [ 'author' => $this->author() ];
		ob_start();
		require dirname( __DIR__, 3 ) . '/template-parts/article-author.php';

		return (string) ob_get_clean();
	}

	private function author(): ArticleAuthor {
		return ArticleAuthor::of( (object) [ 'ID' => self::ARTICLE, 'post_author' => self::USER ] );
	}
}
