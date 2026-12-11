<?php
/**
 * Tests for dovira\PageCache\Rule.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\PageCache;

use dovira\PageCache\Rule;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/features/page-cache/Rule.php';

/**
 * Which request and which answer have a copy, and under which key.
 */
final class RuleTest extends TestCase {

	private const HOST = 'dovira.vet';

	public function test_only_a_get_of_a_visitor_who_is_not_signed_in_has_a_copy(): void {
		$rule = new Rule();

		$this->assertSame( 'dovira.vet/services/', $rule->key( 'GET', self::HOST, '/services/', '', [ 'pll_language', 'dovira_city' ] ) );
		$this->assertNull( $rule->key( 'POST', self::HOST, '/services/', '', [] ) );
		$this->assertNull( $rule->key( 'HEAD', self::HOST, '/services/', '', [] ) );
		$this->assertNull( $rule->key( 'GET', self::HOST, '/services/', '', [ 'wordpress_logged_in_0a1b2c' ] ) );
		$this->assertNull( $rule->key( 'GET', self::HOST, '/services/', '', [ 'wp-postpass_0a1b2c' ] ) );
		$this->assertNull( $rule->key( 'GET', self::HOST, '/services/', '', [ 'comment_author_0a1b2c' ] ) );
	}

	/**
	 * @return array<string, array{string, string}>
	 */
	public static function addresses_without_a_copy(): array {
		return [
			'search, by its query'        => [ '/', 's=вакцинація' ],
			'search, by its path'         => [ '/search/vaktsynatsiia/', '' ],
			'search, Russian path'        => [ '/ru/search/vaktsynatsiia/', '' ],
			'REST, by its path'           => [ '/wp-json/dovira/v1/site-search/suggestions', '' ],
			'REST, by its query'          => [ '/', 'rest_route=/wp/v2/pages' ],
			'feed'                        => [ '/feed/', '' ],
			'Russian feed'                => [ '/ru/news/feed/', '' ],
			'WordPress sitemap'           => [ '/wp-sitemap.xml', '' ],
			'Yoast sitemap'               => [ '/sitemap_index.xml', '' ],
			'robots.txt'                  => [ '/robots.txt', '' ],
			'llms.txt'                    => [ '/llms.txt', '' ],
			'admin'                       => [ '/wp-admin/', '' ],
			'login'                       => [ '/wp-login.php', '' ],
			'a PHP file'                  => [ '/xmlrpc.php', '' ],
		];
	}

	#[DataProvider( 'addresses_without_a_copy' )]
	public function test_a_search_rest_feed_sitemap_or_text_address_has_no_copy( string $path, string $query ): void {
		$this->assertNull( ( new Rule() )->key( 'GET', self::HOST, $path, $query, [] ) );
	}

	public function test_an_address_differing_only_by_advertising_marks_has_the_same_copy(): void {
		$rule = new Rule();
		$plain = $rule->key( 'GET', self::HOST, '/', '', [] );

		$this->assertSame( 'dovira.vet/', $plain );
		$this->assertSame( $plain, $rule->key( 'GET', self::HOST, '/', 'utm_source=test', [] ) );
		$this->assertSame( $plain, $rule->key( 'GET', self::HOST, '/', 'utm_source=fb&utm_campaign=winter&gclid=x1&fbclid=y2', [] ) );
		$this->assertSame( $plain, $rule->key( 'GET', self::HOST, '/', '&', [] ) );
	}

	public function test_an_address_with_any_other_query_has_no_copy(): void {
		$rule = new Rule();

		$this->assertNull( $rule->key( 'GET', self::HOST, '/', 'page=2', [] ) );
		$this->assertNull( $rule->key( 'GET', self::HOST, '/', 'utm_source=test&city-popup=1', [] ) );
		$this->assertNull( $rule->key( 'GET', self::HOST, '/', 'utm', [] ) );
	}

	public function test_the_ignored_names_are_the_ones_given(): void {
		$rule = new Rule( [ 'ref', 'mc_*', '', 7 ] );

		$this->assertSame( 'dovira.vet/', $rule->key( 'GET', self::HOST, '/', 'ref=x&mc_cid=1', [] ) );
		$this->assertNull( $rule->key( 'GET', self::HOST, '/', 'utm_source=test', [] ) );
	}

	public function test_each_language_and_each_install_has_its_own_copy(): void {
		$rule = new Rule();

		$keys = [
			$rule->key( 'GET', 'dovira.vet', '/', '', [] ),
			$rule->key( 'GET', 'dovira.vet', '/ru/', '', [] ),
			$rule->key( 'GET', 'kyiv.dovira.vet', '/', '', [] ),
			$rule->key( 'GET', 'kyiv.dovira.vet', '/ru/', '', [] ),
		];

		$this->assertNotContains( null, $keys );
		$this->assertCount( 4, array_unique( $keys ) );
		$this->assertSame( 'kyiv.dovira.vet/ru/', $rule->key( 'GET', 'Kyiv.Dovira.vet', '/ru/', '', [] ) );
	}

	public function test_the_key_is_read_from_the_request(): void {
		$rule = new Rule();
		$server = [
			'HTTP_HOST'      => 'Dovira.vet:443',
			'REQUEST_METHOD' => 'GET',
			'REQUEST_URI'    => '/ru/services/?utm_source=test',
		];

		$this->assertSame( 'dovira.vet/ru/services/', $rule->request_key( $server, [ 'pll_language' ] ) );
		$this->assertNull( $rule->request_key( [ 'REQUEST_URI' => '/ru/services/?page=2' ] + $server, [] ) );
		$this->assertNull( $rule->request_key( [ 'REQUEST_METHOD' => 'POST' ] + $server, [] ) );
		$this->assertNull( $rule->request_key( $server, [ 'wordpress_logged_in_0a1b2c' ] ) );
		$this->assertNull( $rule->request_key( [ 'HTTP_HOST' => '' ] + $server, [] ) );
	}

	public function test_only_a_page_found_and_shown_as_html_and_not_a_search_is_kept(): void {
		$rule = new Rule();

		$this->assertTrue( $rule->answer_has_copy( 200, 'text/html; charset=UTF-8', false ) );
		$this->assertFalse( $rule->answer_has_copy( 404, 'text/html; charset=UTF-8', false ) );
		$this->assertFalse( $rule->answer_has_copy( 301, 'text/html; charset=UTF-8', false ) );
		$this->assertFalse( $rule->answer_has_copy( 302, 'text/html; charset=UTF-8', false ) );
		$this->assertFalse( $rule->answer_has_copy( 200, 'application/rss+xml; charset=UTF-8', false ) );
		$this->assertFalse( $rule->answer_has_copy( 200, 'text/plain; charset=utf-8', false ) );
		$this->assertFalse( $rule->answer_has_copy( 200, '', false ) );
		$this->assertFalse( $rule->answer_has_copy( 200, 'text/html; charset=UTF-8', true ) );
	}
}
