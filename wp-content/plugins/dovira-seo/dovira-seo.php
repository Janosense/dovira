<?php
/**
 * Plugin Name:       Dovira SEO — пошук і ІІ-асистенти
 * Plugin URI:        https://dovira.vet/
 * Description:       Відкриває сайт для ІІ-пошуку (robots.txt, /llms.txt), дає правильну розмітку schema.org для кожної клініки, ховає з індексу заявки кандидатів (/applications/) і сторінки авторів, вимикає показ PHP-попереджень відвідувачам, виправляє «цілодобова» на сайті Києва.
 * Version:           1.1.1
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Dovira
 * License:           GPL-2.0-or-later
 * Text Domain:       dovira-seo
 *
 * One file, no settings, stores nothing. Works on both sites (dovira.vet and
 * kyiv.dovira.vet): the host decides which clinic data is used. Deactivate to undo.
 */

if (!defined('ABSPATH')) {
	exit;
}

define('DOVIRA_SEO_VERSION', '1.1.1');
/* Where new versions are published (public R2 bucket, code only). */
define('DOVIRA_SEO_UPDATE_URL', 'https://pub-50172c383c834d88b999076eed16c3be.r2.dev/dovira-seo/info.json');

/* Visitors never see PHP warnings (they leaked the server path into sitemaps). */
if (!(defined('WP_DEBUG_DISPLAY') && WP_DEBUG_DISPLAY && defined('WP_DEBUG') && WP_DEBUG)) {
	@ini_set('display_errors', '0');
}

/** 'kyiv' on kyiv.dovira.vet, otherwise 'kharkiv'. */
function dovira_seo_site()
{
	$host = (string) parse_url(home_url('/'), PHP_URL_HOST);
	return strpos($host, 'kyiv.') === 0 ? 'kyiv' : 'kharkiv';
}

function dovira_seo_clinics()
{
	$daily = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
	return array(
		'kharkiv-klochkivska' => array(
			'site'    => 'kharkiv',
			'types'   => array('VeterinaryCare', 'EmergencyService'),
			'name'    => 'Довіра — ветеринарна клініка, Клочківська (цілодобово)',
			'url'     => 'https://dovira.vet/',
			'phones'  => array('+380680793982', '+380666927923', '+380633942908', '+380937693320'),
			'street'  => 'вул. Клочківська, 191Д',
			'city'    => 'Харків',
			'region'  => 'Харківська область',
			'postal'  => '',
			'lat'     => 50.0142056,
			'lng'     => 36.2145639,
			'map'     => 'https://maps.app.goo.gl/tmZbzSYBn1o3T2Nq8',
			'hours'   => array(array('days' => $daily, 'opens' => '00:00', 'closes' => '23:59')),
			'same_as' => array('https://www.instagram.com/dovira_kharkiv/'),
		),
		'kharkiv-peremohy' => array(
			'site'    => 'kharkiv',
			'types'   => array('VeterinaryCare'),
			'name'    => 'Довіра — ветеринарна клініка, просп. Перемоги',
			'url'     => 'https://dovira.vet/',
			'phones'  => array('+380930092009'),
			'street'  => 'просп. Перемоги, 53-А',
			'city'    => 'Харків',
			'region'  => 'Харківська область',
			'postal'  => '61000',
			'lat'     => 50.053435,
			'lng'     => 36.1942843,
			'map'     => 'https://maps.app.goo.gl/xgx2QfuVw6nFSy9X8',
			'hours'   => array(array('days' => $daily, 'opens' => '09:00', 'closes' => '20:00')),
			'same_as' => array('https://www.instagram.com/dovira_kharkiv/'),
		),
		'kyiv-zdanovskoi' => array(
			'site'    => 'kyiv',
			'types'   => array('VeterinaryCare'),
			'name'    => 'Довіра — ветеринарна клініка, Київ',
			'url'     => 'https://kyiv.dovira.vet/',
			'phones'  => array('+380971112209', '+380636727324'),
			'street'  => 'вул. Юлії Здановської, 58',
			'city'    => 'Київ',
			'region'  => 'Київ',
			'postal'  => '',
			'lat'     => 50.383884,
			'lng'     => 30.4610865,
			'map'     => 'https://maps.app.goo.gl/n68r23QexfcyFRy37',
			'hours'   => array(array('days' => $daily, 'opens' => '09:00', 'closes' => '21:00')),
			'same_as' => array('https://www.instagram.com/dovira_kyiv'),
		),
	);
}

