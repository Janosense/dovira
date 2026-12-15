<?php

namespace dovira\ContentMcp;

/**
 * Ability `dovira/find-price-rows`: the price rows of the Ukrainian services
 * whose title or description contains a text, each with its one price.
 */
final class FindPriceRows {

	public const NAME = 'dovira/find-price-rows';

	/**
	 * @return array<string, mixed>
	 */
	public static function args(): array {
		return [
			'label'               => 'Пошук рядків цін',
			'description'         => 'Рядки прайсу послуг (українські копії), у назві чи описі яких є текст, без різниці регістру. price — ціна рядка (null — ціни немає, сайт показує телефон); price_page — сторінка ціни, яку називає рядок, або null. Спершу знайдіть тут усі рядки, яких стосується прохання людини; потім усі їхні зміни — одним викликом change-price-rows (service.id і row_index кожного рядка).',
			'category'            => Catalogue::CATEGORY,
			'input_schema'        => [
				'type'                 => 'object',
				'properties'           => [
					'text' => [
						'type'        => 'string',
						'minLength'   => 1,
						'description' => 'Частина назви або опису рядка, напр. «екстрений прийом».',
					],
				] + ReadTools::paging_schema(),
				'required'             => [ 'text' ],
				'additionalProperties' => false,
			],
			'output_schema'       => ReadTools::list_schema(
				[
					'service'     => [
						'type'       => 'object',
						'properties' => [
							'id'    => [ 'type' => 'integer' ],
							'title' => [ 'type' => 'string' ],
						],
					],
					'row_index'   => [ 'type' => 'integer' ],
					'title'       => [ 'type' => 'string' ],
					'description' => [ 'type' => 'string' ],
					'price'       => [ 'type' => [ 'number', 'null' ] ],
					'price_page'  => [ 'type' => [ 'object', 'null' ] ],
				]
			),
			'execute_callback'    => static fn( $input ) => ( new self() )->execute( (array) $input ),
			'permission_callback' => [ self::class, 'can' ],
			'meta'                => ReadTools::meta(),
		];
	}

	public static function can(): bool {
		return Scope::can_read_type( 'service' );
	}

	/**
	 * @param array<string, mixed> $input
	 * @return array{items: list<array<string, mixed>>, total: int, page: int, per_page: int}
	 */
	public function execute( array $input, ?PriceRows $rows = null ): array {
		$found               = ( $rows ?? new PriceRows() )->find( (string) ( $input['text'] ?? '' ) );
		[ $page, $per_page ] = ReadTools::paging( $input );

		return [
			'items'    => array_slice( $found, ( $page - 1 ) * $per_page, $per_page ),
			'total'    => count( $found ),
			'page'     => $page,
			'per_page' => $per_page,
		];
	}
}
