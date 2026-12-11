<?php

namespace dovira\PageCache;

/**
 * The copy files of this install, one per key, in one folder
 * (`wp-content/cache/dovira-pages/`).
 *
 * A file is a line of JSON — the page's headers, the mark of the build that
 * made it and the moment it stops being good — then the page. It is written
 * to a temporary file in the same folder and renamed into place, so a copy
 * is whole or absent; a failure gives false or null and never throws, so a
 * copy that cannot be kept or read never fails the page.
 *
 * Pure PHP: no WordPress function, so it is read before WordPress loads.
 */
final class Store {

	private const SUFFIX = '.html';

	private string $dir;

	public function __construct( string $dir ) {
		$this->dir = rtrim( $dir, '/' );
	}

	/**
	 * Keeps the copy of a key, replacing the one there.
	 *
	 * @param list<string> $headers The answer's header lines.
	 */
	public function write( string $key, string $page, array $headers, string $mark, int $expires ): bool {
		if ( ! is_dir( $this->dir ) && ! @mkdir( $this->dir, 0755, true ) && ! is_dir( $this->dir ) ) {
			return false;
		}

		$meta = json_encode(
			[
				'mark'    => $mark,
				'expires' => $expires,
				'headers' => array_values( $headers ),
			],
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		);
		if ( false === $meta ) {
			return false;
		}

		$data = $meta . "\n" . $page;
		$file = $this->file( $key );
		$temp = $file . '.' . bin2hex( random_bytes( 6 ) ) . '.tmp';

		if ( strlen( $data ) !== @file_put_contents( $temp, $data ) || ! @rename( $temp, $file ) ) {
			@unlink( $temp );
			return false;
		}

		return true;
	}

	/**
	 * The copy of a key, or null when there is none or it cannot be read.
	 *
	 * @return array{page: string, headers: list<string>, mark: string, expires: int}|null
	 */
	public function read( string $key ): ?array {
		$data = @file_get_contents( $this->file( $key ) );
		if ( ! is_string( $data ) ) {
			return null;
		}

		$parts = explode( "\n", $data, 2 );
		$meta = json_decode( $parts[0], true );
		if ( 2 !== count( $parts ) || ! is_array( $meta )
			|| ! is_string( $meta['mark'] ?? null ) || ! is_int( $meta['expires'] ?? null ) || ! is_array( $meta['headers'] ?? null ) ) {
			return null;
		}

		return [
			'page'    => $parts[1],
			'headers' => array_values( array_filter( $meta['headers'], 'is_string' ) ),
			'mark'    => $meta['mark'],
			'expires' => $meta['expires'],
		];
	}

	private function file( string $key ): string {
		return $this->dir . '/' . md5( $key ) . self::SUFFIX;
	}
}
