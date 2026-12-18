<?php

namespace dovira\Seo;

/**
 * Who wrote an article, as the article shows it (docs/DOMAIN.md → Search
 * engines): the staff member or the name typed for it, and the user who
 * published it when nothing is chosen or the choice names nobody.
 */
final class ArticleAuthor {

	/**
	 * @param string      $name     As a reader reads it.
	 * @param string      $position '' when there is none.
	 * @param int         $photo    An attachment id, 0 when there is none.
	 * @param string|null $url      The staff member's page; null for anyone else.
	 * @param int         $card     The staff member's card; 0 for anyone else.
	 * @param string      $kind     One of `ArticleAuthorFields::BY_*`: who the author turned out to be.
	 */
	private function __construct(
		public readonly string $name,
		public readonly string $position,
		public readonly int $photo,
		public readonly ?string $url,
		public readonly int $card,
		public readonly string $kind,
	) {
	}

	/**
	 * @param object $article A `WP_Post` of type `post`, in the language of the page.
	 */
	public static function of( object $article ): self {
		$id = (int) $article->ID;

		switch ( (string) dovira_get_acf_field( ArticleAuthorFields::KIND, $id ) ) {
			case ArticleAuthorFields::BY_STAFF:
				$author = self::staff( (int) dovira_get_acf_field( ArticleAuthorFields::STAFF, $id ) );
				break;
			case ArticleAuthorFields::BY_HAND:
				$author = self::typed( $id );
				break;
			default:
				$author = null;
		}

		return $author ?? new self( PlainText::of( (string) get_the_author_meta( 'display_name', (int) $article->post_author ) ), '', 0, null, 0, ArticleAuthorFields::BY_USER );
	}

	/** Whether the author is a staff member with a page to lead to. */
	public function has_page(): bool {
		return null !== $this->url;
	}

	private static function staff( int $card ): ?self {
		if ( $card <= 0 || StaffMember::POST_TYPE !== get_post_type( $card ) ) {
			return null;
		}

		$photo = dovira_get_acf_field( 'photo', $card );

		return new self(
			PlainText::of( (string) get_the_title( $card ) ),
			PlainText::of( (string) dovira_get_acf_field( 'position', $card ) ),
			(int) ( $photo['id'] ?? 0 ),
			'publish' === get_post_status( $card ) ? StaffMember::url( $card ) : null,
			$card,
			ArticleAuthorFields::BY_STAFF
		);
	}

	private static function typed( int $id ): ?self {
		$name = PlainText::of( (string) dovira_get_acf_field( ArticleAuthorFields::NAME, $id ) );

		return '' === $name ? null : new self(
			$name,
			PlainText::of( (string) dovira_get_acf_field( ArticleAuthorFields::POSITION, $id ) ),
			(int) dovira_get_acf_field( ArticleAuthorFields::PHOTO, $id ),
			null,
			0,
			ArticleAuthorFields::BY_HAND
		);
	}
}
