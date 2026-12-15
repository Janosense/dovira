<?php

namespace dovira\ContentMcp;

use dovira\PriceList\RowPrice;

/**
 * Plans a list of actions on the price rows of one service or several —
 * change a row, delete it, move it, add one — as one diff and one write per touched
 * copy (DECISIONS 2026-12-15 — [price-list] The connector changes a price
 * list through one tool that takes a list of actions). Nothing is written
 * here; `PriceRows::apply()` writes the plan.
 *
 * - Every position (`row_index`, a move's `to`) means the lists as they are
 *   before the call, whatever the order of the actions.
 * - A moved row takes the place the row at `to` had before the call: before
 *   it when moving up, after it when moving down.
 * - An added row stands before the row that held its `position` before the
 *   call (last when `position` is the list's length), after any row moved
 *   to the same place; added rows of one place keep the order of the call.
 *   Its Russian row gets the Russian texts, the same price and the price
 *   page's Russian copy.
 * - `title` / `description` change only the copy the action names.
 * - A price, a price page, a delete, a move and an add are given on the
 *   Ukrainian copy and follow into the Russian copy's row of the same
 *   position when both copies have as many rows; otherwise, or without a
 *   Russian copy, the Ukrainian copy alone is written and the diff warns.
 *   On a Russian copy they are refused. Where the copies are paired, an add
 *   without the Russian title (or description, when the Ukrainian one has
 *   one) refuses the call.
 * - A missing service or row, or two actions that cannot both hold for one
 *   row, refuse the whole call.
 */
final class PriceRowActions {

	public const KINDS = [ 'change', 'delete', 'move', 'add' ];

	public const FIELDS = [ 'title', 'description', 'price', 'price_page' ];

	private PriceRows $rows;

	/**
	 * The copies the call touches, by post id, in the order first touched.
	 *
	 * @var array<int, array{id: int, lang: string|null, key: string, keys: array<string, string>, original: list<array<string, mixed>>, rows: list<array<string, mixed>>, fields: array<int, list<string>>, deleted: array<int, true>, moves: array<int, int>, prices: array<int, int|float|string>, pages: array<int, int>, adds: list<array{n: int, position: int, action: array<string, mixed>, row: array<string, mixed>}>}>
	 */
	private array $copies = [];

	public function __construct( ?PriceRows $rows = null ) {
		$this->rows = $rows ?? new PriceRows();
	}

	/**
	 * @param array<int|string, mixed> $actions
	 * @return array{diff: Diff, writes: array<int, array{key: string, rows: list<array<string, mixed>>}>}|\WP_Error
	 */
	public function plan( array $actions ) {
		$this->copies = [];
		if ( [] === $actions ) {
			return new \WP_Error( 'dovira_nothing_to_change', 'Передайте хоча б одну дію з рядками цін.' );
		}

		$diff = new Diff();

		foreach ( array_values( $actions ) as $index => $action ) {
			$taken = $this->take( $index + 1, $action, $diff );
			if ( is_wp_error( $taken ) ) {
				return $taken;
			}
		}

		foreach ( array_keys( $this->copies ) as $id ) {
			$followed = $this->follow( $id, $diff );
			if ( is_wp_error( $followed ) ) {
				return $followed;
			}
		}

		$writes = [];
		foreach ( $this->copies as $id => $copy ) {
			$rows = $this->ordered( $copy, $diff );
			if ( $rows !== $copy['original'] ) {
				$writes[ $id ] = [
					'key'  => $copy['key'],
					'rows' => $rows,
				];
			}
		}

		return [
			'diff'   => $diff,
			'writes' => $writes,
		];
	}

