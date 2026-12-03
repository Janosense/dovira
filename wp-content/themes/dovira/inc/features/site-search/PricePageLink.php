<?php

namespace dovira\SiteSearch;

use dovira\SearchStats\ResultLink;

/**
 * The published price page a price row names, as the row links to it.
 */
final class PricePageLink {

	/**
	 * @param int    $id     The page.
	 * @param string $url    The page's address.
	 * @param string $title  The page's title.
	 * @param Title  $titles The page's titles in both languages, for the matching rule.
	 */
	private function __construct(
		public readonly int $id,
		public readonly string $url,
		public readonly string $title,
		public readonly Title $titles,
	) {
	}

	/**
	 * Null when the row names no page, or the page is not published, not a
	 * price page any more or not in the language of the row — a copied row
	 * still holds the page of the Ukrainian one.
	 *
	 * @param int    $page_id What the row names; 0 when nothing.
	 * @param string $lang    The language of the row's copy.
	 */
	public static function of( int $page_id, string $lang ): ?self {
		$page = self::published( $page_id );
		if ( null === $page || $lang !== pll_get_post_language( $page_id ) ) {
			return null;
		}

		$other = PriceRows::COPY === $lang ? PriceRows::SOURCE : PriceRows::COPY;
		$names = [
			$lang  => (string) $page->post_title,
			$other => (string) ( self::published( (int) pll_get_post( $page_id, $other ) )->post_title ?? '' ),
		];

		return new self(
			$page_id,
			(string) get_permalink( $page_id ),
			$names[ $lang ],
			new Title( $names[ PriceRows::SOURCE ], $names[ PriceRows::COPY ] )
		);
	}

	/** Whether the post is a page on the template «Сторінка ціни». */
	public static function is_price_page( int $post_id ): bool {
		return PricePageFields::TEMPLATE === get_page_template_slug( $post_id );
	}

	/** The link under a row. */
	public function html(): string {
		return sprintf(
			'<a href="%s" class="price-page-link"%s>%s <span aria-hidden="true">→</span></a>',
			esc_url( $this->url ),
			ResultLink::attributes( ResultLink::PRICE_PAGE, $this->id ),
			esc_html( dovira_translate_string( 'More' ) )
		);
	}

	private static function published( int $page_id ): ?object {
		$page = $page_id > 0 ? get_post( $page_id ) : null;

		return is_object( $page ) && 'publish' === $page->post_status && self::is_price_page( $page_id ) ? $page : null;
	}
}
