<?php

namespace dovira\CityPopup;

/**
 * The admin city strip (docs/features/city-popup/FEATURE.md → UI): a thin bar
 * fixed to the bottom of every wp-admin screen that names this install's city,
 * so staff see at a glance which city site they are editing.
 *
 * The city comes from Sites (the site URL only), the name from the list the
 * city question uses; the name stays Ukrainian whatever the admin language.
 * Decoration only: hidden from screen readers, the mouse passes through it
 * (source/styles/features/city-popup/admin-strip.css).
 */
final class AdminStrip {

	/** How often the name is repeated: enough to fill a very wide screen at the strip's small size. */
	private const REPEAT = 100;

	public function __construct( private Sites $sites ) {
	}

	/**
	 * The admin_footer and login_footer callback.
	 */
	public static function print(): void {
		( new self( new Sites( home_url() ) ) )->render();
	}

	/**
	 * The login_enqueue_scripts callback: the strip's styles, which reach admin
	 * screens through admin.css. In development the Vite server compiles the
	 * file, as for the block editor's styles.
	 */
	public static function enqueue_on_login(): void {
		if ( wp_get_environment_type() === 'development' ) {
			wp_enqueue_style( 'dovira-city-strip', VITE_SERVER . '/source/styles/features/city-popup/admin-strip.css?direct', [], null );

			return;
		}

		wp_enqueue_style( 'dovira-city-strip', starter_theme_vite_asset( 'source/scripts/features/city-popup/login.css' ), [], wp_get_theme()->get( 'Version' ) );
	}

	public function render(): void {
		$city = $this->sites->city();
		$name = '<span class="city-strip__name">' . esc_html( Dialog::CITIES[ $city ] ) . '</span>';
		?>
<div class="city-strip city-strip--<?= esc_attr( $city ); ?>" aria-hidden="true"><?= str_repeat( $name, self::REPEAT ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></div>
		<?php
	}
}