/* ---------- robots.txt ---------- */

add_filter('robots_txt', function ($output, $public) {
	if (!$public) {
		return $output;
	}
	$lines   = array();
	$lines[] = '';
	$lines[] = '# Dovira SEO: AI search and assistants may read the site';
	foreach (array('OAI-SearchBot', 'ChatGPT-User', 'GPTBot', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended') as $bot) {
		$lines[] = 'User-agent: ' . $bot;
	}
	$lines[] = 'Allow: /';
	$lines[] = 'Disallow: /wp-admin/';
	$lines[] = 'Disallow: /applications/';
	$lines[] = 'Disallow: /ru/applications/';
	$lines[] = '';
	$lines[] = 'User-agent: *';
	$lines[] = 'Disallow: /applications/';
	$lines[] = 'Disallow: /ru/applications/';
	$lines[] = 'Disallow: /?s=';
	$lines[] = '';
	$lines[] = 'Sitemap: ' . home_url('/wp-sitemap.xml');
	return rtrim($output) . "\n" . implode("\n", $lines) . "\n";
}, 99, 2);

/* ---------- sitemap: no applicants, no authors ---------- */

/** Post types that hold vacancy applications (slug /applications/). */
function dovira_seo_application_types()
{
	$out = array();
	foreach (get_post_types(array(), 'objects') as $name => $pt) {
		$slug = (is_array($pt->rewrite) && isset($pt->rewrite['slug'])) ? trim($pt->rewrite['slug'], '/') : '';
		if ($name === 'application' || $name === 'applications' || $slug === 'applications') {
			$out[] = $name;
		}
	}
	return $out;
}

add_filter('wp_sitemaps_post_types', function ($types) {
	foreach (dovira_seo_application_types() as $t) {
		unset($types[$t]);
	}
	return $types;
});

add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
	return $name === 'users' ? false : $provider;
}, 10, 2);

/* Category and city archives are noindex (Yoast): keep them out of the sitemap. */
add_filter('wp_sitemaps_taxonomies', function ($taxonomies) {
	unset($taxonomies['category'], $taxonomies['service-city'], $taxonomies['post_tag']);
	return $taxonomies;
});

/* The Kyiv site carries copies of the Kharkiv staff pages: point them to dovira.vet. */
function dovira_seo_is_kyiv_staff_copy()
{
	return dovira_seo_site() === 'kyiv' && is_singular('employee');
}
add_filter('wp_sitemaps_post_types', function ($types) {
	if (dovira_seo_site() === 'kyiv' && !defined('DOVIRA_SEO_KYIV_OWN_TEAM')) {
		unset($types['employee']);
	}
	return $types;
}, 20);
add_filter('wpseo_canonical', function ($url) {
	if (dovira_seo_is_kyiv_staff_copy() && !defined('DOVIRA_SEO_KYIV_OWN_TEAM')) {
		$path = (string) parse_url((string) get_permalink(), PHP_URL_PATH);
		return 'https://dovira.vet' . $path;
	}
	return $url;
}, 99);

/* Yoast sitemaps, if someone turns them on later. */
add_filter('wpseo_sitemap_exclude_post_type', function ($excluded, $post_type) {
	return in_array($post_type, dovira_seo_application_types(), true) ? true : $excluded;
}, 10, 2);
add_filter('wpseo_sitemap_exclude_author', '__return_empty_array');

