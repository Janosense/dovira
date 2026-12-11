<?php

namespace dovira\PageCache;

/**
 * Whether a request and its answer have a copy, and under which key
 * (docs/DOMAIN.md → Rules → Page copies).
 *
 * Pure: no WordPress function, so the file that answers a copy before
 * WordPress loads decides with the same rule as the code that keeps it.
 * The request side alone decides whether a copy may exist; the answer side
 * (status, type, search page) is known only once the page is built.
 */
final class Rule {

	/**
	 * The query names that do not make another page: the advertising marks.
	 * A name ending in `*` stands for every name that starts with the rest.
	 */
	public const DEFAULT_IGNORED = [ 'utm_*', 'gclid', 'fbclid' ];

	/**
	 * A cookie whose name starts with one of these makes the page the
	 * visitor's own: signed in, a password-protected post unlocked, a
	 * comment form filled.
	 */
	private const OWN_COOKIES = [ 'wordpress_logged_in_', 'wp-postpass_', 'comment_author_' ];

	/**
	 * Paths that are never a public page: WordPress's own addresses
	 * (`/wp-admin/`, `/wp-login.php`, `/wp-json/`, `wp-sitemap*.xml`), a PHP
	 * file asked directly, the sitemaps, `robots.txt` and `/llms.txt`, a feed,
	 * and the search under its own path, in every language.
	 */
	private const NO_COPY_PATHS = [
		'#^/wp-#',
		'#\.php$#i',
		'#\.(?:xml|xsl|txt)$#i',
		'#(?:^|/)feed(?:/|$)#',
		'#^/(?:[a-z]{2}/)?search(?:/|$)#',
	];

	/** @var list<string> */
	private array $ignored;

	/**
	 * @param array<mixed> $ignored The query names left out of the key.
	 */
	public function __construct( array $ignored = self::DEFAULT_IGNORED ) {
		$this->ignored = array_values( array_filter( $ignored, static fn( $name ): bool => is_string( $name ) && '' !== $name ) );
	}

	/**
	 * The host a request names, in lower case and without its port.
	 *
	 * @param array<string, mixed> $server The request's `$_SERVER`.
	 */
	public static function host( array $server ): string {
		return strtolower( (string) preg_replace( '/:\d+$/', '', (string) ( $server['HTTP_HOST'] ?? '' ) ) );
	}

	/**
	 * The query names this rule leaves out of the key.
	 *
	 * @return list<string>
	 */
	public function ignored(): array {
		return $this->ignored;
	}

	/**
	 * The key of the page a request asks for, read from its `$_SERVER` and
	 * the names of its cookies, or null when it has no copy. The code that
	 * keeps a copy and the code that answers one both key a request here.
	 *
	 * @param array<string, mixed> $server       The request's `$_SERVER`.
	 * @param list<int|string>     $cookie_names The names of its cookies.
	 */
	public function request_key( array $server, array $cookie_names ): ?string {
		$uri = (string) ( $server['REQUEST_URI'] ?? '/' );

		return $this->key(
			(string) ( $server['REQUEST_METHOD'] ?? 'GET' ),
			self::host( $server ),
			(string) parse_url( $uri, PHP_URL_PATH ),
			(string) parse_url( $uri, PHP_URL_QUERY ),
			array_map( 'strval', $cookie_names )
		);
	}

	/**
	 * The key of the page a request asks for, or null when it has no copy.
	 *
	 * @param string       $query        The raw query string, without `?`.
	 * @param list<string> $cookie_names The names of the request's cookies.
	 */
	public function key( string $method, string $host, string $path, string $query, array $cookie_names ): ?string {
		if ( 'GET' !== strtoupper( $method ) || '' === $host || ! str_starts_with( $path, '/' ) ) {
			return null;
		}

		foreach ( $cookie_names as $name ) {
			foreach ( self::OWN_COOKIES as $prefix ) {
				if ( str_starts_with( (string) $name, $prefix ) ) {
					return null;
				}
			}
		}

		foreach ( self::NO_COPY_PATHS as $pattern ) {
			if ( preg_match( $pattern, $path ) ) {
				return null;
			}
		}

		foreach ( explode( '&', $query ) as $pair ) {
			if ( '' === $pair ) {
				continue;
			}
			$name = urldecode( explode( '=', $pair, 2 )[0] );
			if ( ! $this->is_ignored( $name ) ) {
				return null;
			}
		}

		return strtolower( $host ) . $path;
	}

	/**
	 * Whether a built answer may be kept: a page found and shown as HTML,
	 * which is not a results page of the search.
	 */
	public function answer_has_copy( int $status, string $content_type, bool $is_search ): bool {
		return 200 === $status
			&& str_starts_with( strtolower( trim( $content_type ) ), 'text/html' )
			&& ! $is_search;
	}

	private function is_ignored( string $name ): bool {
		foreach ( $this->ignored as $ignored ) {
			if ( str_ends_with( $ignored, '*' ) ? str_starts_with( $name, substr( $ignored, 0, -1 ) ) : $name === $ignored ) {
				return true;
			}
		}

		return false;
	}
}
