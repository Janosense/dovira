<?php
/**
 * Tests for dovira\PageCache\Answer.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PageCache;

use dovira\PageCache\Answer;
use dovira\PageCache\Store;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Rule.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Store.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Answer.php';

/**
 * A good copy is answered before WordPress loads; anything else is built.
 */
final class AnswerTest extends TestCase {

	private const NOW = 1765462000;
	private const KEY = 'dovira.vet/services/';
	private const PAGE = "<!DOCTYPE html>\n<html lang=\"uk\"><body><h1>Послуги</h1></body></html>\n<!-- копія від 2026-12-11 14:05:09 -->";
	private const HEADERS = [ 'Content-Type: text/html; charset=UTF-8', 'Link: <https://dovira.vet/wp-json/>; rel="https://api.w.org/"' ];
	private const SERVER = [
		'HTTP_HOST'      => 'dovira.vet',
		'REQUEST_METHOD' => 'GET',
		'REQUEST_URI'    => '/services/',
	];

	private string $dir;
	private string $manifest;
	private Store $store;
	private Answer $answer;

	protected function setUp(): void {
		parent::setUp();

		$this->dir = sys_get_temp_dir() . '/dovira-page-cache-' . bin2hex( random_bytes( 6 ) );
		mkdir( $this->dir, 0755 );
		$this->manifest = $this->dir . '/manifest.json';
		file_put_contents( $this->manifest, '{"source/scripts/app.js":{"file":"assets/app-1a2b.js"}}' );
		$this->store = new Store( $this->dir . '/pages' );
		$this->answer = new Answer( $this->store, $this->manifest );
	}

	protected function tearDown(): void {
		foreach ( [ $this->dir . '/pages', $this->dir ] as $dir ) {
			if ( is_dir( $dir ) ) {
				array_map( 'unlink', array_filter( glob( $dir . '/{,.}[!.]*', GLOB_BRACE ) ?: [], 'is_file' ) );
				rmdir( $dir );
			}
		}
		parent::tearDown();
	}

	private function keep( string $mark = '', int $expires = self::NOW + 3600 ): void {
		$this->store->write( self::KEY, self::PAGE, self::HEADERS, '' === $mark ? (string) md5_file( $this->manifest ) : $mark, $expires );
	}

	/**
	 * @param array<string, string> $server
	 * @param list<string>          $cookies
	 * @return array{page: string, headers: list<string>}|null
	 */
	private function ask( array $server = [], array $cookies = [ 'pll_language' ] ): ?array {
		return $this->answer->for_request( $server + self::SERVER, $cookies, self::NOW );
	}

	public function test_a_good_copy_is_answered_to_a_visitor_who_is_not_signed_in_and_to_nobody_else(): void {
		$this->keep();

		$this->assertSame( [ 'page' => self::PAGE, 'headers' => self::HEADERS ], $this->ask() );
		$this->assertSame( self::PAGE, $this->ask( [ 'HTTP_HOST' => 'Dovira.vet:443', 'REQUEST_URI' => '/services/?utm_source=test' ] )['page'] ?? null );
		$this->assertNull( $this->ask( cookies: [ 'pll_language', 'wordpress_logged_in_0a1b2c' ] ) );
		$this->assertNull( $this->ask( [ 'REQUEST_METHOD' => 'POST' ] ) );
		$this->assertNull( $this->ask( [ 'REQUEST_URI' => '/services/?page=2' ] ) );
		$this->assertNull( $this->ask( [ 'HTTP_HOST' => 'kyiv.dovira.vet' ] ) );
	}

	public function test_a_copy_of_another_build_is_never_answered(): void {
		$this->keep( 'a-mark-of-another-build' );

		$this->assertNull( $this->ask() );
	}

	public function test_a_copy_past_its_moment_is_not_answered(): void {
		$this->keep( expires: self::NOW );
		$this->assertNull( $this->ask() );

		$this->keep( expires: self::NOW + 1 );
		$this->assertNotNull( $this->ask() );
	}

	public function test_an_unreadable_copy_or_build_mark_gives_no_answer(): void {
		$this->keep();
		file_put_contents( $this->dir . '/pages/' . md5( self::KEY ) . '.html', '{"mark":' );
		$this->assertNull( $this->ask() );

		$this->keep();
		unlink( $this->manifest );
		$this->assertNull( $this->ask() );
	}

	public function test_an_address_differing_only_by_a_kept_ignored_name_gets_the_copy(): void {
		$this->keep();
		$this->store->keep_ignored( [ 'ref' ] );

		$this->assertSame( self::PAGE, $this->ask( [ 'REQUEST_URI' => '/services/?ref=x' ] )['page'] ?? null );
		$this->assertNull( $this->ask( [ 'REQUEST_URI' => '/services/?utm_source=test' ] ) );
	}
}