/* Applications are private: 404 for visitors, noindex always. */
add_action('template_redirect', function () {
	$types = dovira_seo_application_types();
	if (!$types || current_user_can('edit_posts')) {
		return;
	}
	if (is_singular($types) || is_post_type_archive($types)) {
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		nocache_headers();
	}
}, 1);

add_filter('wp_robots', function ($robots) {
	$types = dovira_seo_application_types();
	if (is_author() || ($types && (is_singular($types) || is_post_type_archive($types)))) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset($robots['index'], $robots['max-image-preview']);
	}
	return $robots;
});
add_filter('wpseo_robots', function ($value) {
	$types = dovira_seo_application_types();
	if (is_author() || ($types && (is_singular($types) || is_post_type_archive($types)))) {
		return 'noindex, follow';
	}
	return $value;
});

/* ---------- /llms.txt ---------- */

add_action('parse_request', function ($wp) {
	$path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
	if ($path !== '/llms.txt') {
		return;
	}
	status_header(200);
	header('Content-Type: text/plain; charset=utf-8');
	header('Cache-Control: public, max-age=3600');
	header('X-Robots-Tag: noindex');
	echo dovira_seo_llms_txt();
	exit;
}, 0);

function dovira_seo_llms_txt()
{
	$site = dovira_seo_site();
	$out  = array();
	if ($site === 'kyiv') {
		$out[] = '# Довіра — ветеринарна клініка в Києві';
		$out[] = '';
		$out[] = '> Ветеринарна клініка «Довіра» в Києві (вул. Юлії Здановської, 58, праворуч від ПриватБанку). Працює щодня з 9:00 до 21:00. Записатися: +380 97 111 22 09, +380 63 672 73 24 або через форму на сайті.';
	} else {
		$out[] = '# Довіра — ветеринарні клініки в Харкові';
		$out[] = '';
		$out[] = '> Мережа ветеринарних клінік «Довіра» в Харкові. Клініка на Клочківській, 191Д працює цілодобово, 24/7, зі стаціонаром і невідкладною допомогою. Клініка на просп. Перемоги, 53-А працює щодня з 9:00 до 20:00. Записатися: +380 68 079 39 82 (цілодобово) або через форму на сайті.';
	}
	$out[] = '';
	$out[] = '## Клініки';
	$out[] = '';
	foreach (dovira_seo_clinics() as $c) {
		if ($c['site'] !== $site) {
			continue;
		}
		$h = $c['hours'][0];
		$hours = ($h['opens'] === '00:00' && $h['closes'] === '23:59') ? 'цілодобово, без вихідних' : 'щодня ' . $h['opens'] . '–' . $h['closes'];
		$out[] = '- ' . $c['street'] . ', ' . $c['city'] . ' — ' . $hours . '; тел. ' . implode(', ', $c['phones']) . '; мапа: ' . $c['map'];
	}
	if ($site === 'kharkiv') {
		$out[] = '- Під час відключень світла на Клочківській працює резервний номер +380 93 769 33 20.';
		$out[] = '- Київська клініка: https://kyiv.dovira.vet/';
	} else {
		$out[] = '- Цілодобові клініки мережі — у Харкові: https://dovira.vet/';
	}
	$out[] = '';
	$out[] = '## Сторінки';
	$out[] = '';
	$out[] = '- [Головна](' . home_url('/') . '): послуги, лікарі, запис на прийом';
	foreach (array('services' => 'Послуги', 'doctors' => 'Лікарі', 'prices' => 'Ціни', 'contacts' => 'Контакти') as $slug => $title) {
		$page = get_page_by_path($slug);
		if ($page && $page->post_status === 'publish') {
			$out[] = '- [' . $title . '](' . get_permalink($page) . ')';
		}
	}
	$out[] = '- [Карта сайту](' . home_url('/wp-sitemap.xml') . ')';
	$out[] = '';
	$out[] = '## Як записатися';
	$out[] = '';
	$out[] = 'Зателефонуйте за номером клініки або залиште заявку у формі на сайті — адміністратор передзвонить і підбере час. У невідкладному стані тварини везіть її одразу на Клочківську, 191Д (Харків, 24/7).';
	return implode("\n", $out) . "\n";
}

