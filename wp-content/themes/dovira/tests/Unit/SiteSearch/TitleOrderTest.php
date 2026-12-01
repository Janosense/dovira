<?php
/**
 * Tests for dovira\SiteSearch\TitleOrder.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use dovira\SiteSearch\Title;
use dovira\SiteSearch\TitleOrder;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/TitleOrder.php';

/**
 * In which order the results page lists what it found.
 */
final class TitleOrderTest extends TestCase {

	/**
	 * @param array<array-key, array{string, string}|string> $titles Ukrainian titles, or a Ukrainian and a Russian one.
	 * @return array<array-key, array{string, string}|string>
	 */
	private static function order( string $query, array $titles ): array {
		return TitleOrder::of( $query, $titles, static fn( array|string $title ): Title => new Title( ...(array) $title ) );
	}

	public function test_an_exact_title_comes_first_and_one_begun_with_the_query_second(): void {
		$this->assertSame(
			[
				'Вакцинація',
				'ВАКЦИНАЦІЯ!',
				'Вакцинація в розпліднику',
				'Вакцинація кота',
				'Планова вакцинація',
				'Щеплення',
				'Вакцинацыя',
			],
			self::order(
				'  вакцинація ',
				[
					'Планова вакцинація',
					'Вакцинація в розпліднику',
					'Вакцинація',
					'Щеплення',
					'Вакцинація кота',
					'ВАКЦИНАЦІЯ!',
					'Вакцинацыя',
				]
			),
			'A synonym and a misspelling are among the rest.'
		);
	}

	public function test_either_language_form_of_a_title_counts(): void {
		$rest   = [ 'Рання стерилізація', 'Ранняя стерилизация' ];
		$begins = [ 'Стерилізація кішки', 'Стерилизация кошки' ];
		$exact  = [ 'Стерилізація', 'Стерилизация' ];

		$this->assertSame( [ $exact, $begins, $rest ], self::order( 'стерилизация', [ $rest, $begins, $exact ] ) );
	}

	public function test_a_begun_word_begins_a_title(): void {
		$this->assertSame(
			[ 'УЗД серця собаки', 'Комплексне УЗД серця' ],
			self::order( 'узд сер', [ 'Комплексне УЗД серця', 'УЗД серця собаки' ] )
		);
	}

	public function test_a_query_without_a_word_changes_nothing(): void {
		$titles = [ 'Б', 'А' ];

		$this->assertSame( $titles, self::order( ' – ', $titles ) );
	}

	public function test_items_kept_by_id_keep_their_ids(): void {
		$this->assertSame(
			[ 30 => 'Радіологія', 20 => 'Радіологія собак', 10 => 'Інше' ],
			self::order( 'радіологія', [ 10 => 'Інше', 20 => 'Радіологія собак', 30 => 'Радіологія' ] )
		);
	}
}
