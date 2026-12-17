<?php

namespace dovira\Seo;

/**
 * A staff member as a person in structured data, from the fields of their
 * card alone (docs/DOMAIN.md → Search engines). Any piece that names the
 * person — their page, an article they wrote — takes the identifier here.
 */
final class StaffMember {

	public const POST_TYPE = 'employee';

	/** The networks of the card's social links, in the order of its fields. */
	private const NETWORKS = [ 'facebook', 'instagram', 'linkedin' ];

	/**
	 * The address of the staff member's page.
	 *
	 * @param int $card_id The card, in the language meant.
	 */
	public static function url( int $card_id ): string {
		return (string) get_permalink( $card_id );
	}

	/** The one identifier of the person, wherever they are named. */
	public static function identifier( int $card_id ): string {
		return self::url( $card_id ) . '#person';
	}

	/**
	 * The person, without what staff left empty on the card.
	 *
	 * @param int                  $card_id The card, in the language of the page.
	 * @param array<string, mixed> $clinic  The clinic they work for, as structured data.
	 * @return array<string, mixed>
	 */
	public static function describe( int $card_id, array $clinic ): array {
		$photo = dovira_get_acf_field( 'photo', $card_id );
		$links = dovira_get_acf_field( 'social_links', $card_id );
		$links = is_array( $links ) ? $links : [];

		return array_filter(
			[
				'@type'       => 'Person',
				'@id'         => self::identifier( $card_id ),
				'name'        => PlainText::of( (string) get_the_title( $card_id ) ),
				'url'         => self::url( $card_id ),
				'image'       => empty( $photo['id'] ) ? null : wp_get_attachment_image_url( (int) $photo['id'], 'full' ),
				'jobTitle'    => self::text( 'position', $card_id ),
				'description' => self::text( 'title', $card_id ),
				'sameAs'      => array_values( array_filter( array_map( static fn( string $network ): string => trim( (string) ( $links[ $network ] ?? '' ) ), self::NETWORKS ) ) ),
				'worksFor'    => $clinic,
			],
			static fn( $value ): bool => ! in_array( $value, [ null, false, '', [] ], true )
		);
	}

	/** A text of the card; one of spaces, as many cards hold, is empty. */
	private static function text( string $field, int $card_id ): string {
		return PlainText::of( (string) dovira_get_acf_field( $field, $card_id ) );
	}
}