/* ---------- schema.org ---------- */

/* Drop the theme's own VeterinaryCare block (no brand, no geo, invalid hours); Yoast's graph stays. */
add_action('template_redirect', function () {
	if (is_admin() || wp_doing_ajax() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	ob_start(function ($html) {
		return preg_replace_callback(
			'#<script\b(?![^>]*(?:yoast-schema-graph|dovira-seo-schema))[^>]*type=["\']application/ld\+json["\'][^>]*>(.*?)</script>\s*#is',
			function ($m) {
				return (stripos($m[1], 'VeterinaryCare') !== false && strpos($m[1], '"@id":"https://dovira.vet/#org"') === false && strpos($m[1], '"@id":"https:\/\/dovira.vet\/#org"') === false) ? '' : $m[0];
			},
			$html
		);
	});
}, 2);

add_action('wp_head', function () {
	if (!is_front_page() && !is_page(array('contacts', 'kontakty', 'kontakti'))) {
		return;
	}
	$site  = dovira_seo_site();
	$graph = array();
	$graph[] = array(
		'@type'  => 'Organization',
		'@id'    => 'https://dovira.vet/#org',
		'name'   => 'Довіра',
		'alternateName' => array('Dovira', 'Ветеринарна клініка Довіра', 'Ветклиника Довира'),
		'url'    => 'https://dovira.vet/',
		'logo'   => get_site_icon_url(512) ?: null,
		'sameAs' => array('https://www.instagram.com/dovira_kharkiv/', 'https://www.instagram.com/dovira_kyiv', 'https://kyiv.dovira.vet/'),
	);
	foreach (dovira_seo_clinics() as $id => $c) {
		if ($c['site'] !== $site) {
			continue;
		}
		$hours = array();
		foreach ($c['hours'] as $h) {
			$hours[] = array('@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h['days'], 'opens' => $h['opens'], 'closes' => $h['closes']);
		}
		$address = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $c['street'],
			'addressLocality' => $c['city'],
			'addressRegion'   => $c['region'],
			'addressCountry'  => 'UA',
		);
		if ($c['postal'] !== '') {
			$address['postalCode'] = $c['postal'];
		}
		$graph[] = array(
			'@type'       => $c['types'],
			'@id'         => $c['url'] . '#' . $id,
			'name'        => $c['name'],
			'brand'       => array('@id' => 'https://dovira.vet/#org'),
			'parentOrganization' => array('@id' => 'https://dovira.vet/#org'),
			'url'         => $c['url'],
			'telephone'   => $c['phones'][0],
			'contactPoint' => array_map(function ($p) {
				return array('@type' => 'ContactPoint', 'telephone' => $p, 'contactType' => 'reservations', 'availableLanguage' => array('uk', 'ru'));
			}, $c['phones']),
			'address'     => $address,
			'geo'         => array('@type' => 'GeoCoordinates', 'latitude' => $c['lat'], 'longitude' => $c['lng']),
			'hasMap'      => $c['map'],
			'openingHoursSpecification' => $hours,
			'priceRange'  => '₴₴',
			'image'       => get_site_icon_url(512) ?: null,
			'sameAs'      => $c['same_as'],
			'potentialAction' => array(
				'@type'  => 'ReserveAction',
				'target' => array('@type' => 'EntryPoint', 'urlTemplate' => 'tel:' . $c['phones'][0]),
				'name'   => 'Записатися на прийом',
			),
		);
	}
	$data = array('@context' => 'https://schema.org', '@graph' => dovira_seo_strip_nulls($graph));
	echo "\n<script type=\"application/ld+json\" class=\"dovira-seo-schema\">" . wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
}, 20);

function dovira_seo_strip_nulls($v)
{
	if (!is_array($v)) {
		return $v;
	}
	foreach ($v as $k => $x) {
		if ($x === null || $x === false) {
			unset($v[$k]);
		} else {
			$v[$k] = dovira_seo_strip_nulls($x);
		}
	}
	return $v;
}

/* ---------- titles and descriptions ---------- */

/* «Довіра– Ветклініка» → «Довіра – Ветклініка». */
function dovira_seo_fix_dash($text)
{
	return is_string($text) ? preg_replace('/(\p{L})– /u', '$1 – ', $text) : $text;
}
foreach (array('wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title', 'pre_get_document_title', 'document_title') as $f) {
	add_filter($f, 'dovira_seo_fix_dash', 99);
}

/* Kyiv is not open 24/7: correct the inherited Kharkiv wording. */
function dovira_seo_fix_kyiv_hours($text)
{
	if (!is_string($text) || dovira_seo_site() !== 'kyiv') {
		return $text;
	}
	$map = array(
		'цілодобова допомога'   => 'щодня з 9:00 до 21:00',
		'Цілодобова допомога'   => 'Щодня з 9:00 до 21:00',
		'круглосуточная помощь' => 'ежедневно с 9:00 до 21:00',
		'Круглосуточная помощь' => 'Ежедневно с 9:00 до 21:00',
	);
	return strtr($text, $map);
}
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description', 'bloginfo', 'get_the_excerpt') as $f) {
	add_filter($f, 'dovira_seo_fix_kyiv_hours', 99);
}