	/**
	 * Validates one action and applies it to its copy's plan.
	 *
	 * @param mixed $action
	 * @return true|\WP_Error
	 */
	private function take( int $n, $action, Diff $diff ) {
		if ( ! is_array( $action ) ) {
			return self::error( $n, 'dovira_price_action_invalid', 'дія — об’єкт {service_id, row_index, action, …}.' );
		}

		$kind = $action['action'] ?? null;
		if ( ! in_array( $kind, self::KINDS, true ) ) {
			return self::error( $n, 'dovira_price_action_invalid', 'action — change, delete, move або add.' );
		}

		$id   = (int) ( $action['service_id'] ?? 0 );
		$copy = $this->copy( $id );
		if ( is_wp_error( $copy ) ) {
			return self::error( $n, (string) $copy->get_error_code(), $copy->get_error_message() );
		}

		$count   = count( $copy['original'] );
		$russian = null !== $copy['lang'] && PriceRows::SOURCE !== $copy['lang'];
		if ( $russian && 'change' !== $kind ) {
			return self::error( $n, 'dovira_price_row_order_in_source', 'рядки додають, видаляють і переставляють в українській копії послуги — російська повторює її сама.' );
		}

		if ( 'add' === $kind ) {
			return $this->add( $n, $this->copies[ $id ], $action, $diff );
		}

		$row = (int) ( $action['row_index'] ?? -1 );
		if ( ! array_key_exists( 'row_index', $action ) || $row < 0 || $row >= $count ) {
			return self::error( $n, 'dovira_price_row_missing', sprintf( 'у послуги %d немає рядка цін з індексом %d (рядків: %d).', $id, $row, $count ) );
		}

		$state = &$this->copies[ $id ];

		if ( 'delete' === $kind ) {
			if ( ! empty( $state['fields'][ $row ] ) || isset( $state['moves'][ $row ] ) || isset( $state['deleted'][ $row ] ) ) {
				return self::conflict( $n, $id, $row );
			}
			$state['deleted'][ $row ] = true;
			return true;
		}

		if ( 'move' === $kind ) {
			$to = $action['to'] ?? null;
			if ( ! is_int( $to ) || $to < 0 || $to >= $count ) {
				return self::error( $n, 'dovira_price_row_missing', sprintf( 'to — позиція від 0 до %d у послузі %d.', $count - 1, $id ) );
			}
			if ( isset( $state['moves'][ $row ] ) || isset( $state['deleted'][ $row ] ) ) {
				return self::conflict( $n, $id, $row );
			}
			if ( in_array( $to, $state['moves'], true ) ) {
				return self::error( $n, 'dovira_price_actions_conflict', sprintf( 'у послузі %d на позицію %d переставлено два рядки.', $id, $to ) );
			}
			$state['moves'][ $row ] = $to;
			return true;
		}

		return $this->change( $n, $state, $row, $action, $diff );
	}

	/**
	 * A new row at a position of the list before the call.
	 *
	 * @param array<string, mixed> $state  The copy's plan, changed in place.
	 * @param array<string, mixed> $action
	 * @return true|\WP_Error
	 */
	private function add( int $n, array &$state, array $action, Diff $diff ) {
		$count    = count( $state['original'] );
		$position = $action['position'] ?? null;
		if ( ! is_int( $position ) || $position < 0 || $position > $count ) {
			return self::error( $n, 'dovira_price_row_missing', sprintf( 'position — від 0 до %d у послузі %d (%d — після останнього рядка).', $count, $state['id'], $count ) );
		}

		$title = $action['title'] ?? '';
		if ( ! is_string( $title ) || '' === trim( $title ) ) {
			return self::error( $n, 'dovira_price_row_title_missing', 'у нового рядка має бути title.' );
		}

		$price = $action['price'] ?? null;
		if ( null !== $price && ( ! is_numeric( $price ) || 0 >= $price ) ) {
			return self::error( $n, 'dovira_price_invalid', 'ціна — число, більше за 0, або її немає.' );
		}

		$page = (int) ( $action['price_page'] ?? 0 );
		$valid = $this->rows->price_page( $page, $state['lang'] );
		if ( is_wp_error( $valid ) ) {
			return self::error( $n, (string) $valid->get_error_code(), $valid->get_error_message() );
		}
		$post = $page > 0 ? get_post( $page ) : null;
		if ( is_object( $post ) && 'publish' !== $post->post_status ) {
			$diff->warn( sprintf( 'Сторінка %d не опублікована — рядок матиме посилання на неї лише після публікації.', $page ) );
		}

		$state['adds'][] = [
			'n'        => $n,
			'position' => $position,
			'action'   => $action,
			'row'      => self::new_row( $state['keys'], $title, (string) ( $action['description'] ?? '' ), $price, $page ),
		];

		return true;
	}

	/**
	 * A row as stored, keyed by field key: every sub-field the repeater has,
	 * the four of a price row set.
	 *
	 * @param array<string, string>  $keys
	 * @param int|float|string|null $price
	 * @return array<string, mixed>
	 */
	private static function new_row( array $keys, string $title, string $description, $price, int $page ): array {
		$values = [
			'title'       => $title,
			'description' => $description,
			'price'       => null === $price ? '' : (string) ( 0 + $price ),
			'price_page'  => $page > 0 ? (string) $page : '',
		];

		$row = [];
		foreach ( $keys as $name => $key ) {
			$row[ $key ] = $values[ $name ] ?? '';
		}

		return $row;
	}

