<?php

namespace dovira\ContentMcp;

use dovira\PriceList\RowPrice;
use dovira\SiteSearch\PricePageFields;

/**
 * The rows of a `service`'s `prices` repeater: found by text, read raw, and
 * written back whole through `update_field()`, so every value a change does
 * not touch goes back as it was read. What a list of actions changes is
 * planned by `PriceRowActions`.
 *
 * A row's price is its one `price` (`price-list`'s `RowPrice`).
 */
final class PriceRows {

	/** The source language: prices are changed here and follow into `ru`. */
	public const SOURCE = 'uk';
	public const COPY = 'ru';

	private bool $polylang;

	/** @var callable(): list<object> */
	private $services;


	/**
	 * @param bool|null     $polylang Whether Polylang's API is there; null asks.
	 * @param callable|null $services Gives the services to search; null queries the Ukrainian ones.
	 */
	public function __construct( ?bool $polylang = null, ?callable $services = null ) {
		$this->polylang = $polylang ?? function_exists( 'pll_get_post' );
		$this->services = $services ?? function (): array {
			$args = [
				'post_type'        => 'service',
				'post_status'      => [ 'publish', 'draft', 'pending', 'private', 'future' ],
				'numberposts'      => -1,
				'orderby'          => 'title',
				'order'            => 'ASC',
				'suppress_filters' => false,
			];
			if ( $this->polylang ) {
				$args['lang'] = self::SOURCE;
			}
			return get_posts( $args );
		};
	}

	/**
	 * Every price row whose title or description contains the text, any case.
	 *
	 * @return list<array{service: array{id: int, title: string}, row_index: int, title: string, description: string, price: int|float|null, price_page: array{id: int, title: string}|null}>
	 */
	public function find( string $text ): array {
		$text  = trim( $text );
		$found = [];
		if ( '' === $text ) {
			return $found;
		}

		foreach ( ( $this->services )() as $service ) {
			$rows = get_field( 'prices', (int) $service->ID );
			if ( ! is_array( $rows ) ) {
				continue;
			}

			foreach ( array_values( $rows ) as $index => $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$title       = (string) ( $row['title'] ?? '' );
				$description = (string) ( $row['description'] ?? '' );
				if ( false === mb_stripos( $title, $text ) && false === mb_stripos( $description, $text ) ) {
					continue;
				}

				$found[] = [
					'service'     => [
						'id'    => (int) $service->ID,
						'title' => (string) $service->post_title,
					],
					'row_index'   => $index,
					'title'       => $title,
					'description' => $description,
					'price'       => RowPrice::of( $row ),
					'price_page'  => self::page_shown( $row[ PricePageFields::ROW_FIELD ] ?? 0 ),
				];
			}
		}

		return $found;
	}

	/**
	 * Writes the planned repeaters through ACF.
	 *
	 * @param array<int, array{key: string, rows: list<array<string, mixed>>}> $writes
	 * @return list<int> The posts written.
	 */
	public function apply( array $writes ): array {
		foreach ( $writes as $post_id => $write ) {
			update_field( $write['key'], $write['rows'], $post_id );
		}

		return array_map( 'intval', array_keys( $writes ) );
	}

	/**
	 * The Russian copy of a price page, 0 when it has none a row can name.
	 */
	public static function page_copy( int $page ): int {
		$copy_id = (int) pll_get_post( $page, self::COPY );
		$copy    = $copy_id > 0 ? get_post( $copy_id ) : null;

		return is_object( $copy ) && 'trash' !== $copy->post_status && PricePageFields::TEMPLATE === get_page_template_slug( $copy ) ? $copy_id : 0;
	}

	/**
	 * A price page as the connector shows it, null for none.
	 *
	 * @return array{id: int, title: string}|null
	 */
	public static function page_shown( mixed $id ): ?array {
		$id = (int) $id;

		return $id > 0 ? [
			'id'    => $id,
			'title' => (string) get_the_title( $id ),
		] : null;
	}

