<?php

namespace dovira\PriceList;

/**
 * What the migration does to one service on this install: for each language
 * copy, the rows kept with their one price, the rows deleted and the rows
 * whose «Linked page» goes. Copies with as many rows are decided by the
 * Ukrainian rows — the Russian row of the same position takes the Ukrainian
 * row's price and is deleted with it; otherwise each copy is decided by its
 * own values and the plan is unpaired.
 *
 * @phpstan-type Kept array{index: int, title: string, price: int|float|null, was: int|float|null, from_city: bool, settled: bool}
 * @phpstan-type Gone array{index: int, title: string}
 * @phpstan-type Link array{index: int, title: string, url: string}
 * @phpstan-type Copy array{kept: list<Kept>, deleted: list<Gone>, links: list<Link>}
 */
final class ServicePlan {

	/**
	 * @param Copy|null $uk     The Ukrainian copy; null when the service has none.
	 * @param Copy|null $ru     The Russian copy; null when the service has none.
	 * @param bool      $paired Whether the Russian copy followed the Ukrainian one.
	 */
	private function __construct(
		public readonly ?array $uk,
		public readonly ?array $ru,
		public readonly bool $paired,
	) {
	}

	/**
	 * @param list<array<string, mixed>>|null $uk      The Ukrainian copy's formatted rows; null without that copy.
	 * @param list<array<string, mixed>>|null $ru      The Russian copy's formatted rows; null without that copy.
	 * @param int                             $term_id This install's `service-city` term.
	 */
	public static function of( ?array $uk, ?array $ru, int $term_id ): self {
		if ( null !== $uk && null !== $ru && count( $uk ) === count( $ru ) ) {
			return new self( self::copy( $uk, $uk, $term_id ), self::copy( $ru, $uk, $term_id ), true );
		}

		return new self(
			null === $uk ? null : self::copy( $uk, $uk, $term_id ),
			null === $ru ? null : self::copy( $ru, $ru, $term_id ),
			null === $uk || null === $ru,
		);
	}

	/** Whether the copies differ in rows, so each was planned by its own values. */
	public function unpaired(): bool {
		return ! $this->paired;
	}

	/** Whether the migration has anything left to change in this service. */
	public function changes(): bool {
		return self::changed( $this->uk ) || self::changed( $this->ru );
	}

	/**
	 * Whether a copy has a row to delete or a kept row not yet in its one-price shape.
	 *
	 * @param Copy|null $copy
	 */
	public static function changed( ?array $copy ): bool {
		if ( null === $copy ) {
			return false;
		}

		return [] !== $copy['deleted'] || in_array( false, array_column( $copy['kept'], 'settled' ), true );
	}

	/**
	 * One copy's plan: its rows kept or deleted, and priced, as `$by` decides.
	 *
	 * @param list<array<string, mixed>> $rows    The copy's rows.
	 * @param list<array<string, mixed>> $by      The rows that decide, at the same positions.
	 * @param int                        $term_id This install's `service-city` term.
	 * @return Copy
	 */
	private static function copy( array $rows, array $by, int $term_id ): array {
		$plan = [
			'kept'    => [],
			'deleted' => [],
			'links'   => [],
		];

		foreach ( array_values( $rows ) as $index => $row ) {
			$row   = is_array( $row ) ? $row : [];
			$rule  = is_array( $by[ $index ] ?? null ) ? $by[ $index ] : [];
			$title = (string) ( $row['title'] ?? '' );

			if ( StoredRow::shown( $rule, $term_id ) ) {
				$plan['kept'][] = [
					'index'     => $index,
					'title'     => $title,
					'price'     => StoredRow::price( $rule, $term_id ),
					'was'       => StoredRow::price( $row, $term_id ),
					'from_city' => empty( $rule['is_price_general'] ),
					'settled'   => self::settled( $row, StoredRow::price( $rule, $term_id ), $term_id ),
				];
			} else {
				$plan['deleted'][] = [
					'index' => $index,
					'title' => $title,
				];
			}

			$url = is_array( $row['linked_page'] ?? null ) ? (string) ( $row['linked_page']['url'] ?? '' ) : (string) ( $row['linked_page'] ?? '' );
			if ( '' !== $url ) {
				$plan['links'][] = [
					'index' => $index,
					'title' => $title,
					'url'   => $url,
				];
			}
		}

		return $plan;
	}

	/**
	 * Whether a stored row already is what the migration writes: a general row
	 * ticked for this city alone, stored with its one price.
	 *
	 * @param array<string, mixed> $row
	 */
	private static function settled( array $row, int|float|null $price, int $term_id ): bool {
		return ! empty( $row['is_price_general'] )
			&& [ 'city_' . $term_id ] === array_values( (array) ( $row['cities'] ?? [] ) )
			&& StoredRow::price( $row, $term_id ) === $price;
	}
}
