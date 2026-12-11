<?php
/**
 * Tests for dovira\PageCache\Changes.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PageCache;

use Brain\Monkey\Actions;
use Brain\Monkey\Functions;
use dovira\PageCache\Changes;
use dovira\PageCache\Store;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Store.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Changes.php';

/**
 * Every way what a public page shows can change drops the copies once, at
 * the end of the request; what changes no page drops nothing.
 */
final class ChangesTest extends TestCase {

	private const PUBLIC_TYPES = [
		'post'       => 'post',
		'page'       => 'page',
		'attachment' => 'attachment',
		'employee'   => 'employee',
		'service'    => 'service',
		'vacancy'    => 'vacancy',
	];

	private Store $store;
	private Changes $changes;

	/** @var array<int, \WP_Post> */
	private array $posts = [];

	protected function setUp(): void {
		parent::setUp();

		$this->store = new Store( sys_get_temp_dir() . '/dovira-page-cache-unused' );
		$this->changes = new Changes( $this->store );

		Functions\when( 'get_post_types' )->justReturn( self::PUBLIC_TYPES );
		Functions\when( 'get_post' )->alias( fn( $id ) => $this->posts[ (int) $id ] ?? null );
	}

	private function post( int $id, string $type, string $status = 'publish', int $parent = 0 ): \WP_Post {
		$post = new \WP_Post(
			(object) [
				'ID'          => $id,
				'post_type'   => $type,
				'post_status' => $status,
				'post_parent' => $parent,
			]
		);
		$this->posts[ $id ] = $post;

		return $post;
	}

	private function expect_changed( int $times ): void {
		Actions\expectDone( Changes::ACTION )->times( $times );
		$this->changes->flush();
		$this->changes->flush();
		$this->assertSame( $times, Actions\did( Changes::ACTION ) );
	}

	public function test_a_saved_change_of_content_settings_menus_or_translations_fires_the_action_once_at_the_end(): void {
		$service = $this->post( 10, 'service' );
		$this->changes->on_post( 10, $service );
		$this->changes->on_post_meta( 1, 10, 'prices' );
		$this->changes->on_transition( 'publish', 'future', $this->post( 11, 'post' ) );
		$this->changes->on_transition( 'trash', 'publish', $this->post( 12, 'page', 'trash' ) );
		$this->changes->on_post( 13, $this->post( 13, 'nav_menu_item' ) );
		$this->changes->on_post_id( $this->post( 14, 'attachment', 'inherit' )->ID );
		$this->changes->on_option( 'options_ru_phone' );
		$this->changes->on_option( 'wpseo_titles' );
		$this->changes->on_term_meta( 2, 3, '_pll_strings_translations' );
		$this->changes->mark();

		$this->expect_changed( 1 );
	}

	/**
	 * @return array<string, array{callable(self): void}>
	 */
	public static function single_changes(): array {
		return [
			'a published service saved'                => [ static fn( self $t ) => $t->changes->on_post( 10, $t->post( 10, 'service' ) ) ],
			'a scheduled article published'            => [ static fn( self $t ) => $t->changes->on_transition( 'publish', 'future', $t->post( 10, 'post' ) ) ],
			'a published page unpublished'             => [ static fn( self $t ) => $t->changes->on_transition( 'draft', 'publish', $t->post( 10, 'page', 'draft' ) ) ],
			'a price row written by the connector'     => [ static function ( self $t ): void {
				$t->post( 10, 'service' );
				$t->changes->on_post_meta( 1, 10, 'prices_0_price' );
			} ],
			'the terms of a team member'               => [ static function ( self $t ): void {
				$t->post( 10, 'employee' );
				$t->changes->on_post_id( 10 );
			} ],
			'a picture of the media library'           => [ static function ( self $t ): void {
				$t->post( 10, 'attachment', 'inherit' );
				$t->changes->on_post_id( 10 );
			} ],
			'a contact form edited'                    => [ static fn( self $t ) => $t->changes->on_post( 10, $t->post( 10, 'wpcf7_contact_form' ) ) ],
			'«Settings» in Ukrainian'                  => [ static fn( self $t ) => $t->changes->on_option( 'options_phone' ) ],
			'«Settings» in Russian, by the command'    => [ static fn( self $t ) => $t->changes->on_option( 'options_ru_address' ) ],
			'a menu location'                          => [ static fn( self $t ) => $t->changes->on_option( 'theme_mods_dovira' ) ],
			'the site name'                            => [ static fn( self $t ) => $t->changes->on_option( 'blogname' ) ],
			'a site verification code in Yoast'       => [ static fn( self $t ) => $t->changes->on_option( 'wpseo', [ 'googleverify' => '' ], [ 'googleverify' => 'abc' ] ) ],
			'a string translation'                     => [ static fn( self $t ) => $t->changes->on_term_meta( 1, 2, '_pll_strings_translations' ) ],
			'a hook that only follows a change'        => [ static fn( self $t ) => $t->changes->mark() ],
		];
	}

