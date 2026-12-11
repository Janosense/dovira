<?php
/**
 * Tests for dovira\PageCache\Capture.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PageCache;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use dovira\PageCache\Capture;
use dovira\PageCache\Store;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Rule.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Store.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Capture.php';

/**
 * A built page that has a copy is kept as the visitor received it, with the
 * time the copy was made; the visitor's page never changes.
 */
final class CaptureTest extends TestCase {

	private const PAGE = "<!DOCTYPE html>\n<html lang=\"uk\"><body><h1>Послуги</h1></body></html>";
	private const WHOLE = PHP_OUTPUT_HANDLER_START | PHP_OUTPUT_HANDLER_FINAL;
	private const SERVER = [
		'HTTP_HOST'      => 'dovira.vet',
		'REQUEST_METHOD' => 'GET',
		'REQUEST_URI'    => '/services/?utm_source=test',
	];
	private const HEADERS = [
		'Content-Type: text/html; charset=UTF-8',
		'Link: <https://dovira.vet/wp-json/>; rel="https://api.w.org/"',
		'Set-Cookie: pll_language=uk; expires=Sat, 11 Dec 2027 11:19:31 GMT; Max-Age=31536000; path=/; secure; SameSite=Lax',
	];

	private string $dir;
	private string $manifest;
	private Store $store;