/* ---------- descriptions, preview images, long titles ---------- */

function dovira_seo_city()
{
	return dovira_seo_site() === 'kyiv' ? 'Київ' : 'Харків';
}

function dovira_seo_is_ru()
{
	return function_exists('pll_current_language') ? pll_current_language() === 'ru' : false;
}

function dovira_seo_phone()
{
	return dovira_seo_site() === 'kyiv' ? '+380 97 111 22 09' : '+380 68 079 39 82';
}

/** Plain text of the post, first ~155 characters on a word boundary. */
function dovira_seo_excerpt($post, $len = 155)
{
	$text = has_excerpt($post) ? get_the_excerpt($post) : (string) $post->post_content;
	$text = wp_strip_all_tags(strip_shortcodes($text));
	$text = trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES, 'UTF-8')));
	if (mb_strlen($text) <= $len) {
		return $text;
	}
	$cut = mb_substr($text, 0, $len);
	$sp  = mb_strrpos($cut, ' ');
	return rtrim(mb_substr($cut, 0, $sp ?: $len), ' ,.;:–-') . '…';
}

/** A description for a page that has none of its own. */
function dovira_seo_auto_description()
{
	if (is_admin() || !is_singular()) {
		return '';
	}
	$post = get_queried_object();
	if (!$post instanceof WP_Post) {
		return '';
	}
	$ru    = dovira_seo_is_ru();
	$city  = $ru ? (dovira_seo_site() === 'kyiv' ? 'Киев' : 'Харьков') : dovira_seo_city();
	$name  = trim(wp_strip_all_tags(get_the_title($post)));
	$brand = $ru ? 'ветеринарной клиники «Довира»' : 'ветеринарної клініки «Довіра»';
	$phone = dovira_seo_phone();
	if ($post->post_type === 'employee') {
		if (dovira_seo_site() === 'kyiv' && !defined('DOVIRA_SEO_KYIV_OWN_TEAM')) {
			$city  = $ru ? 'Харьков' : 'Харків';
			$phone = '+380 68 079 39 82';
		}
		return $ru
			? $name . ' — специалист ' . $brand . ', ' . $city . '. Образование, специализация и запись на приём: ' . $phone . '.'
			: $name . ' — фахівець ' . $brand . ', ' . $city . '. Освіта, спеціалізація та запис на прийом: ' . $phone . '.';
	}
	if ($post->post_type === 'vacancy') {
		return $ru
			? 'Вакансия «' . $name . '» в ' . $brand . ', ' . $city . '. Условия, требования и как откликнуться.'
			: 'Вакансія «' . $name . '» у ' . $brand . ', ' . $city . '. Умови, вимоги та як відгукнутися.';
	}
	$text = dovira_seo_excerpt($post);
	if (mb_strlen($text) >= 70) {
		return $text;
	}
	return $ru
		? $name . ' — ветеринарная клиника «Довира», ' . $city . '. Лечение собак и кошек, запись: ' . $phone . '.'
		: $name . ' — ветеринарна клініка «Довіра», ' . $city . '. Лікування собак і кішок, запис: ' . $phone . '.';
}