	/**
	 * A change of a row's title, description, price or price page.
	 *
	 * @param array<string, mixed> $state  The copy's plan, changed in place.
	 * @param array<string, mixed> $action
	 * @return true|\WP_Error
	 */
	private function change( int $n, array &$state, int $row, array $action, Diff $diff ) {
		$id      = (int) $state['id'];
		$lang    = $state['lang'];
		$changes = array_intersect_key( $action, array_flip( self::FIELDS ) );
		if ( [] === $changes ) {
			return self::error( $n, 'dovira_nothing_to_change', 'вкажіть title, description, price або price_page.' );
		}
		if ( isset( $state['deleted'][ $row ] ) ) {
			return self::conflict( $n, $id, $row );
		}
		foreach ( array_keys( $changes ) as $name ) {
			if ( in_array( $name, $state['fields'][ $row ] ?? [], true ) ) {
				return self::conflict( $n, $id, $row );
			}
		}

		$russian = null !== $lang && PriceRows::SOURCE !== $lang;
		if ( array_key_exists( 'price', $changes ) ) {
			if ( ! is_numeric( $changes['price'] ) || 0 >= $changes['price'] ) {
				return self::error( $n, 'dovira_price_invalid', 'ціна — число, більше за 0.' );
			}
			if ( $russian ) {
				return self::error( $n, 'dovira_price_in_source', 'ціну змінюють в українській копії послуги — у російську вона переноситься сама.' );
			}
		}

		$page = array_key_exists( 'price_page', $changes ) ? (int) $changes['price_page'] : null;
		if ( null !== $page ) {
			if ( $russian ) {
				return self::error( $n, 'dovira_price_page_in_source', 'сторінку ціни називають у рядку української копії послуги — російський рядок отримує її російську копію сам.' );
			}
			$valid = $this->rows->price_page( $page, $lang );
			if ( is_wp_error( $valid ) ) {
				return self::error( $n, (string) $valid->get_error_code(), $valid->get_error_message() );
			}
		}

		$copy  = [
			'key'  => $state['key'],
			'keys' => $state['keys'],
			'rows' => $state['rows'],
		];
		$field = sprintf( 'prices[%d]', $row );

		foreach ( [ 'title', 'description' ] as $name ) {
			if ( array_key_exists( $name, $changes ) && isset( $state['keys'][ $name ] ) ) {
				$key = $state['keys'][ $name ];
				$to  = (string) $changes[ $name ];
				$diff->add( $id, $lang, "{$field}.{$name}", (string) ( $state['rows'][ $row ][ $key ] ?? '' ), $to );
				$state['rows'][ $row ][ $key ] = $to;
			}
		}

		if ( array_key_exists( 'price', $changes ) ) {
			$priced = $this->rows->set_price( $copy, $state['rows'][ $row ], $changes['price'] );
			if ( is_wp_error( $priced ) ) {
				return self::error( $n, (string) $priced->get_error_code(), $priced->get_error_message() );
			}
			$diff->add( $id, $lang, "{$field}.price", $priced['from'], $priced['to'] );
			$state['rows'][ $row ]   = $priced['row'];
			$state['prices'][ $row ] = $changes['price'];
		}

		if ( null !== $page ) {
			$named = $this->rows->set_page( $copy, $state['rows'][ $row ], $page );
			if ( is_wp_error( $named ) ) {
				return self::error( $n, (string) $named->get_error_code(), $named->get_error_message() );
			}
			$diff->add( $id, $lang, "{$field}.price_page", $named['from'], $named['to'] );
			$state['rows'][ $row ]  = $named['row'];
			$state['pages'][ $row ] = $page;

			$post = get_post( $page );
			if ( $page > 0 && is_object( $post ) && 'publish' !== $post->post_status ) {
				$diff->warn( sprintf( 'Сторінка %d не опублікована — рядок матиме посилання на неї лише після публікації.', $page ) );
			}
		}

		$state['fields'][ $row ] = array_merge( $state['fields'][ $row ] ?? [], array_keys( $changes ) );

		return true;
	}

