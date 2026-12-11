<?php

namespace dovira\PageCache;

/**
 * The copy a request is answered with before WordPress loads, if any.
 *
 * A request gets a copy only when the rule grants its key — keyed with the
 * query names the capture kept beside the copies, the rule's default when
 * none are kept — and the copy reads back whole, was made by this build of
 * the code and is not past its moment. Anything else gives no answer, and
 * WordPress builds the page, which the capture keeps over the old copy.
 *
 * Pure PHP: no WordPress function, since WordPress is not loaded yet.
 */
final class Answer {

	private Store $store;
	private string $manifest;

	/**
	 * @param string $manifest The build's `assets/.vite/manifest.json`, whose
	 *                         hash marks the build a copy was made by.
	 */
	public function __construct( Store $store, string $manifest ) {
		$this->store = $store;
		$this->manifest = $manifest;
	}

	/**
	 * The page and headers to answer a request with, or null to build it.
	 *
	 * @param array<string, mixed> $server       The request's `$_SERVER`.
	 * @param list<int|string>     $cookie_names The names of its cookies.
	 * @return array{page: string, headers: list<string>}|null
	 */
	public function for_request( array $server, array $cookie_names, int $now ): ?array {
		$key = ( new Rule( $this->store->ignored() ?? Rule::DEFAULT_IGNORED ) )->request_key( $server, $cookie_names );
		$copy = null === $key ? null : $this->store->read( $key );
		if ( null === $copy || $copy['expires'] <= $now ) {
			return null;
		}

		$mark = is_readable( $this->manifest ) ? @md5_file( $this->manifest ) : false;
		if ( $mark !== $copy['mark'] ) {
			return null;
		}

		return [
			'page'    => $copy['page'],
			'headers' => $copy['headers'],
		];
	}
}