	protected function setUp(): void {
		parent::setUp();

		$this->dir = sys_get_temp_dir() . '/dovira-page-cache-' . bin2hex( random_bytes( 6 ) );
		mkdir( $this->dir, 0755 );
		$this->manifest = $this->dir . '/manifest.json';
		file_put_contents( $this->manifest, '{"source/scripts/app.js":{"file":"assets/app-1a2b.js"}}' );
		$this->store = new Store( $this->dir . '/pages' );

		Functions\when( 'is_user_logged_in' )->justReturn( false );
		Functions\when( 'home_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'wp_date' )->justReturn( '2026-12-11 14:05:09' );
	}

	protected function tearDown(): void {
		foreach ( [ $this->dir . '/pages', $this->dir ] as $dir ) {
			if ( is_dir( $dir ) ) {
				chmod( $dir, 0755 );
				array_map( 'unlink', array_filter( glob( $dir . '/{,.}[!.]*', GLOB_BRACE ) ?: [], 'is_file' ) );
				rmdir( $dir );
			}
		}
		parent::tearDown();
	}

	/**
	 * @param list<string>         $headers
	 * @param array<string, mixed> $server
	 */
	private function capture( int $status = 200, array $headers = self::HEADERS, bool $search = false, array $server = self::SERVER, array $cookies = [ 'pll_language' ] ): ?Capture {
		return Capture::for_request(
			$server,
			$cookies,
			$this->store,
			$this->manifest,
			static fn(): array => [ 'status' => $status, 'headers' => $headers, 'search' => $search ]
		);
	}

	public function test_the_kept_copy_is_the_built_page_ending_with_its_time_and_the_visitor_gets_the_page_unchanged(): void {
		$before = time();
		$capture = $this->capture();

		$this->assertNotNull( $capture );
		$this->assertSame( self::PAGE, $capture->finish( self::PAGE, self::WHOLE ) );

		$copy = $this->store->read( 'dovira.vet/services/' );
		$this->assertNotNull( $copy );
		$this->assertSame( self::PAGE . "\n<!-- копія від 2026-12-11 14:05:09 -->", $copy['page'] );
		$this->assertSame( md5_file( $this->manifest ), $copy['mark'] );
		$this->assertGreaterThanOrEqual( $before + DAY_IN_SECONDS, $copy['expires'] );
		$this->assertLessThanOrEqual( time() + DAY_IN_SECONDS, $copy['expires'] );
	}

	public function test_the_cookies_of_the_answer_are_not_kept(): void {
		$this->capture()?->finish( self::PAGE, self::WHOLE );

		$this->assertSame( array_slice( self::HEADERS, 0, 2 ), $this->store->read( 'dovira.vet/services/' )['headers'] ?? null );
	}

	public function test_a_signed_in_visitors_page_is_not_kept(): void {
		Functions\when( 'is_user_logged_in' )->justReturn( true );

		$this->assertNull( $this->capture() );
	}

	public function test_a_page_asked_by_another_host_or_refused_by_the_rule_is_not_kept(): void {
		$this->assertNull( $this->capture( server: [ 'HTTP_HOST' => 'evil.example' ] + self::SERVER ) );
		$this->assertNull( $this->capture( server: [ 'REQUEST_URI' => '/?s=вакцинація' ] + self::SERVER ) );
		$this->assertNotNull( $this->capture( server: [ 'HTTP_HOST' => 'Dovira.vet:443' ] + self::SERVER ) );
	}

	public function test_an_answer_the_rule_refuses_or_a_page_not_whole_is_not_kept(): void {
		$this->capture( status: 404 )?->finish( self::PAGE, self::WHOLE );
		$this->capture( headers: [ 'Content-Type: application/rss+xml; charset=UTF-8' ] )?->finish( self::PAGE, self::WHOLE );
		$this->capture( search: true )?->finish( self::PAGE, self::WHOLE );
		$this->capture()?->finish( self::PAGE, PHP_OUTPUT_HANDLER_FINAL );
		$this->capture()?->finish( self::PAGE, PHP_OUTPUT_HANDLER_START | PHP_OUTPUT_HANDLER_FLUSH );
		$this->capture()?->finish( self::PAGE, self::WHOLE | PHP_OUTPUT_HANDLER_CLEAN );

		$this->assertNull( $this->store->read( 'dovira.vet/services/' ) );
	}

	public function test_a_copy_that_cannot_be_written_leaves_the_page_as_it_was_built(): void {
		mkdir( $this->dir . '/pages', 0555 );

		$this->assertSame( self::PAGE, $this->capture()?->finish( self::PAGE, self::WHOLE ) );
		$this->assertNull( $this->store->read( 'dovira.vet/services/' ) );
	}

	public function test_the_lifetime_is_the_filters_value_and_never_below_a_minute(): void {
		Filters\expectApplied( Capture::LIFETIME_FILTER )->twice()->andReturn( 3600, 5 );

		$this->capture()?->finish( self::PAGE, self::WHOLE );
		$hour = ( $this->store->read( 'dovira.vet/services/' )['expires'] ?? 0 ) - time();
		$this->capture()?->finish( self::PAGE, self::WHOLE );
		$minute = ( $this->store->read( 'dovira.vet/services/' )['expires'] ?? 0 ) - time();

		$this->assertEqualsWithDelta( 3600, $hour, 2 );
		$this->assertEqualsWithDelta( 60, $minute, 2 );
	}

	public function test_the_ignored_query_names_are_the_filters_value(): void {
		Filters\expectApplied( Capture::IGNORED_FILTER )->once()->andReturn( [ 'ref' ] );

		$this->assertNull( $this->capture() );
	}

	public function test_the_ignored_names_the_page_was_keyed_without_are_kept_beside_it(): void {
		Filters\expectApplied( Capture::IGNORED_FILTER )->once()->andReturn( [ 'ref', 'utm_*' ] );

		$this->capture( server: [ 'REQUEST_URI' => '/services/?ref=x' ] + self::SERVER )?->finish( self::PAGE, self::WHOLE );

		$this->assertSame( [ 'ref', 'utm_*' ], $this->store->ignored() );
		$this->assertNotNull( $this->store->read( 'dovira.vet/services/' ) );
	}

	public function test_a_page_whose_build_spans_a_drop_is_not_kept(): void {
		$capture = $this->capture();
		$this->store->drop_all();

		$this->assertSame( self::PAGE, $capture?->finish( self::PAGE, self::WHOLE ) );
		$this->assertNull( $this->store->read( 'dovira.vet/services/' ) );

		$this->capture()?->finish( self::PAGE, self::WHOLE );
		$this->assertNotNull( $this->store->read( 'dovira.vet/services/' ) );
	}
}
