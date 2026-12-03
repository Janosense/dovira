<?php

namespace dovira\SiteSearch;

use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * The fields of a price page, and the pages a price row may name as its own.
 */
final class PricePageFields {

	public const TEMPLATE = 'templates/price-page.php';

	/** The subfield of a service's `prices` row. */
	public const ROW_FIELD = 'price_page';

	/**
	 * Callback of `acf/init`. The group is located by the template alone: only
	 * a service can have it, and the connector lists a group by its post type.
	 */
	public static function register(): void {
		$fields = new FieldsBuilder( 'price_page', [
			'title' => __( 'Price page', 'dovira' ),
		] );

		$fields->addTextarea( 'lead', [
			'label' => __( 'Lead text', 'dovira' ),
			'rows'  => 4,
		] );

		$fields->addImage( 'picture', [
			'label' => __( 'Picture', 'dovira' ),
		] );

		$fields->setLocation( 'post_template', '==', self::TEMPLATE );

		acf_add_local_field_group( $fields->build() );
	}

	/**
	 * The query behind the choice of a row's price page: the pages on the
	 * template, in the language of the edited copy.
	 *
	 * @param array<string, mixed> $args    The query ACF is about to make.
	 * @param array<string, mixed> $field   The field.
	 * @param int|string           $post_id The edited post.
	 * @return array<string, mixed>
	 */
	public static function choice_args( array $args, array $field, int|string $post_id ): array {
		$args['meta_query'] = [
			[
				'key'   => '_wp_page_template',
				'value' => self::TEMPLATE,
			],
		];

		$lang = pll_get_post_language( (int) $post_id );
		if ( is_string( $lang ) && '' !== $lang ) {
			$args['lang'] = $lang;
		}

		return $args;
	}
}
