<?php

namespace dovira\Seo;

/**
 * The opening hours of a clinic address as structured data: days of the week
 * with an opening and a closing time (docs/DOMAIN.md → Search engines).
 */
final class OpeningHours {

	/** schema.org's names of the days, which «Settings» → Contacts stores. */
	private const DAYS = [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ];

	/**
	 * The days staff tick for an address.
	 *
	 * @return array<string, string>
	 */
	public static function day_choices(): array {
		return [
			'Monday'    => __( 'Monday', 'dovira' ),
			'Tuesday'   => __( 'Tuesday', 'dovira' ),
			'Wednesday' => __( 'Wednesday', 'dovira' ),
			'Thursday'  => __( 'Thursday', 'dovira' ),
			'Friday'    => __( 'Friday', 'dovira' ),
			'Saturday'  => __( 'Saturday', 'dovira' ),
			'Sunday'    => __( 'Sunday', 'dovira' ),
		];
	}

	/**
	 * An `OpeningHoursSpecification`, null for an address whose hours are not
	 * filled in: some days, an opening and a closing time.
	 *
	 * @param array<string, mixed> $contact The address's row of Contacts.
	 * @return array<string, mixed>|null
	 */
	public static function of( array $contact ): ?array {
		if ( ! empty( $contact['is_round_the_clock'] ) ) {
			// How Google reads an address that never closes.
			return self::specification( self::DAYS, '00:00', '23:59' );
		}

		$days   = array_values( array_intersect( self::DAYS, (array) ( $contact['opening_days'] ?? [] ) ) );
		$opens  = (string) ( $contact['opens_at'] ?? '' );
		$closes = (string) ( $contact['closes_at'] ?? '' );

		return [] === $days || '' === $opens || '' === $closes ? null : self::specification( $days, $opens, $closes );
	}

	/**
	 * @param list<string> $days
	 * @return array<string, mixed>
	 */
	private static function specification( array $days, string $opens, string $closes ): array {
		return [
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => $days,
			'opens'     => $opens,
			'closes'    => $closes,
		];
	}
}
