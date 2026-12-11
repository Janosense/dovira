<?php
/**
 * Tests for dovira\PageCache\Store.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PageCache;

use dovira\PageCache\Store;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Store.php';

/**
 * A copy is kept whole or not at all, in a folder of the test's own.
 */
final class StoreTest extends TestCase {

	private string $dir;

	protected function setUp(): void {
		parent::setUp();
		$this->dir = sys_get_temp_dir() . '/dovira-page-cache-' . bin2hex( random_bytes( 6 ) );
	}

	protected function tearDown(): void {
		if ( is_dir( $this->dir ) ) {
			chmod( $this->dir, 0755 );
			array_map( 'unlink', glob( $this->dir . '/{,.}[!.]*', GLOB_BRACE ) ?: [] );
			rmdir( $this->dir );
		}
		parent::tearDown();
	}

	public function test_a_written_copy_reads_back_whole(): void {
		$store = new Store( $this->dir . '/' );
		$page = "<!DOCTYPE html>\n<html lang=\"uk\"><body>Ціни\n</body></html>\n<!-- копія від 2026-12-11 14:05:09 -->";
		$headers = [ 'Content-Type: text/html; charset=UTF-8', 'Link: <https://dovira.vet/wp-json/>; rel="https://api.w.org/"' ];

		$this->assertTrue( $store->write( 'dovira.vet/services/', $page, $headers, 'mark-1', 1765462000 ) );
		$this->assertSame(
			[
				'page'    => $page,
				'headers' => $headers,
				'mark'    => 'mark-1',
				'expires' => 1765462000,
			],
			$store->read( 'dovira.vet/services/' )
		);
		$this->assertNull( $store->read( 'dovira.vet/ru/services/' ) );
		$this->assertCount( 1, glob( $this->dir . '/*' ) ?: [] );
	}

	public function test_a_copy_written_again_replaces_the_one_there(): void {
		$store = new Store( $this->dir );

		$store->write( 'dovira.vet/', 'old', [], 'mark-1', 1 );
		$this->assertTrue( $store->write( 'dovira.vet/', 'new', [], 'mark-2', 2 ) );

		$this->assertSame( 'new', $store->read( 'dovira.vet/' )['page'] ?? null );
		$this->assertCount( 1, glob( $this->dir . '/*' ) ?: [] );
	}

	public function test_a_copy_that_cannot_be_written_gives_false_and_leaves_no_file(): void {
		mkdir( $this->dir, 0555 );
		$store = new Store( $this->dir );

		$this->assertFalse( $store->write( 'dovira.vet/', '<html></html>', [], 'mark-1', 1 ) );
		$this->assertNull( $store->read( 'dovira.vet/' ) );
		$this->assertSame( [], glob( $this->dir . '/{,.}[!.]*', GLOB_BRACE ) ?: [] );
	}

	public function test_a_folder_that_cannot_be_made_gives_false(): void {
		mkdir( $this->dir, 0755 );
		touch( $this->dir . '/file' );

		$this->assertFalse( ( new Store( $this->dir . '/file/dovira-pages' ) )->write( 'dovira.vet/', '<html></html>', [], 'mark-1', 1 ) );
	}

	public function test_a_copy_that_is_not_whole_reads_as_none(): void {
		mkdir( $this->dir, 0755 );
		$store = new Store( $this->dir );
		$store->write( 'dovira.vet/', '<html></html>', [], 'mark-1', 1 );
		$file = glob( $this->dir . '/*' )[0];

		file_put_contents( $file, '{"mark":"mark-1"' );
		$this->assertNull( $store->read( 'dovira.vet/' ) );

		file_put_contents( $file, '{"mark":"mark-1","headers":[]}' . "\n<html></html>" );
		$this->assertNull( $store->read( 'dovira.vet/' ) );
	}

	public function test_the_ignored_names_read_back_as_they_were_kept(): void {
		$store = new Store( $this->dir );

		$this->assertNull( $store->ignored() );
		$this->assertTrue( $store->keep_ignored( [ 'ref', 'utm_*' ] ) );
		$this->assertSame( [ 'ref', 'utm_*' ], $store->ignored() );
		$this->assertTrue( $store->keep_ignored( [ 'gclid' ] ) );
		$this->assertSame( [ 'gclid' ], ( new Store( $this->dir ) )->ignored() );

		file_put_contents( $this->dir . '/ignored.json', '{"a":1' );
		$this->assertNull( $store->ignored() );
	}

	public function test_a_drop_removes_every_copy_of_its_folder_and_leaves_another_installs(): void {
		$store = new Store( $this->dir . '/kharkiv' );
		$other = new Store( $this->dir . '/kyiv' );
		$store->write( 'dovira.vet/', 'home', [], 'mark-1', 1 );
		$store->write( 'dovira.vet/ru/', 'ru home', [], 'mark-1', 1 );
		$other->write( 'kyiv.dovira.vet/', 'kyiv home', [], 'mark-1', 1 );
		$before = $store->generation();

		$this->assertTrue( $store->drop_all() );

		$this->assertNull( $store->read( 'dovira.vet/' ) );
		$this->assertNull( $store->read( 'dovira.vet/ru/' ) );
		$this->assertSame( 'kyiv home', $other->read( 'kyiv.dovira.vet/' )['page'] ?? null );
		$this->assertNotSame( $before, $store->generation() );
		$this->assertNotSame( '', $store->generation() );

		foreach ( [ 'kharkiv', 'kyiv' ] as $sub ) {
			array_map( 'unlink', glob( $this->dir . '/' . $sub . '/*' ) ?: [] );
			rmdir( $this->dir . '/' . $sub );
		}
	}
}
