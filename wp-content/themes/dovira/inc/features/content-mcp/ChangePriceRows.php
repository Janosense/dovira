<?php

namespace dovira\ContentMcp;

/**
 * Ability `dovira/change-price-rows`: a list of actions on the price rows of
 * one service or several — change a row's title, description, price or
 * price page, delete a row, move it, add one — shown in one preview and written after
 * one confirmation (`WriteAbility`), planned by `PriceRowActions`.
 */
final class ChangePriceRows extends WriteAbility {

	public const NAME = 'dovira/change-price-rows';

	private PriceRows $rows;

	/** @var array{diff: Diff, writes: array<int, array{key: string, rows: list<array<string, mixed>>}>}|null */
	private ?array $plan = null;

	public function __construct( ?PriceRows $rows = null, ?callable $dump = null ) {
		parent::__construct( $dump );
		$this->rows = $rows ?? new PriceRows();
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function args(): array {
		return [
			'label'               => 'Зміна рядків цін',
			'description'         => 'Змінює рядки прайсу однієї чи кількох послуг одним викликом: actions — список дій, кожна з service_id і row_index (з find-price-rows, від 0) та action: "change" — нові title, description, price (число, більше за 0) або price_page (id сторінки ціни, 0 прибирає її); "delete" — видалити рядок; "move" — поставити рядок на позицію to (від 0: рядок стає на місце рядка, що стояв там); "add" — без row_index: новий рядок на позицію position (від 0: перед рядком, що стояв там; кількість рядків — у кінець) з title, description, price (або без ціни), price_page (або без сторінки) і обов’язково title_ru та description_ru — російський рядок з тією самою ціною та російською копією сторінки. Усі зміни одного прохання людини, хоч у кількох послугах, — одним викликом. Усі позиції — у списках, якими вони є до виклику, хоч би в якому порядку йшли дії; дві дії, що не можуть виконатися разом для одного рядка, або рядок, якого немає, — і не записується нічого. Ціну, сторінку ціни, нові рядки, видалення й перестановку задають в українській копії: російська копія повторює їх на тих самих позиціях, якщо в обох копіях однаково рядків, інакше змінюється лише українська й приходить попередження; текст російського рядка — дія "change" з id російської копії. Спершу викличте без confirmation: повернеться один diff усіх змін і токен; покажіть diff людині й після її згоди викличте з тими самими даними та confirmation.',
			'category'            => Catalogue::CATEGORY,
			'input_schema'        => [
				'type'                 => 'object',
				'properties'           => [
					'actions' => [
						'type'     => 'array',
						'minItems' => 1,
						'items'    => [
							'type'                 => 'object',
							'properties'           => [
								'service_id'  => [
									'type'    => 'integer',
									'minimum' => 1,
								],
								'row_index'   => [
									'type'        => 'integer',
									'minimum'     => 0,
									'description' => 'Для change, delete і move: індекс рядка з find-price-rows, від 0, у списку до виклику.',
								],
								'action'      => [
									'type' => 'string',
									'enum' => PriceRowActions::KINDS,
								],
								'title'       => [ 'type' => 'string' ],
								'description' => [ 'type' => 'string' ],
								'price'       => [
									'type'        => 'number',
									'description' => 'Нова ціна в гривнях, більше за 0.',
								],
								'price_page'  => [
									'type'        => 'integer',
									'minimum'     => 0,
									'description' => 'id української сторінки ціни; 0 — без сторінки.',
								],
								'to'          => [
									'type'        => 'integer',
									'minimum'     => 0,
									'description' => 'Для move: позиція від 0 у списку до виклику.',
								],
								'position'    => [
									'type'        => 'integer',
									'minimum'     => 0,
									'description' => 'Для add: позиція від 0 у списку до виклику — новий рядок стає перед рядком, що стояв там; кількість рядків — у кінець.',
								],
								'title_ru'    => [
									'type'        => 'string',
									'description' => 'Для add: назва нового рядка російською.',
								],
								'description_ru' => [
									'type'        => 'string',
									'description' => 'Для add: опис нового рядка російською (потрібен, якщо є український).',
								],
							],
							'required'             => [ 'service_id', 'action' ],
							'additionalProperties' => false,
						],
					],
				] + self::confirmation_schema(),
				'required'             => [ 'actions' ],
				'additionalProperties' => false,
			],
			'output_schema'       => self::output_schema(),
			'execute_callback'    => static fn( $input ) => ( new self() )->run( (array) $input ),
			'permission_callback' => [ self::class, 'can' ],
			'meta'                => self::meta(),
		];
	}

	/**
	 * Every service named that exists needs `edit_post`; a missing one passes,
	 * so the agent hears "not found".
	 *
	 * @param mixed $input
	 */
	public static function can( $input = null ): bool {
		foreach ( (array) ( ( (array) $input )['actions'] ?? [] ) as $action ) {
			$id = (int) ( ( (array) $action )['service_id'] ?? 0 );
			if ( get_post( $id ) && ! current_user_can( 'edit_post', $id ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * @param array<string, mixed> $payload
	 * @return Diff|\WP_Error
	 */
	protected function preview( array $payload ) {
		$plan = ( new PriceRowActions( $this->rows ) )->plan( (array) ( $payload['actions'] ?? [] ) );
		if ( is_wp_error( $plan ) ) {
			return $plan;
		}

		$this->plan = $plan;

		return $plan['diff'];
	}

	/**
	 * @param array<string, mixed> $payload
	 * @return array{written: list<int>, warnings: list<string>}|\WP_Error
	 */
	protected function write( array $payload ) {
		$plan = $this->plan;
		if ( null === $plan ) {
			$diff = $this->preview( $payload );
			if ( is_wp_error( $diff ) ) {
				return $diff;
			}
			$plan = (array) $this->plan;
		}

		return [
			'written'  => $this->rows->apply( $plan['writes'] ),
			'warnings' => $plan['diff']->warnings(),
		];
	}
}
