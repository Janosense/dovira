<?php
/**
 * Tests for inc/utils/records.php and the record post types: a record's
 * content is never served to a viewer without the right to process records
 * (form-to-record pipelines, a test-critical zone of root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Records;

use Brain\Monkey\Functions;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use WP_Post;

/**
 * The guard refuses a request for a record unless the viewer has the type's
 * `edit_others_posts` capability; the types are registered out of the
 * sitemap and the REST API.
 */
final class RecordAccessTest extends TestCase {

	/** The capability of every record type (`capability_type` conversation). */
	private const STAFF_CAP = 'edit_others_conversations';

	/**
	 * The capabilities the viewer has.
	 *
	 * @var list<string>
	 */
	private array $caps = [];

	protected function setUp(): void {
		parent::setUp();

		// Adds its hooks when it is loaded, so only once Brain\Monkey is set up.
		require_once dirname( __DIR__, 3 ) . '/inc/utils/records.php';

		Functions\when( 'get_post_type_object' )->alias(
			static fn( string $type ) => (object) [
				'name' => $type,
				'cap'  => (object) [
					'edit_others_posts' => in_array( $type, [ 'conversation', 'application', 'questionary' ], true )
						? self::STAFF_CAP
						: 'edit_others_' . $type . 's',
				],
			]
		);
		Functions\when( 'current_user_can' )->alias( fn( string $cap ): bool => in_array( $cap, $this->caps, true ) );
		Functions\when( 'get_query_var' )->justReturn( '' );
		Functions\when( 'is_singular' )->justReturn( false );
	}

	/**
	 * Makes the main query a single page of this post.
	 */
	private function opened( WP_Post $post ): void {
		Functions\when( 'is_singular' )->justReturn( true );
		Functions\when( 'get_queried_object' )->justReturn( $post );
	}

	private static function post( int $id, string $type, int $parent = 0 ): WP_Post {
		return new WP_Post(
			(object) [
				'ID'          => $id,
				'post_type'   => $type,
				'post_parent' => $parent,
			]
		);
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function records(): array {
		return [
			'application' => [ 'application' ],
			'questionary' => [ 'questionary' ],
		];
	}

	#[DataProvider( 'records' )]
	public function test_a_record_page_is_refused_to_a_viewer_without_the_right( string $type ): void {
		$this->caps = [ 'read', 'edit_posts', 'edit_others_posts' ];
		$this->opened( self::post( 10, $type ) );

		$this->assertTrue( dovira_record_request_refused() );
	}

	#[DataProvider( 'records' )]
	public function test_a_record_page_is_served_to_staff_with_the_right( string $type ): void {
		$this->caps = [ 'read', self::STAFF_CAP ];
		$this->opened( self::post( 10, $type ) );

		$this->assertFalse( dovira_record_request_refused() );
	}

	public function test_a_list_of_records_is_refused_to_a_viewer_without_the_right(): void {
		Functions\when( 'get_query_var' )->alias( static fn( string $name ) => 'post_type' === $name ? 'questionary' : '' );

		$this->assertTrue( dovira_record_request_refused() );
	}

	public function test_the_page_of_a_file_attached_to_a_record_is_refused_to_a_viewer_without_the_right(): void {
		Functions\when( 'get_post_type' )->alias( static fn( int $id ) => 10 === $id ? 'application' : false );
		$this->opened( self::post( 20, 'attachment', 10 ) );

		$this->assertTrue( dovira_record_request_refused() );
	}

	public function test_an_ordinary_page_is_never_refused(): void {
		$this->opened( self::post( 30, 'service' ) );

		$this->assertFalse( dovira_record_request_refused() );
	}

	public function test_the_embed_data_of_a_record_is_refused_to_a_viewer_without_the_right(): void {
		$data = [ 'title' => 'A title' ];

		$this->assertFalse( dovira_refuse_record_embed( $data, self::post( 10, 'questionary' ) ) );
		$this->assertSame( $data, dovira_refuse_record_embed( $data, self::post( 30, 'service' ) ) );
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function record_types(): array {
		return [
			'conversation' => [ 'conversation' ],
			'application'  => [ 'application' ],
			'questionary'  => [ 'questionary' ],
		];
	}

	#[DataProvider( 'record_types' )]
	public function test_a_record_type_is_not_public_and_not_in_rest( string $type ): void {
		Functions\when( '__' )->returnArg();

		$registration = require dirname( __DIR__, 3 ) . '/inc/post-types/' . $type . '.php';

		$this->assertSame( $type, $registration['post_type'] );
		$this->assertFalse( $registration['args']['public'] );
		$this->assertFalse( $registration['args']['show_in_rest'] );
	}
}