	/**
	 * What the Ukrainian copy's actions carry into its Russian copy: the
	 * prices, the pages' Russian copies, the deletes and the moves, at the
	 * same positions — or a warning when the copies differ in rows.
	 *
	 * @return true|\WP_Error
	 */
	private function follow( int $id, Diff $diff ) {
		$source = $this->copies[ $id ];
		if ( PriceRows::SOURCE !== $source['lang'] ) {
			return true;
		}

		$what = array_filter(
			[
				[] !== $source['prices'] ? 'ціну' : '',
				[] !== $source['pages'] ? 'сторінку ціни' : '',
				[] !== $source['deleted'] ? 'видалення рядків' : '',
				[] !== $source['moves'] ? 'порядок рядків' : '',
				[] !== $source['adds'] ? 'нові рядки' : '',
			]
		);
		if ( [] === $what ) {
			return true;
		}
		$what = implode( ', ', $what );

		$copy_id = (int) pll_get_post( $id, PriceRows::COPY );
		if ( $copy_id <= 0 || $copy_id === $id ) {
			if ( [] !== $source['adds'] ) {
				$diff->warn( sprintf( 'Послуга %d не має російської копії — нові рядки додано лише в українську.', $id ) );
			}
			return true;
		}

		if ( ! current_user_can( 'edit_post', $copy_id ) ) {
			$diff->warn( sprintf( 'Російську копію (id %d) вам не можна редагувати — %s змінено лише в українській.', $copy_id, $what ) );
			return true;
		}

		$copy = $this->copy( $copy_id );
		$rows = is_wp_error( $copy ) ? 0 : count( $copy['original'] );
		if ( is_wp_error( $copy ) || count( $source['original'] ) !== $rows ) {
			$diff->warn(
				sprintf(
					'Російська копія (id %d) має %d рядків цін, українська — %d: %s змінено лише в українській, російську перевірте вручну.',
					$copy_id,
					$rows,
					count( $source['original'] ),
					$what
				)
			);
			return true;
		}

		$state = &$this->copies[ $copy_id ];
		$plain = [
			'key'  => $state['key'],
			'keys' => $state['keys'],
			'rows' => $state['rows'],
		];

		foreach ( $source['prices'] as $row => $price ) {
			$priced = $this->rows->set_price( $plain, $state['rows'][ $row ], $price );
			if ( is_wp_error( $priced ) ) {
				$diff->warn( sprintf( 'Російська копія (id %d): %s Ціну змінено лише в українській.', $copy_id, $priced->get_error_message() ) );
				continue;
			}
			$diff->add( $copy_id, PriceRows::COPY, sprintf( 'prices[%d].price', $row ), $priced['from'], $priced['to'] );
			$state['rows'][ $row ] = $priced['row'];
		}

		foreach ( $source['pages'] as $row => $page ) {
			$page_copy = $page > 0 ? PriceRows::page_copy( $page ) : 0;
			if ( $page > 0 && 0 === $page_copy ) {
				$diff->warn( sprintf( 'Сторінка %d не має російської копії — російський рядок лишиться без сторінки; після create-translation назвіть її в рядку ще раз.', $page ) );
			}
			$named = $this->rows->set_page( $plain, $state['rows'][ $row ], $page_copy );
			if ( is_wp_error( $named ) ) {
				$diff->warn( sprintf( 'Російська копія (id %d): %s', $copy_id, $named->get_error_message() ) );
				continue;
			}
			$diff->add( $copy_id, PriceRows::COPY, sprintf( 'prices[%d].price_page', $row ), $named['from'], $named['to'] );
			$state['rows'][ $row ] = $named['row'];
		}

		foreach ( array_keys( $source['deleted'] ) as $row ) {
			if ( ! empty( $state['fields'][ $row ] ) ) {
				return new \WP_Error(
					'dovira_price_actions_conflict',
					sprintf( 'Рядок %d російської копії (id %d) і змінюється, і видаляється разом з українським — нічого не записано.', $row, $copy_id )
				);
			}
			$state['deleted'][ $row ] = true;
		}
		$state['moves'] = $source['moves'];

		foreach ( $source['adds'] as $add ) {
			$action = $add['action'];
			$title  = $action['title_ru'] ?? '';
			if ( ! is_string( $title ) || '' === trim( $title ) ) {
				return self::error( $add['n'], 'dovira_price_row_russian_missing', sprintf( 'у послуги є російська копія (id %d) з тими самими рядками — дайте новому рядку title_ru і description_ru.', $copy_id ) );
			}
			$description = $action['description_ru'] ?? '';
			if ( '' !== trim( (string) ( $action['description'] ?? '' ) ) && ( ! is_string( $description ) || '' === trim( $description ) ) ) {
				return self::error( $add['n'], 'dovira_price_row_russian_missing', 'у нового рядка є український опис — дайте й description_ru.' );
			}

			$page      = (int) ( $action['price_page'] ?? 0 );
			$page_copy = $page > 0 ? PriceRows::page_copy( $page ) : 0;
			if ( $page > 0 && 0 === $page_copy ) {
				$diff->warn( sprintf( 'Сторінка %d не має російської копії — російський рядок лишиться без сторінки; після create-translation назвіть її в рядку ще раз.', $page ) );
			}

			$state['adds'][] = [
				'n'        => $add['n'],
				'position' => $add['position'],
				'action'   => $action,
				'row'      => self::new_row( $state['keys'], $title, (string) $description, $action['price'] ?? null, $page_copy ),
			];
		}

		return true;
	}