add_filter('wpseo_metadesc', function ($desc) {
	return (is_string($desc) && trim($desc) !== '') ? $desc : dovira_seo_fix_kyiv_hours(dovira_seo_auto_description());
}, 50);
add_filter('wpseo_opengraph_desc', function ($desc) {
	return (is_string($desc) && trim($desc) !== '') ? $desc : dovira_seo_fix_kyiv_hours(dovira_seo_auto_description());
}, 50);

/* Preview image for messengers and social networks when a page has none. */
function dovira_seo_default_image()
{
	/* The home page banner (1686×614) exists on both sites. */
	$url = home_url('/wp-content/uploads/2025/01/' . rawurlencode('баннер-e1736941613859.png'));
	return (string) apply_filters('dovira_seo_default_image', $url);
}
add_action('wpseo_add_opengraph_additional_images', function ($images) {
	if (is_object($images) && method_exists($images, 'has_images') && !$images->has_images()) {
		$url = dovira_seo_default_image();
		if ($url) {
			$images->add_image_by_url($url);
		}
	}
});

/* Service titles over 65 characters are cut by Google: keep the part before « – ». */
function dovira_seo_short_title($title)
{
	if (!is_string($title) || mb_strlen($title) <= 65 || is_front_page()) {
		return $title;
	}
	$brand = dovira_seo_is_ru() ? 'Довира' : 'Довіра';
	$parts = preg_split('/\s[–—-]\s/u', $title);
	$head  = trim($parts[0]);
	if (mb_strlen($head) < 15) {
		return $title;
	}
	return mb_strlen($head . ' | ' . $brand) <= 65 ? $head . ' | ' . $brand : $head;
}
add_filter('wpseo_title', 'dovira_seo_short_title', 100);
add_filter('pre_get_document_title', 'dovira_seo_short_title', 100);

/* Short generic titles («Послуги», «Блог», «Франшиза») get the clinic and the city. */
add_filter('wpseo_title', function ($title) {
	if (!is_string($title) || is_front_page() || mb_strlen($title) > 25 || strpos($title, 'Довір') !== false || strpos($title, 'Довир') !== false) {
		return $title;
	}
	$ru = dovira_seo_is_ru();
	$city = $ru ? (dovira_seo_site() === 'kyiv' ? 'Киев' : 'Харьков') : dovira_seo_city();
	return $title . ' — ' . ($ru ? 'ветклиника «Довира», ' : 'ветклініка «Довіра», ') . $city;
}, 101);

/* ---------- headings ---------- */