	/**
	 * @param callable(self): void $change
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'single_changes' )]
	public function test_each_way_of_change_drops_the_copies( callable $change ): void {
		$change( $this );

		$this->expect_changed( 1 );
	}

	public function test_what_changes_no_public_page_drops_nothing(): void {
		$this->changes->on_post( 20, $this->post( 20, 'conversation' ) );
		$this->changes->on_post( 21, $this->post( 21, 'application' ) );
		$this->changes->on_post_meta( 1, 21, 'cv' );
		$this->changes->on_post_id( $this->post( 22, 'attachment', 'inherit', 21 )->ID );
		$this->changes->on_post_id( 21 );
		$this->changes->on_post( 23, $this->post( 23, 'questionary' ) );
		$this->changes->on_post( 24, $this->post( 24, 'revision', 'inherit' ) );
		$this->changes->on_post( 25, $this->post( 25, 'service', 'draft' ) );
		$this->changes->on_transition( 'draft', 'auto-draft', $this->post( 26, 'service', 'draft' ) );
		$this->changes->on_post( 27, $this->post( 27, 'oembed_cache' ) );
		$this->post( 28, 'service' );
		$this->changes->on_post_meta( 2, 28, '_edit_lock' );
		$this->changes->on_post_meta( 3, 28, '_edit_last' );
		$this->changes->on_post_id( 999 );
		$this->changes->on_post( 29, null );
		$this->changes->on_term_meta( 4, 5, 'order' );
		$this->changes->on_option(
			'wpseo',
			[ 'googleverify' => 'abc', 'last_known_no_unindexed' => [ 'wpseo_total_unindexed_posts' => 1796994798 ] ],
			[ 'googleverify' => 'abc', 'last_known_no_unindexed' => [ 'wpseo_total_unindexed_posts' => 1796994889 ] ]
		);
		foreach ( [ 'cron', '_transient_doing_cron', 'gatb_settings', 'gatb_run_log', 'dovira_search_stats_db_version', '_site_transient_update_plugins', 'rewrite_rules' ] as $option ) {
			$this->changes->on_option( $option );
		}

		$this->expect_changed( 0 );
	}

	public function test_the_action_drops_the_copies_and_the_very_end_of_the_request_fires_it(): void {
		$this->changes->hook();

		$this->assertNotFalse( has_action( Changes::ACTION, [ $this->store, 'drop_all' ] ) );
		$this->assertSame( PHP_INT_MAX, has_action( 'shutdown', [ $this->changes, 'flush' ] ) );
		$this->assertSame( 0, has_action( 'wp_ajax_scpo_reset_order', [ $this->changes, 'mark' ] ) );
		$this->assertNotFalse( has_action( 'updated_post_meta', [ $this->changes, 'on_post_meta' ] ) );
	}
}
