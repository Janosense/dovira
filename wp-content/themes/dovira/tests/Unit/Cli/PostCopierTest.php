<?php
/**
 * Tests for dovira\CLI\PostCopier (test-critical zone «wp dovira translate*»,
 * root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Cli;

use Brain\Monkey\Functions;
use dovira\CLI\PostCopier;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/seo/ArticleAuthorFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/cli/MetaExtractor.php';
require_once dirname( __DIR__, 3 ) . '/inc/cli/PostCopier.php';

/**
 * What the copy of a service or an article names that differs from its source.
 */
final class PostCopierTest extends TestCase {

	public function test_a_translated_service_has_the_sources_rows_in_its_order_with_its_prices_and_no_old_value(): void {
		$written = [];
		Functions\when( 'wp_slash' )->returnArg();
		Functions\when( 'maybe_unserialize' )->returnArg();
		Functions\when( 'wp_insert_post' )->justReturn( 160 );
		Functions\when( 'is_wp_error' )->justReturn( false );
		Functions\when( 'get_object_taxonomies' )->justReturn( [] );
		Functions\when( 'pll_set_post_language' )->justReturn( null );
		Functions\when( 'pll_save_post_translations' )->justReturn( [] );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ): int => 500 === $id && 'ru' === $lang ? 600 : 0 );
		Functions\when( 'get_post_meta' )->justReturn(
			[
				'prices'                                 => [ '3' ],
				'prices_0_title'                         => [ 'Огляд' ],
				'prices_1_title'                         => [ 'Аналіз' ],
				'prices_2_title'                         => [ 'УЗД' ],
				'prices_0_price_page'                    => [ '500' ],
				'prices_1_price_page'                    => [ '501' ],
				'prices_2_price_page'                    => [ '' ],
				'_prices_0_price_page'                   => [ 'field_service_prices_price_page' ],
				'prices_0_price'                         => [ '500' ],
				'prices_1_price'                         => [ '320' ],
				'prices_2_price'                         => [ '' ],
				// Still stored from the time of the city tabs.
				'prices_0_cities'                        => [ [ 'city_4' ] ],
				'_prices_0_cities'                       => [ 'field_service_prices_cities' ],
				'prices_0_is_price_general'              => [ '1' ],
				'prices_1_city_prices'                   => [ '' ],
				'prices_1_city_prices_price_city_4'      => [ '320' ],
				'_prices_1_city_prices_price_city_4'     => [ 'field_service_prices_city_prices_price_city_4' ],
				'prices_2_linked_page'                   => [ [ 'url' => 'https://dovira.vet/x/' ] ],
			]
		);
		Functions\when( 'update_post_meta' )->alias(
			static function ( int $id, string $key, $value ) use ( &$written ): void {
				$written[ $key ] = $value;
			}
		);

		$source = new \WP_Post( (object) [ 'ID' => 60, 'post_type' => 'service', 'post_status' => 'publish', 'post_title' => 'Терапія', 'post_parent' => 0 ] );
		$translations = [ 'pm:prices_0_title' => 'Осмотр', 'pm:prices_1_title' => 'Анализ', 'pm:prices_2_title' => 'УЗИ', 'pm:prices_2_linked_page' => 'x' ];
		( new PostCopier() )->copy( $source, '', $translations, 'uk', 'ru', 0, 'terapiya' );

		$this->assertSame(
			[
				'prices'               => '3',
				'prices_0_title'       => 'Осмотр',
				'prices_1_title'       => 'Анализ',
				'prices_2_title'       => 'УЗИ',
				'prices_0_price_page'  => '600',
				'prices_1_price_page'  => '',
				'prices_2_price_page'  => '',
				'_prices_0_price_page' => 'field_service_prices_price_page',
				'prices_0_price'       => '500',
				'prices_1_price'       => '320',
				'prices_2_price'       => '',
			],
			$written,
			'the rows in their order, translated, with the source\'s prices and the Russian page; no old stored value'
		);
	}

	public function test_a_translated_article_names_the_russian_card_of_its_staff_member_or_none(): void {
		$article = [
			'_thumbnail_id'    => '88',
			'author_kind'      => 'staff',
			'_author_kind'     => 'field_article_author_author_kind',
			'author_staff'     => '302',
			'_author_staff'    => 'field_article_author_author_staff',
			'author_name'      => 'Олена',
			'_author_name'     => 'field_article_author_author_name',
			'author_position'  => 'Кінолог',
			'_author_position' => 'field_article_author_author_position',
		];
		$translations = [ 'pm:author_name' => 'Елена', 'pm:author_position' => 'Кинолог' ];

		$this->assertSame(
			[
				'_thumbnail_id'    => '88',
				'author_kind'      => 'staff',
				'_author_kind'     => 'field_article_author_author_kind',
				'author_staff'     => '1932',
				'_author_staff'    => 'field_article_author_author_staff',
				'author_name'      => 'Елена',
				'_author_name'     => 'field_article_author_author_name',
				'author_position'  => 'Кинолог',
				'_author_position' => 'field_article_author_author_position',
			],
			$this->copied_article( $article, $translations, [ 302 => 1932 ] ),
			'the same kind, the Russian card, the translated name and position'
		);

		$this->assertSame( '', $this->copied_article( $article, $translations, [] )['author_staff'], 'a card without a Russian copy is not named' );
	}

	/**
	 * What `copy()` writes for an article.
	 *
	 * @param array<string, string> $meta         The source's meta.
	 * @param array<string, string> $translations
	 * @param array<int, int>       $cards        The Russian copy of each card.
	 * @return array<string, mixed>
	 */
	private function copied_article( array $meta, array $translations, array $cards ): array {
		$written = [];
		Functions\when( 'wp_slash' )->returnArg();
		Functions\when( 'wp_insert_post' )->justReturn( 1828 );
		Functions\when( 'is_wp_error' )->justReturn( false );
		Functions\when( 'get_object_taxonomies' )->justReturn( [] );
		Functions\when( 'pll_set_post_language' )->justReturn( null );
		Functions\when( 'pll_save_post_translations' )->justReturn( [] );
		Functions\when( 'pll_get_post' )->alias( static fn( int $id, string $lang ): int => $cards[ $id ] ?? 0 );
		Functions\when( 'get_post_meta' )->alias( static fn( int $id, string $key, bool $single ): string => $meta[ $key ] ?? '' );
		Functions\when( 'update_post_meta' )->alias(
			static function ( int $id, string $key, $value ) use ( &$written ): void {
				$written[ $key ] = $value;
			}
		);

		$source = new \WP_Post( (object) [ 'ID' => 1827, 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => 'Кашель', 'post_parent' => 0 ] );
		( new PostCopier() )->copy( $source, '', $translations, 'uk', 'ru', 0, 'kashel' );

		return $written;
	}
}
