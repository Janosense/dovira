<?php

namespace dovira\Seo;

/**
 * An article's structured data says what the article shows: its author and
 * its dates, and the clinic as its publisher (docs/DOMAIN.md → Search engines).
 * It changes Yoast's own pieces, so they keep their identifiers.
 */
final class ArticleMarkup {

	/**
	 * Yoast's `Article` piece with the article's author, publisher and dates.
	 *
	 * @param array<string, mixed> $piece     Yoast's piece.
	 * @param object               $article   The `WP_Post`.
	 * @param array<string, mixed> $publisher The organisation, as structured data.
	 * @return array<string, mixed>
	 */
	public static function article( array $piece, ArticleAuthor $author, object $article, array $publisher ): array {
		$person = self::person( $author );
		if ( null !== $person ) {
			$piece['author'] = $person;
		}

		$piece['publisher'] = $publisher;

		return self::dated( $piece, $article );
	}

	/**
	 * Yoast's `WebPage` piece of an article, with the dates the article shows.
	 * Yoast names an author there only while the site represents no
	 * organisation; it is then the article's own.
	 *
	 * @param array<string, mixed> $piece
	 * @return array<string, mixed>
	 */
	public static function page( array $piece, ArticleAuthor $author, object $article ): array {
		$person = self::person( $author );
		if ( null !== $person && isset( $piece['author'] ) ) {
			$piece['author'] = $person;
		}

		return self::dated( $piece, $article );
	}

	/** Whether Yoast's person of the publishing user is the article's author. */
	public static function by_user( ArticleAuthor $author ): bool {
		return ArticleAuthorFields::BY_USER === $author->kind;
	}

	/**
	 * The author as a person, null for the publishing user, whom Yoast describes.
	 *
	 * @return array<string, mixed>|null
	 */
	private static function person( ArticleAuthor $author ): ?array {
		if ( self::by_user( $author ) ) {
			return null;
		}

		// A staff member with a page is the person of that page; anyone else is named only here.
		return array_filter(
			[
				'@type'    => 'Person',
				'@id'      => $author->has_page() ? StaffMember::identifier( $author->card ) : null,
				'name'     => $author->name,
				'url'      => $author->url,
				'jobTitle' => $author->position,
			],
			static fn( $value ): bool => null !== $value && '' !== $value
		);
	}

	/**
	 * An update the article does not show is not in its markup either.
	 *
	 * @param array<string, mixed> $piece
	 * @return array<string, mixed>
	 */
	private static function dated( array $piece, object $article ): array {
		if ( null === ArticleDates::updated( (string) $article->post_date, (string) $article->post_modified ) ) {
			unset( $piece['dateModified'] );
		}

		return $piece;
	}
}
