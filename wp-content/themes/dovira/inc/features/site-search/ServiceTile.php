<?php

namespace dovira\SiteSearch;

/**
 * A service as a tile of the results page.
 */
final class ServiceTile {

	/**
	 * @param object $service    The post.
	 * @param string $url        Where the tile leads.
	 * @param string $attributes What ResultLink prints of a found service; '' where it is only offered.
	 */
	public static function html( object $service, string $url, string $attributes = '' ): string {
		$cover  = dovira_get_acf_field( 'image', $service->ID );
		$prices = dovira_get_acf_field( 'prices', $service->ID );
		$title  = (string) $service->post_title;

		return sprintf(
			'<li class="services__item"%s><a href="%s" class="services__link">%s<span class="services__counter">%s %d</span>'
			. '<h3 class="heading heading--h6 services__title">%s</h3><span class="button button--black-border services__cta">%s</span></a></li>',
			$attributes,
			esc_url( $url ),
			wp_get_attachment_image(
				(int) ( $cover['id'] ?? 0 ),
				'full',
				false,
				[
					'class' => 'services__image',
					'alt'   => dovira_translate_string( 'Veterinary clinic' ) . ': ' . $title,
				]
			),
			esc_html( dovira_translate_string( 'Services:' ) ),
			is_countable( $prices ) ? count( $prices ) : 0,
			esc_html( $title ),
			esc_html( dovira_translate_string( 'More' ) )
		);
	}
}
