<?php

namespace dovira\Seo;

/**
 * What the home page tells search engines about the clinic: its brand and the
 * addresses of this site's city, from «Settings» → Contacts (docs/DOMAIN.md →
 * Search engines). What staff left empty is left out.
 */
final class Clinic {

	/**
	 * schema.org's `VeterinaryCare` is an organisation and not a place, so it
	 * has no opening hours, and Google reads a business only from a
	 * `LocalBusiness`: the clinic is both.
	 */
	private const TYPES = [ 'VeterinaryCare', 'LocalBusiness' ];

	private const COUNTRY = 'UA';

	/** The country's telephone code, which a phone written from its zero lacks. */
	private const PHONE_COUNTRY = '38';

	/**
	 * The clinic of a city. With several addresses each is a department, and
	 * the clinic itself stands at the first one, because Google requires an
	 * address of the business too. Null for a city without an address.
	 *
	 * @param string                                  $brand    The clinic's brand name.
	 * @param string                                  $url      The home page in the language of the page.
	 * @param array<string, mixed>|null               $logo     The brand's logo as structured data.
	 * @param list<array<string, mixed>>              $contacts The city's rows of Contacts, in their order.
	 * @return array<string, mixed>|null
	 */
	public static function describe( string $brand, string $url, ?array $logo, array $contacts ): ?array {
		if ( [] === $contacts ) {
			return null;
		}

		$several = count( $contacts ) > 1;
		$at      = self::at( $contacts[0] );
		if ( $several ) {
			// The hours differ from address to address, so they stay with the departments.
			unset( $at['openingHoursSpecification'] );
		}

		return self::filled(
			[
				'@type'      => self::TYPES,
				'@id'        => $url . '#clinic',
				'name'       => PlainText::of( $brand ),
				'url'        => $url,
				'logo'       => $logo,
				...$at,
				'department' => $several ? array_map( static fn( array $contact ): array => self::department( $brand, $contact ), $contacts ) : null,
			]
		);
	}

	/**
	 * @param array<string, mixed> $contact
	 * @return array<string, mixed>
	 */
	private static function department( string $brand, array $contact ): array {
		return self::filled(
			[
				'@type' => self::TYPES,
				'name'  => implode( ', ', array_filter( [ PlainText::of( $brand ), self::text( $contact, 'city' ), self::text( $contact, 'address' ) ] ) ),
				...self::at( $contact ),
			]
		);
	}

	/**
	 * What an address has: the postal address, the phones, the photo, the hours.
	 *
	 * @param array<string, mixed> $contact
	 * @return array<string, mixed>
	 */
	private static function at( array $contact ): array {
		return [
			'address'                   => self::filled(
				[
					'@type'           => 'PostalAddress',
					'streetAddress'   => self::text( $contact, 'address' ),
					'addressLocality' => self::text( $contact, 'city' ),
					'postalCode'      => self::text( $contact, 'postal_code' ),
					'addressCountry'  => self::COUNTRY,
				]
			),
			'telephone'                 => self::phones( $contact ),
			'image'                     => empty( $contact['photo'] ) ? null : wp_get_attachment_image_url( (int) $contact['photo'], 'full' ),
			'openingHoursSpecification' => OpeningHours::of( $contact ),
		];
	}

	/**
	 * The phones of an address, each a plus and digits.
	 *
	 * @param array<string, mixed> $contact
	 * @return list<string>
	 */
	private static function phones( array $contact ): array {
		$phones = [];
		foreach ( is_array( $contact['phones'] ?? null ) ? $contact['phones'] : [] as $phone ) {
			$digits = (string) preg_replace( '/\D+/', '', (string) ( $phone['number'] ?? '' ) );
			if ( '' !== $digits ) {
				$phones[] = '+' . ( '0' === $digits[0] ? self::PHONE_COUNTRY : '' ) . $digits;
			}
		}

		return $phones;
	}

	/**
	 * @param array<string, mixed> $contact
	 */
	private static function text( array $contact, string $field ): string {
		return PlainText::of( (string) ( $contact[ $field ] ?? '' ) );
	}

	/**
	 * @param array<string, mixed> $piece
	 * @return array<string, mixed>
	 */
	private static function filled( array $piece ): array {
		return array_filter( $piece, static fn( $value ): bool => ! in_array( $value, [ null, false, '', [] ], true ) );
	}
}