	/**
	 * Whether a Ukrainian row may name the post; 0 clears.
	 *
	 * @return true|\WP_Error
	 */
	public function price_page( int $id, ?string $lang ) {
		if ( 0 === $id ) {
			return true;
		}

		$page = get_post( $id );
		if ( ! $page || 'service' !== $page->post_type || 'trash' === $page->post_status || PricePageFields::TEMPLATE !== get_page_template_slug( $page ) ) {
			return new \WP_Error( 'dovira_not_a_price_page', sprintf( 'Запис %d — не сторінка ціни (template %s).', $id, PricePageFields::TEMPLATE ) );
		}
		if ( null !== $lang && $lang !== $this->lang( $id ) ) {
			return new \WP_Error( 'dovira_price_page_language', sprintf( 'Сторінка %d — іншою мовою; називайте українську, російський рядок отримає її копію сам.', $id ) );
		}

		return true;
	}

	/**
	 * The row with its price page set, 0 for none.
	 *
	 * @param array{key: string, keys: array<string, string>, rows: list<array<string, mixed>>} $copy
	 * @param array<string, mixed>                                                                                                  $row
	 * @return array{row: array<string, mixed>, from: array{id: int, title: string}|null, to: array{id: int, title: string}|null}|\WP_Error
	 */
	public function set_page( array $copy, array $row, int $page ) {
		$key = $copy['keys'][ PricePageFields::ROW_FIELD ] ?? null;
		if ( null === $key ) {
			return new \WP_Error( 'dovira_price_page_field_missing', 'У рядка немає поля price_page.' );
		}

		$from = (int) ( $row[ $key ] ?? 0 );
		if ( $from !== $page ) {
			$row[ $key ] = $page > 0 ? (string) $page : '';
		}

		return [
			'row'  => $row,
			'from' => self::page_shown( $from ),
			'to'   => self::page_shown( $page ),
		];
	}

	/**
	 * The row with its one price set.
	 *
	 * @param array{key: string, keys: array<string, string>, rows: list<array<string, mixed>>} $copy
	 * @param array<string, mixed>                                                               $row
	 * @param int|float|string                                                                   $price
	 * @return array{row: array<string, mixed>, from: int|float|null, to: int|float}|\WP_Error
	 */
	public function set_price( array $copy, array $row, $price ) {
		$key = $copy['keys']['price'] ?? null;
		if ( null === $key ) {
			return new \WP_Error( 'dovira_price_field_missing', 'У рядка немає поля price.' );
		}

		$from        = RowPrice::of( [ 'price' => $row[ $key ] ?? null ] );
		$to          = 0 + $price;
		$row[ $key ] = (string) $to;

		return [
			'row'  => $row,
			'from' => $from,
			'to'   => $to,
		];
	}

	/**
	 * The repeater of one service, raw: its field key, the sub-field keys by
	 * name and the rows keyed by field key.
	 *
	 * @return array{key: string, keys: array<string, string>, rows: list<array<string, mixed>>}|\WP_Error
	 */
	public function repeater( int $post_id ) {
		$field = get_field_object( 'prices', $post_id, false, false );
		if ( ! is_array( $field ) || empty( $field['key'] ) ) {
			return new \WP_Error( 'dovira_prices_missing', sprintf( 'У послуги %d немає поля prices.', $post_id ) );
		}

		$keys = [];
		foreach ( (array) ( $field['sub_fields'] ?? [] ) as $sub ) {
			$keys[ (string) $sub['name'] ] = (string) $sub['key'];
		}

		$rows = get_field( (string) $field['key'], $post_id, false );

		return [
			'key'  => (string) $field['key'],
			'keys' => $keys,
			'rows' => is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [],
		];
	}

	/**
	 * The copy's language, null without Polylang.
	 */
	public function lang( int $post_id ): ?string {
		if ( ! $this->polylang ) {
			return null;
		}
		$lang = pll_get_post_language( $post_id );

		return is_string( $lang ) && '' !== $lang ? $lang : null;
	}
}
