<?php

namespace dovira\Seo;

/**
 * The address every link to the home page prints: the home page of the
 * current language, with a closing slash (docs/DOMAIN.md → Search engines).
 */
final class HomeLink {

	/**
	 * `/` on a Ukrainian page, `/ru/` on a Russian one, as a full address.
	 */
	public static function url(): string {
		return rtrim( (string) pll_home_url(), '/' ) . '/';
	}
}
