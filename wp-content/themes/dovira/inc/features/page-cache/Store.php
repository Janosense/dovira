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

	/** The folder of the copies, under `wp-content/`. */
	public const FOLDER = 'cache/dovira-pages';

	private const SUFFIX = '.html';
	private const IGNORED = 'ignored.json';
	private const GENERATION = 'generation';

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
		$meta = json_encode(
			[
				'mark'    => $mark,
				'expires' => $expires,
				'headers' => array_values( $headers ),
			],
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		);

		return false !== $meta && $this->put( $this->file( $key ), $meta . "\n" . $page );
	}

	/**
	 * Keeps the query names the copies of this folder are keyed without, so
	 * the answer before WordPress loads, where no filter runs, keys a request
	 * as the capture did. The file is written only when the names differ.
	 *
	 * @param list<string> $names
	 */
	public function keep_ignored( array $names ): bool {
		$names = array_values( $names );
		if ( $this->ignored() === $names ) {
			return true;
		}

		$data = json_encode( $names, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

		return false !== $data && $this->put( $this->dir . '/' . self::IGNORED, $data );
	}

	/**
	 * The query names kept by keep_ignored(), or null when none are kept or
	 * the file cannot be read.
	 *
	 * @return list<string>|null
	 */
	public function ignored(): ?array {
		$data = @file_get_contents( $this->dir . '/' . self::IGNORED );
		$names = is_string( $data ) ? json_decode( $data, true ) : null;
		if ( ! is_array( $names ) || ! array_is_list( $names ) ) {
			return null;
		}

		foreach ( $names as $name ) {
			if ( ! is_string( $name ) ) {
				return null;
			}
		}

		return $names;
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

	/**
	 * Drops every copy of the folder, after giving it a new generation, so
	 * a page whose build began before the drop is not kept (Capture).
	 */
	public function drop_all(): bool {
		$kept = $this->put( $this->dir . '/' . self::GENERATION, bin2hex( random_bytes( 8 ) ) );
		foreach ( glob( $this->dir . '/*' . self::SUFFIX ) ?: [] as $file ) {
			@unlink( $file );
		}

		return $kept;
	}

	/**
	 * The folder's generation: it changes with every drop; '' before the first.
	 */
	public function generation(): string {
		$generation = @file_get_contents( $this->dir . '/' . self::GENERATION );

		return is_string( $generation ) ? $generation : '';
	}

	/**
	 * Writes a file of the folder whole: to a temporary file beside it, then
	 * renamed into place; on failure nothing is left.
	 */
	private function put( string $file, string $data ): bool {
		if ( ! is_dir( $this->dir ) && ! @mkdir( $this->dir, 0755, true ) && ! is_dir( $this->dir ) ) {
			return false;
		}

		$temp = $file . '.' . bin2hex( random_bytes( 6 ) ) . '.tmp';
		if ( strlen( $data ) !== @file_put_contents( $temp, $data ) || ! @rename( $temp, $file ) ) {
			@unlink( $temp );
			return false;
		}

		return true;
	}

	private function file( string $key ): string {
		return $this->dir . '/' . md5( $key ) . self::SUFFIX;
	}
}
