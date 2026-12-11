<?php

namespace dovira\PageCache;

/**
 * Keeps a built page that has a copy, as the visitor received it.
 *
 * An output buffer opened on `template_redirect` at priority 0, before every
 * other buffer of the page (those of the plugin `dovira-seo` at 2 and 3), so
 * that it receives the page after their rewrites. When the buffer ends it
 * asks the rule with the answer's status and type, and keeps the page with
 * its headers but its cookies, ending with the time the copy was made. The
 * visitor always gets the page as it was built.
 */
final class Capture {

	public const LIFETIME_FILTER = 'dovira_page_cache_lifetime';
	public const IGNORED_FILTER = 'dovira_page_cache_ignored_query';

	private const MIN_LIFETIME = 60;

	private Rule $rule;
	private Store $store;
	private string $key;
	private string $mark;
	private int $lifetime;

	/** @var callable(): array{status: int, headers: list<string>, search: bool} */
	private $answer;

	/**
	 * @param callable(): array{status: int, headers: list<string>, search: bool} $answer
	 */
	private function __construct( Rule $rule, Store $store, string $key, string $mark, int $lifetime, callable $answer ) {
		$this->rule = $rule;
		$this->store = $store;
		$this->key = $key;
		$this->mark = $mark;
		$this->lifetime = $lifetime;
		$this->answer = $answer;
	}

	/**
	 * Opens the buffer of the current request when it may have a copy.
	 */
	public static function start(): void {
		$capture = self::for_request(
			$_SERVER,
			array_keys( $_COOKIE ),
			new Store( WP_CONTENT_DIR . '/cache/dovira-pages' ),
			TEMPLATE_DIR . '/assets/.vite/manifest.json',
			static fn(): array => [
				'status'  => (int) http_response_code(),
				'headers' => headers_list(),
				'search'  => is_search(),
			]
		);

		if ( null !== $capture ) {
			ob_start( [ $capture, 'finish' ] );
		}
	}

	/**
	 * The capture of a request, or null when its page has no copy: a
	 * signed-in visitor, another host than the site's, a request the rule
	 * refuses, or no build mark to make the copy with.
	 *
	 * @param array<string, mixed> $server       The request's `$_SERVER`.
	 * @param list<int|string>     $cookie_names The names of its cookies.
	 * @param callable(): array{status: int, headers: list<string>, search: bool} $answer
	 */
	public static function for_request( array $server, array $cookie_names, Store $store, string $manifest, callable $answer ): ?self {
		if ( is_user_logged_in() ) {
			return null;
		}

		$host = strtolower( (string) preg_replace( '/:\d+$/', '', (string) ( $server['HTTP_HOST'] ?? '' ) ) );
		if ( $host !== strtolower( (string) parse_url( home_url(), PHP_URL_HOST ) ) ) {
			return null;
		}

		$uri = (string) ( $server['REQUEST_URI'] ?? '/' );
		$rule = new Rule( (array) apply_filters( self::IGNORED_FILTER, Rule::DEFAULT_IGNORED ) );
		$key = $rule->key(
			(string) ( $server['REQUEST_METHOD'] ?? 'GET' ),
			$host,
			(string) ( parse_url( $uri, PHP_URL_PATH ) ?? '/' ),
			(string) ( parse_url( $uri, PHP_URL_QUERY ) ?? '' ),
			array_map( 'strval', $cookie_names )
		);
		$mark = is_readable( $manifest ) ? md5_file( $manifest ) : false;
		if ( null === $key || false === $mark ) {
			return null;
		}

		$lifetime = max( self::MIN_LIFETIME, (int) apply_filters( self::LIFETIME_FILTER, DAY_IN_SECONDS ) );

		return new self( $rule, $store, $key, $mark, $lifetime, $answer );
	}

	/**
	 * The buffer's callback: keeps the page when its answer has a copy and
	 * returns it unchanged. Only a page that reached the end of the buffer in
	 * one piece is kept — never a part already flushed or a cleaned buffer.
	 */
	public function finish( string $html, int $phase ): string {
		$whole = ( $phase & PHP_OUTPUT_HANDLER_START ) && ( $phase & PHP_OUTPUT_HANDLER_FINAL ) && ! ( $phase & PHP_OUTPUT_HANDLER_CLEAN );
		if ( ! $whole ) {
			return $html;
		}

		$answer = ( $this->answer )();
		if ( ! $this->rule->answer_has_copy( $answer['status'], self::header( $answer['headers'], 'content-type' ), $answer['search'] ) ) {
			return $html;
		}

		$headers = array_values(
			array_filter( $answer['headers'], static fn( string $line ): bool => 0 !== stripos( $line, 'set-cookie:' ) )
		);

		$this->store->write(
			$this->key,
			$html . "\n<!-- копія від " . wp_date( 'Y-m-d H:i:s' ) . ' -->',
			$headers,
			$this->mark,
			time() + $this->lifetime
		);

		return $html;
	}

	/**
	 * The value of the first header line of a name, or ''.
	 *
	 * @param list<string> $headers
	 */
	private static function header( array $headers, string $name ): string {
		foreach ( $headers as $line ) {
			$parts = explode( ':', $line, 2 );
			if ( 2 === count( $parts ) && strtolower( trim( $parts[0] ) ) === $name ) {
				return trim( $parts[1] );
			}
		}

		return '';
	}
}