	/**
	 * The copy's rows in their new order, without the deleted ones; the
	 * deletes and the moves go into the diff.
	 *
	 * @param array<string, mixed> $copy
	 * @return list<array<string, mixed>>
	 */
	private function ordered( array $copy, Diff $diff ): array {
		$places = [];
		foreach ( array_keys( $copy['rows'] ) as $row ) {
			if ( isset( $copy['deleted'][ $row ] ) ) {
				continue;
			}
			$to       = $copy['moves'][ $row ] ?? $row;
			$place    = $to < $row ? $to - 0.5 : ( $to > $row ? $to + 0.5 : (float) $row );
			$places[] = [ $place, 0, $to, $row, $copy['rows'][ $row ], $row ];
		}
		foreach ( $copy['adds'] as $k => $add ) {
			$places[] = [ $add['position'] - 0.5, 1, $add['n'], $k, $add['row'], null ];
		}
		usort( $places, static fn( array $a, array $b ): int => [ $a[0], $a[1], $a[2], $a[3] ] <=> [ $b[0], $b[1], $b[2], $b[3] ] );

		foreach ( array_keys( $copy['deleted'] ) as $row ) {
			$diff->add( $copy['id'], $copy['lang'], sprintf( 'prices[%d]', $row ), $this->shown( $copy, $copy['original'][ $row ] ), null );
		}

		$from = array_column( $places, 5 );
		foreach ( $copy['moves'] as $row => $to ) {
			$diff->add( $copy['id'], $copy['lang'], sprintf( 'prices[%d].position', $row ), $row, (int) array_search( $row, $from, true ) );
		}

		foreach ( $places as $at => $place ) {
			if ( null === $place[5] ) {
				$diff->add( $copy['id'], $copy['lang'], 'prices.added', null, [ 'position' => $at ] + $this->shown( $copy, $place[4] ) + [ 'description' => (string) ( $place[4][ $copy['keys']['description'] ?? '' ] ?? '' ), 'price_page' => PriceRows::page_shown( $place[4][ $copy['keys']['price_page'] ?? '' ] ?? 0 ) ] );
			}
		}

		return array_column( $places, 4 );
	}

	/**
	 * A row as a delete shows it.
	 *
	 * @param array<string, mixed> $copy
	 * @param array<string, mixed> $row
	 * @return array{title: string, price: int|float|null}
	 */
	private function shown( array $copy, array $row ): array {
		return [
			'title' => (string) ( $row[ $copy['keys']['title'] ?? '' ] ?? '' ),
			'price' => RowPrice::of( [ 'price' => $row[ $copy['keys']['price'] ?? '' ] ?? null ] ),
		];
	}

	/**
	 * The plan of one service copy, read once.
	 *
	 * @return array<string, mixed>|\WP_Error
	 */
	private function copy( int $id ) {
		if ( isset( $this->copies[ $id ] ) ) {
			return $this->copies[ $id ];
		}

		$post = get_post( $id );
		if ( ! $post ) {
			return new \WP_Error( 'dovira_post_not_found', sprintf( 'запису з id %d немає.', $id ) );
		}
		if ( 'service' !== $post->post_type ) {
			return new \WP_Error( 'dovira_not_a_service', sprintf( 'запис %d — не послуга; ціни є лише в послуг.', $id ) );
		}

		$repeater = $this->rows->repeater( $id );
		if ( is_wp_error( $repeater ) ) {
			return $repeater;
		}

		$this->copies[ $id ] = [
			'id'       => $id,
			'lang'     => $this->rows->lang( $id ),
			'key'      => $repeater['key'],
			'keys'     => $repeater['keys'],
			'original' => $repeater['rows'],
			'rows'     => $repeater['rows'],
			'fields'   => [],
			'deleted'  => [],
			'moves'    => [],
			'prices'   => [],
			'pages'    => [],
			'adds'     => [],
		];

		return $this->copies[ $id ];
	}

	private static function conflict( int $n, int $id, int $row ): \WP_Error {
		return self::error( $n, 'dovira_price_actions_conflict', sprintf( 'рядок %d послуги %d уже має дію, з якою ця не може виконатися разом (видалити й змінити, двічі переставити, двічі змінити те саме поле) — нічого не записано.', $row, $id ) );
	}

	private static function error( int $n, string $code, string $message ): \WP_Error {
		return new \WP_Error( $code, sprintf( 'Дія %d: %s', $n, $message ) );
	}
}
