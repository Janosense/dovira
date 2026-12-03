<?php

namespace dovira\SiteSearch;

use dovira\SearchStats\ResultLink;

/**
 * The page staff tied to a word, offered above the results of a search for it
 * (the setting `search_quick_links`, one list for both languages).
 */
final class QuickLink {

	public const SETTING = 'search_quick_links';
	public const WORDS_FIELD = 'words';
	public const PAGE_FIELD = 'quick_link_page';

	/** What an entry may lead to. */
	public const POST_TYPES = [ 'page', 'service', 'post' ];

	/**
	 * @param int    $id    The page.
	 * @param string $url   The page's address.
	 * @param string $title The page's title.
	 */
	private function __construct(
		public readonly int $id,
		public readonly string $url,
		public readonly string $title,
	) {
	}

	/**
	 * The page of the first entry that holds exactly what was searched and
	 * whose page is published in the language; null without one.
	 */
	public static function find( string $query, string $lang ): ?self {
		$words = Normalizer::words( $query );
		$rows  = [] === $words ? [] : Settings::in( PriceRows::SOURCE, self::SETTING );

		foreach ( is_array( $rows ) ? $rows : [] as $row ) {
			if ( ! is_array( $row ) || ! in_array( $words, self::entries( (string) ( $row[ self::WORDS_FIELD ] ?? '' ) ), true ) ) {
				continue;
			}

			$link = self::to( (int) ( $row[ self::PAGE_FIELD ] ?? 0 ), $lang );
			if ( null !== $link ) {
				return $link;
			}
		}

		return null;
	}

	/**
	 * The query behind the choice of an entry's page: published, in Ukrainian.
	 *
	 * @param array<string, mixed> $args The query ACF is about to make.
	 * @return array<string, mixed>
	 */
	public static function choice_args( array $args ): array {
		$args['post_status'] = 'publish';
		$args['lang']        = PriceRows::SOURCE;

		return $args;
	}

	/** The card above the results. */
	public function html(): string {
		return sprintf(
			'<div class="quick-link"%s><div><p class="quick-link__label">%s</p><h3 class="heading heading--h5">%s</h3></div>'
			. '<a href="%s" class="button button--black quick-link__button">%s</a></div>',
			ResultLink::attributes( ResultLink::QUICK_LINK, $this->id ),
			esc_html( dovira_translate_string( 'Quick link' ) ),
			esc_html( $this->title ),
			esc_url( $this->url ),
			esc_html( dovira_translate_string( 'Go to page' ) )
		);
	}

	/**
	 * @return list<list<string>> The words of each entry of the text.
	 */
	private static function entries( string $text ): array {
		return array_map( [ Normalizer::class, 'words' ], preg_split( '/[,;]/', $text ) ?: [] );
	}

	private static function to( int $page_id, string $lang ): ?self {
		$id   = $page_id > 0 ? (int) pll_get_post( $page_id, $lang ) : 0;
		$page = $id > 0 ? get_post( $id ) : null;

		return is_object( $page ) && 'publish' === $page->post_status
			? new self( $id, (string) get_permalink( $id ), (string) $page->post_title )
			: null;
	}
}
