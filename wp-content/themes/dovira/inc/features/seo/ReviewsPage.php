<?php

namespace dovira\Seo;

/**
 * One page of the reviews list: the newest reviews not shown on the pages
 * before it (docs/DOMAIN.md → Reviews). A page past the last is no page.
 */
final class ReviewsPage {

	public const BLOCK = 'acf/reviews';

	/** Reviews per page when the block does not say. */
	public const PER_PAGE = 10;

	/**
	 * @param array<int, array<string, mixed>> $reviews The reviews of this page.
	 */
	private function __construct(
		public readonly Reviews $all,
		public readonly array $reviews,
		public readonly int $number,
		public readonly int $pages,
	) {
	}

	/**
	 * The page of a number, null for a number past the last; a list with no
	 * review is one empty page.
	 */
	public static function of( Reviews $all, int $per_page, int $number ): ?self {
		$per_page = max( 1, $per_page );
		$number   = max( 1, $number );
		$pages    = max( 1, (int) ceil( count( $all->reviews ) / $per_page ) );

		if ( $number > $pages ) {
			return null;
		}

		return new self( $all, array_slice( $all->reviews, ( $number - 1 ) * $per_page, $per_page ), $number, $pages );
	}

	/**
	 * The reviews per page a page's content asks for, null when it carries no reviews block.
	 */
	public static function per_page_in( string $content ): ?int {
		if ( ! str_contains( $content, '<!-- wp:' . self::BLOCK ) ) {
			return null;
		}

		foreach ( parse_blocks( $content ) as $block ) {
			if ( self::BLOCK === ( $block['blockName'] ?? null ) ) {
				$per_page = (int) ( $block['attrs']['data']['per_page'] ?? 0 );

				return $per_page > 0 ? $per_page : self::PER_PAGE;
			}
		}

		return null;
	}

	/** The address of a page of the list: `{page}/page/{n}/`, the page itself for the first. */
	public static function url( string $page_url, int $number ): string {
		$page_url = rtrim( $page_url, '/' ) . '/';

		return $number <= 1 ? $page_url : $page_url . 'page/' . $number . '/';
	}
}