add_action('template_redirect', function () {
	if (is_admin() || wp_doing_ajax() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	ob_start('dovira_seo_fix_headings');
}, 3);

function dovira_seo_fix_headings($html)
{
	if (!is_string($html) || stripos($html, '<body') === false) {
		return $html;
	}
	/* No og:image from Yoast: add the default preview image. */
	if (stripos($html, 'property="og:image"') === false && ($img = dovira_seo_default_image())) {
		$tags = '<meta property="og:image" content="' . esc_url($img) . '" /><meta property="og:image:width" content="1686" /><meta property="og:image:height" content="614" />';
		$html = preg_replace('#</head>#i', $tags . "\n</head>", $html, 1);
	}
	/* Empty <h1></h1> left by the news template. */
	$html = preg_replace('#<h1\b[^>]*>\s*</h1>#i', '', $html);
	/* Home page: the H1 is only the logo word; add the real subject for search and screen readers. */
	if (is_front_page()) {
		$ru   = dovira_seo_is_ru();
		$city = dovira_seo_site() === 'kyiv' ? ($ru ? 'в Киеве' : 'у Києві') : ($ru ? 'в Харькове' : 'у Харкові');
		$add  = ($ru ? ' — ветеринарная клиника ' : ' — ветеринарна клініка ') . $city;
		$html = preg_replace(
			'#(<h1\b[^>]*class="[^"]*hero__heading[^"]*"[^>]*>)\s*DOVIRA\s*</h1>#iu',
			'$1DOVIRA<span style="position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0">' . esc_html($add) . '</span></h1>',
			$html,
			1
		);
	}
	/* No H1 at all (vacancies): the first section heading becomes the H1, same classes, same look. */
	if (!preg_match('#<h1\b#i', $html)) {
		$html = preg_replace('#<h2(\b[^>]*class="heading heading--h2"[^>]*)>(.*?)</h2>#is', '<h1$1>$2</h1>', $html, 1);
	}
	return $html;
}

/* ---------- automatic updates ---------- */

function dovira_seo_remote_info()
{
	$info = get_site_transient('dovira_seo_update_info');
	if ($info === false) {
		$res  = wp_remote_get(DOVIRA_SEO_UPDATE_URL, array('timeout' => 10));
		$info = (!is_wp_error($res) && wp_remote_retrieve_response_code($res) === 200) ? json_decode(wp_remote_retrieve_body($res)) : null;
		set_site_transient('dovira_seo_update_info', $info ?: 'none', $info ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS);
	}
	return is_object($info) ? $info : null;
}

add_filter('pre_set_site_transient_update_plugins', function ($transient) {
	if (!is_object($transient)) {
		return $transient;
	}
	$info = dovira_seo_remote_info();
	$file = plugin_basename(__FILE__);
	$item = (object) array(
		'id'          => 'dovira-seo',
		'slug'        => 'dovira-seo',
		'plugin'      => $file,
		'new_version' => $info ? $info->version : DOVIRA_SEO_VERSION,
		'url'         => 'https://dovira.vet/',
		'package'     => $info ? $info->download_url : '',
		'requires'    => '5.6',
		'requires_php' => '7.4',
	);
	if ($info && !empty($info->download_url) && version_compare($info->version, DOVIRA_SEO_VERSION, '>')) {
		$transient->response[$file] = $item;
	} else {
		$transient->no_update[$file] = $item;
	}
	return $transient;
});

add_filter('plugins_api', function ($result, $action, $args) {
	if ($action !== 'plugin_information' || !isset($args->slug) || $args->slug !== 'dovira-seo') {
		return $result;
	}
	$info = dovira_seo_remote_info();
	if (!$info) {
		return $result;
	}
	return (object) array(
		'name'          => 'Dovira SEO',
		'slug'          => 'dovira-seo',
		'version'       => $info->version,
		'author'        => 'Dovira',
		'requires'      => '5.6',
		'requires_php'  => '7.4',
		'last_updated'  => isset($info->released) ? $info->released : '',
		'download_link' => $info->download_url,
		'sections'      => array('changelog' => isset($info->changelog) ? wp_kses_post($info->changelog) : ''),
	);
}, 10, 3);

/* This plugin updates itself without waiting for a click. */
add_filter('auto_update_plugin', function ($update, $item) {
	return (isset($item->plugin) && $item->plugin === plugin_basename(__FILE__)) ? true : $update;
}, 10, 2);

add_action('upgrader_process_complete', function () {
	delete_site_transient('dovira_seo_update_info');
});
