<?php
/**
 * Tests for dovira\ContentMcp\PriceRowActions — what a list of actions on
 * price rows changes in each copy of a service.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\ContentMcp;

use Brain\Monkey\Functions;
use dovira\ContentMcp\PriceRowActions;
use dovira\ContentMcp\PriceRows;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/price-list/RowPrice.php';

foreach ( [ 'Diff', 'PriceRows', 'PriceRowActions' ] as $dovira_class ) {
	require_once dirname( __DIR__, 3 ) . "/inc/features/content-mcp/{$dovira_class}.php";
}

/**
 * Positions mean the lists before the call; a price, a page, a delete, a
 * move and an add follow into the Russian copy of as many rows; a text changes only the
 * copy named; a missing row or two actions in conflict refuse the call.
 */
final class PriceRowActionsTest extends TestCase {

	private const UK = 18;
	private const RU = 1641;

	/** @var array<int, list<array<string, mixed>>> Raw rows (keyed by field key) per post. */
	private array $raw = [];

	/** @var array<int, string> */
	private array $langs = [ self::UK => 'uk', self::RU => 'ru', 500 => 'uk', 501 => 'uk', 503 => 'uk', 600 => 'ru' ];

	/** @var list<int> */
	private array $editable = [ self::UK, self::RU ];

	/** @var array<int, int> Russian copies by Ukrainian post. */
	private array $russian = [ self::UK => self::RU, 500 => 600 ];

	/** @var list<array{0: string, 1: mixed, 2: int}> */
	private array $updated = [];

	protected function setUp(): void {
		parent::setUp();

		$this->raw = [
			self::UK => [
				self::row( 'Екстрений прийом', '450' ),
				self::row( 'Аналіз крові', '300' ),
				self::row( 'УЗД', '' ),
				self::row( 'Рентген', '500' ),
			],
			self::RU => [
				self::row( 'Экстренный приём', '450' ),
				self::row( 'Анализ крови', '300' ),
				self::row( 'УЗИ', '' ),
				self::row( 'Рентген (ru)', '500' ),
			],
		];

		Functions\when( 'get_post' )->alias(
			static fn( int $id ) => match ( $id ) {
				self::UK, self::RU => (object) [ 'ID' => $id, 'post_type' => 'service', 'post_status' => 'publish', 'post_title' => 'Терапія' ],
				500, 600, 501, 503 => (object) [ 'ID' => $id, 'post_type' => 'service', 'post_status' => 503 === $id ? 'draft' : 'publish', 'post_title' => "Сторінка $id" ],
				3                  => (object) [ 'ID' => 3, 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Про нас' ],
				default            => null,
			}
		);
		Functions\when( 'get_field_object' )->justReturn( self::field() );
		Functions\when( 'get_field' )->alias( fn( string $selector, int $id ) => 'field_prices' === $selector ? ( $this->raw[ $id ] ?? false ) : null );
		Functions\when( 'pll_get_post_language' )->alias( fn( int $id ) => $this->langs[ $id ] ?? false );
		Functions\when( 'pll_get_post' )->alias( fn( int $id, string $lang ) => 'ru' === $lang ? ( $this->russian[ $id ] ?? 0 ) : 0 );
		// 500 (Russian copy 600), 501 and the draft 503 are price pages.
		Functions\when( 'get_page_template_slug' )->alias( static fn( object $post ) => in_array( $post->ID, [ 500, 501, 503, 600 ], true ) ? 'templates/price-page.php' : '' );
		Functions\when( 'get_the_title' )->alias( static fn( int $id ) => "Сторінка $id" );
		Functions\when( 'current_user_can' )->alias( fn( string $cap, int $id ) => in_array( $id, $this->editable, true ) );
		Functions\when( 'update_field' )->alias(
			function ( string $key, $value, int $id ): bool {
				$this->updated[] = [ $key, $value, $id ];
				return true;
			}
		);
	}

	public function test_positions_mean_the_lists_before_the_call_whatever_the_order_of_the_actions(): void {
		$actions = [
			[ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'delete' ],
			[ 'service_id' => self::UK, 'row_index' => 2, 'action' => 'change', 'price' => 650 ],
			[ 'service_id' => self::UK, 'row_index' => 3, 'action' => 'move', 'to' => 1 ],
		];

		$plan     = $this->plan( $actions );
		$reversed = $this->plan( array_reverse( $actions ) );

		$this->assertSame( [ 'Рентген', 'Аналіз крові', 'УЗД' ], self::titles( $plan['writes'][ self::UK ]['rows'] ) );
		$this->assertSame( [ 'Рентген (ru)', 'Анализ крови', 'УЗИ' ], self::titles( $plan['writes'][ self::RU ]['rows'] ) );
		$this->assertSame( [ '500', '300', '650' ], array_column( $plan['writes'][ self::UK ]['rows'], 'field_p' ) );
		$this->assertSame( [ '500', '300', '650' ], array_column( $plan['writes'][ self::RU ]['rows'], 'field_p' ) );
		$this->assertEquals( $plan['writes'], $reversed['writes'] );
		$this->assertSame( [], $this->updated, 'planning writes nothing' );
	}

	public function test_a_deleted_row_is_gone_from_both_copies_and_the_rows_after_it_keep_their_order(): void {
		$plan = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 1, 'action' => 'delete' ] ] );

		$this->assertSame( [ 'Екстрений прийом', 'УЗД', 'Рентген' ], self::titles( $plan['writes'][ self::UK ]['rows'] ) );
		$this->assertSame( [ 'Экстренный приём', 'УЗИ', 'Рентген (ru)' ], self::titles( $plan['writes'][ self::RU ]['rows'] ) );
		$this->assertSame(
			[
				[ 'target' => [ 'id' => self::UK, 'lang' => 'uk' ], 'field' => 'prices[1]', 'from' => [ 'title' => 'Аналіз крові', 'price' => 300 ], 'to' => null ],
				[ 'target' => [ 'id' => self::RU, 'lang' => 'ru' ], 'field' => 'prices[1]', 'from' => [ 'title' => 'Анализ крови', 'price' => 300 ], 'to' => null ],
			],
			$plan['diff']->lines()
		);
		$this->assertSame( [], $plan['diff']->warnings() );

		$this->assertSame( [ self::UK, self::RU ], ( new PriceRows( true ) )->apply( $plan['writes'] ) );
		$this->assertSame( [ 'field_prices', self::UK ], [ $this->updated[0][0], $this->updated[0][2] ] );
		$this->assertSame( $this->raw[ self::UK ][2], $this->updated[0][1][1], 'a kept row goes back as it was read' );
	}

	public function test_a_moved_row_stands_at_its_new_position_in_both_copies(): void {
		$first = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 3, 'action' => 'move', 'to' => 0 ] ] );

		$this->assertSame( [ 'Рентген', 'Екстрений прийом', 'Аналіз крові', 'УЗД' ], self::titles( $first['writes'][ self::UK ]['rows'] ) );
		$this->assertSame( [ 'Рентген (ru)', 'Экстренный приём', 'Анализ крови', 'УЗИ' ], self::titles( $first['writes'][ self::RU ]['rows'] ) );
		$this->assertSame( [ [ 'prices[3].position', 3, 0 ], [ 'prices[3].position', 3, 0 ] ], self::fields( $first ) );

		$last = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'move', 'to' => 2 ] ] );

		$this->assertSame( [ 'Аналіз крові', 'УЗД', 'Екстрений прийом', 'Рентген' ], self::titles( $last['writes'][ self::UK ]['rows'] ) );
	}

	public function test_where_the_copies_differ_in_rows_only_the_ukrainian_copy_changes_and_the_diff_warns(): void {
		array_pop( $this->raw[ self::RU ] );

		$plan = $this->plan(
			[
				[ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'delete' ],
				[ 'service_id' => self::UK, 'row_index' => 1, 'action' => 'change', 'price' => 350 ],
			]
		);

		$this->assertSame( [ self::UK ], array_keys( $plan['writes'] ) );
		$this->assertSame( [ self::UK, self::UK ], array_map( static fn( array $line ) => $line['target']['id'], $plan['diff']->lines() ) );
		$this->assertSame(
			[ 'Російська копія (id 1641) має 3 рядків цін, українська — 4: ціну, видалення рядків змінено лише в українській, російську перевірте вручну.' ],
			$plan['diff']->warnings()
		);
	}

	public function test_a_price_follows_into_the_russian_row_and_a_text_changes_only_the_copy_named(): void {
		$plan = $this->plan(
			[
				[ 'service_id' => self::UK, 'row_index' => 2, 'action' => 'change', 'price' => 650, 'title' => 'УЗД черевної порожнини' ],
				[ 'service_id' => self::RU, 'row_index' => 0, 'action' => 'change', 'description' => 'Круглосуточно' ],
			]
		);

		$this->assertSame(
			[
				[ 'prices[2].title', 'УЗД', 'УЗД черевної порожнини' ],
				[ 'prices[2].price', null, 650 ],
				[ 'prices[0].description', 'Опис: Экстренный приём', 'Круглосуточно' ],
				[ 'prices[2].price', null, 650 ],
			],
			self::fields( $plan )
		);
		$this->assertSame( 'УЗИ', $plan['writes'][ self::RU ]['rows'][2]['field_t'] );
		$this->assertSame( '650', $plan['writes'][ self::RU ]['rows'][2]['field_p'] );
		$this->assertSame( 'Опис: Екстрений прийом', $plan['writes'][ self::UK ]['rows'][0]['field_d'] );

		$expected                = $this->raw[ self::UK ];
		$expected[2]['field_t'] = 'УЗД черевної порожнини';
		$expected[2]['field_p'] = '650';
		$this->assertSame( $expected, $plan['writes'][ self::UK ]['rows'], 'nothing else of the repeater moves' );
	}

	public function test_a_row_names_a_page_and_the_russian_row_its_russian_copy(): void {
		$plan = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'change', 'price_page' => 500, 'price' => 550 ] ] );

		$this->assertSame(
			[
				[ 'prices[0].price', 450, 550 ],
				[ 'prices[0].price_page', null, [ 'id' => 500, 'title' => 'Сторінка 500' ] ],
				[ 'prices[0].price', 450, 550 ],
				[ 'prices[0].price_page', null, [ 'id' => 600, 'title' => 'Сторінка 600' ] ],
			],
			self::fields( $plan )
		);
		$this->assertSame( [ '550', '500' ], [ $plan['writes'][ self::UK ]['rows'][0]['field_p'], $plan['writes'][ self::UK ]['rows'][0]['field_pp'] ] );
		$this->assertSame( [ '550', '600' ], [ $plan['writes'][ self::RU ]['rows'][0]['field_p'], $plan['writes'][ self::RU ]['rows'][0]['field_pp'] ] );

		$this->raw = [ self::UK => $plan['writes'][ self::UK ]['rows'], self::RU => $plan['writes'][ self::RU ]['rows'] ];
		$cleared   = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'change', 'price_page' => 0 ] ] );
		$this->assertSame( [ '', '' ], [ $cleared['writes'][ self::UK ]['rows'][0]['field_pp'], $cleared['writes'][ self::RU ]['rows'][0]['field_pp'] ] );
	}

	public function test_a_page_without_a_russian_copy_leaves_the_russian_row_without_one(): void {
		$this->raw[ self::RU ][0]['field_pp'] = '600';

		$plan = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'change', 'price_page' => 501 ] ] );

		$this->assertSame( '', $plan['writes'][ self::RU ]['rows'][0]['field_pp'] );
		$this->assertStringContainsString( '501 не має російської копії', $plan['diff']->warnings()[0] );
	}

	public function test_a_page_that_is_not_published_is_named_with_a_warning(): void {
		$plan = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'change', 'price_page' => 503 ] ] );

		$this->assertStringContainsString( '503 не опублікована', $plan['diff']->warnings()[0] );
	}

	public function test_a_russian_copy_the_user_cannot_edit_is_not_written(): void {
		$this->editable = [ self::UK ];

		$plan = $this->plan( [ [ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'delete' ] ] );

		$this->assertSame( [ self::UK ], array_keys( $plan['writes'] ) );
		$this->assertStringContainsString( 'вам не можна редагувати', $plan['diff']->warnings()[0] );
	}

	public function test_without_polylang_every_action_is_on_the_one_copy(): void {
		$plan = ( new PriceRowActions( new PriceRows( false, static fn() => [] ) ) )->plan(
			[
				[ 'service_id' => self::UK, 'row_index' => 0, 'action' => 'change', 'price' => 550 ],
				[ 'service_id' => self::UK, 'row_index' => 1, 'action' => 'delete' ],
			]
		);

		$this->assertSame( [ self::UK ], array_keys( $plan['writes'] ) );
		$this->assertNull( $plan['diff']->lines()[0]['target']['lang'] );
	}

	public function test_an_added_row_stands_at_its_position_in_both_copies_each_with_its_own_languages_text_and_the_same_price(): void {
		$plan = $this->plan( [ self::add( 1, [ 'price' => 500 ] ) ] );

		$this->assertSame( [ 'Екстрений прийом', 'Тестовий рядок', 'Аналіз крові', 'УЗД', 'Рентген' ], self::titles( $plan['writes'][ self::UK ]['rows'] ) );
		$this->assertSame( [ 'Экстренный приём', 'Тестовая строка', 'Анализ крови', 'УЗИ', 'Рентген (ru)' ], self::titles( $plan['writes'][ self::RU ]['rows'] ) );
		$this->assertSame(
			[ 'field_t' => 'Тестовий рядок', 'field_d' => 'Тестовий опис', 'field_p' => '500', 'field_pp' => '' ],
			$plan['writes'][ self::UK ]['rows'][1]
		);
		$this->assertSame(
			[ 'field_t' => 'Тестовая строка', 'field_d' => 'Тестовое описание', 'field_p' => '500', 'field_pp' => '' ],
			$plan['writes'][ self::RU ]['rows'][1]
		);
		$this->assertSame(
			[
				[ 'prices.added', null, [ 'position' => 1, 'title' => 'Тестовий рядок', 'price' => 500, 'description' => 'Тестовий опис', 'price_page' => null ] ],
				[ 'prices.added', null, [ 'position' => 1, 'title' => 'Тестовая строка', 'price' => 500, 'description' => 'Тестовое описание', 'price_page' => null ] ],
			],
			self::fields( $plan )
		);
		$this->assertSame( [], $plan['diff']->warnings() );

		$last = $this->plan( [ self::add( 4, [ 'price' => null ] ) ] );
		$this->assertSame( 'Тестовий рядок', $last['writes'][ self::UK ]['rows'][4]['field_t'] );
		$this->assertSame( '', $last['writes'][ self::RU ]['rows'][4]['field_p'], 'a row without a price has none in both copies' );
	}

	public function test_an_added_row_without_its_russian_texts_is_refused_where_the_copies_are_paired(): void {
		$no_title       = ( new PriceRowActions( new PriceRows( true ) ) )->plan( [ self::add( 1, [ 'title_ru' => '' ] ) ] );
		$no_description = ( new PriceRowActions( new PriceRows( true ) ) )->plan( [ self::add( 1, [ 'description_ru' => '' ] ) ] );

		$this->assertSame( 'dovira_price_row_russian_missing', $no_title->get_error_code() );
		$this->assertSame( 'dovira_price_row_russian_missing', $no_description->get_error_code() );
	}

	public function test_a_service_without_a_russian_copy_or_whose_copies_differ_gets_the_ukrainian_row_and_a_warning(): void {
		$this->russian = [];
		$alone         = $this->plan( [ self::add( 0, [ 'title_ru' => '' ] ) ] );

		$this->assertSame( [ self::UK ], array_keys( $alone['writes'] ) );
		$this->assertSame( 'Тестовий рядок', $alone['writes'][ self::UK ]['rows'][0]['field_t'] );
		$this->assertSame( [ 'Послуга 18 не має російської копії — нові рядки додано лише в українську.' ], $alone['diff']->warnings() );

		$this->russian = [ self::UK => self::RU ];
		array_pop( $this->raw[ self::RU ] );
		$differ = $this->plan( [ self::add( 0 ) ] );

		$this->assertSame( [ self::UK ], array_keys( $differ['writes'] ) );
		$this->assertStringContainsString( 'нові рядки змінено лише в українській', $differ['diff']->warnings()[0] );
	}

	public function test_rows_added_and_deleted_in_one_call_land_where_the_positions_before_the_call_put_them(): void {
		$actions = [
			[ 'service_id' => self::UK, 'row_index' => 1, 'action' => 'delete' ],
			self::add( 1, [ 'title' => 'Новий перший', 'title_ru' => 'Новый первый' ] ),
			self::add( 4, [ 'title' => 'Новий останній', 'title_ru' => 'Новый последний' ] ),
			[ 'service_id' => self::UK, 'row_index' => 3, 'action' => 'delete' ],
		];

		$plan     = $this->plan( $actions );
		$reversed = $this->plan( array_reverse( $actions ) );

		$this->assertSame( [ 'Екстрений прийом', 'Новий перший', 'УЗД', 'Новий останній' ], self::titles( $plan['writes'][ self::UK ]['rows'] ) );
		$this->assertSame( [ 'Экстренный приём', 'Новый первый', 'УЗИ', 'Новый последний' ], self::titles( $plan['writes'][ self::RU ]['rows'] ) );
		$this->assertEquals( $plan['writes'], $reversed['writes'] );
	}

	public function test_an_added_row_that_names_a_price_page_names_its_russian_copy_in_the_russian_row_or_none(): void {
		$paged = $this->plan( [ self::add( 0, [ 'price_page' => 500 ] ) ] );

		$this->assertSame( [ '500', '600' ], [ $paged['writes'][ self::UK ]['rows'][0]['field_pp'], $paged['writes'][ self::RU ]['rows'][0]['field_pp'] ] );
		$this->assertSame( [ 'id' => 600, 'title' => 'Сторінка 600' ], $paged['diff']->lines()[1]['to']['price_page'] );

		$alone = $this->plan( [ self::add( 0, [ 'price_page' => 501 ] ) ] );

		$this->assertSame( [ '501', '' ], [ $alone['writes'][ self::UK ]['rows'][0]['field_pp'], $alone['writes'][ self::RU ]['rows'][0]['field_pp'] ] );
		$this->assertStringContainsString( '501 не має російської копії', $alone['diff']->warnings()[0] );
	}

	/**
	 * @return array<string, array{list<array<string, mixed>>, string}>
	 */
	public static function refusals(): array {
		$uk = static fn( int $row, string $action, array $more = [] ): array => [ 'service_id' => self::UK, 'row_index' => $row, 'action' => $action ] + $more;
		$ru = static fn( int $row, string $action, array $more = [] ): array => [ 'service_id' => self::RU, 'row_index' => $row, 'action' => $action ] + $more;

		return [
			'no action'                          => [ [], 'dovira_nothing_to_change' ],
			'row out of range'                   => [ [ $uk( 1, 'delete' ), $uk( 9, 'change', [ 'price' => 1 ] ) ], 'dovira_price_row_missing' ],
			'a move beyond the list'             => [ [ $uk( 1, 'move', [ 'to' => 4 ] ) ], 'dovira_price_row_missing' ],
			'missing post'                       => [ [ [ 'service_id' => 99, 'row_index' => 0, 'action' => 'delete' ] ], 'dovira_post_not_found' ],
			'not a service'                      => [ [ [ 'service_id' => 3, 'row_index' => 0, 'action' => 'delete' ] ], 'dovira_not_a_service' ],
			'unknown action'                     => [ [ $uk( 0, 'copy' ) ], 'dovira_price_action_invalid' ],
			'a change of nothing'                => [ [ $uk( 0, 'change', [ 'cities' => [] ] ) ], 'dovira_nothing_to_change' ],
			'delete and change'                  => [ [ $uk( 1, 'change', [ 'title' => 'x' ] ), $uk( 1, 'delete' ) ], 'dovira_price_actions_conflict' ],
			'change after delete'                => [ [ $uk( 1, 'delete' ), $uk( 1, 'change', [ 'title' => 'x' ] ) ], 'dovira_price_actions_conflict' ],
			'two moves of a row'                 => [ [ $uk( 1, 'move', [ 'to' => 0 ] ), $uk( 1, 'move', [ 'to' => 3 ] ) ], 'dovira_price_actions_conflict' ],
			'two rows to one position'           => [ [ $uk( 1, 'move', [ 'to' => 0 ] ), $uk( 3, 'move', [ 'to' => 0 ] ) ], 'dovira_price_actions_conflict' ],
			'one field twice'                    => [ [ $uk( 1, 'change', [ 'price' => 1 ] ), $uk( 1, 'change', [ 'price' => 2 ] ) ], 'dovira_price_actions_conflict' ],
			'a Russian text on a deleted row'    => [ [ $uk( 1, 'delete' ), $ru( 1, 'change', [ 'title' => 'x' ] ) ], 'dovira_price_actions_conflict' ],
			'a price on a Russian copy'          => [ [ $ru( 0, 'change', [ 'price' => 550 ] ) ], 'dovira_price_in_source' ],
			'a page on a Russian copy'           => [ [ $ru( 0, 'change', [ 'price_page' => 600 ] ) ], 'dovira_price_page_in_source' ],
			'a delete on a Russian copy'         => [ [ $ru( 0, 'delete' ) ], 'dovira_price_row_order_in_source' ],
			'a move on a Russian copy'           => [ [ $ru( 0, 'move', [ 'to' => 2 ] ) ], 'dovira_price_row_order_in_source' ],
			'an add on a Russian copy'           => [ [ [ 'service_id' => self::RU, 'action' => 'add', 'position' => 0, 'title' => 'x' ] ], 'dovira_price_row_order_in_source' ],
			'an add beyond the list'             => [ [ self::add( 5 ) ], 'dovira_price_row_missing' ],
			'an add without a title'             => [ [ self::add( 0, [ 'title' => ' ' ] ) ], 'dovira_price_row_title_missing' ],
			'an add with a zero price'           => [ [ self::add( 0, [ 'price' => 0 ] ) ], 'dovira_price_invalid' ],
			'not a price page'                   => [ [ $uk( 0, 'change', [ 'price_page' => 3 ] ) ], 'dovira_not_a_price_page' ],
			'a Russian page'                     => [ [ $uk( 0, 'change', [ 'price_page' => 600 ] ) ], 'dovira_price_page_language' ],
			'zero price'                         => [ [ $uk( 0, 'change', [ 'price' => 0 ] ) ], 'dovira_price_invalid' ],
			'text price'                         => [ [ $uk( 0, 'change', [ 'price' => 'договірна' ] ) ], 'dovira_price_invalid' ],
		];
	}

	/**
	 * @param list<array<string, mixed>> $actions
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'refusals' )]
	public function test_a_missing_row_or_two_actions_in_conflict_refuse_the_whole_call( array $actions, string $code ): void {
		$result = ( new PriceRowActions( new PriceRows( true ) ) )->plan( $actions );

		$this->assertInstanceOf( \WP_Error::class, $result );
		$this->assertSame( $code, $result->get_error_code() );
		$this->assertSame( [], $this->updated );
	}

	/**
	 * @param list<array<string, mixed>> $actions
	 * @return array{diff: \dovira\ContentMcp\Diff, writes: array<int, array{key: string, rows: list<array<string, mixed>>}>}
	 */
	private function plan( array $actions ): array {
		$plan = ( new PriceRowActions( new PriceRows( true ) ) )->plan( $actions );
		$this->assertIsArray( $plan, is_wp_error( $plan ) ? $plan->get_error_message() : '' );

		return $plan;
	}

	/**
	 * An add to the Ukrainian copy with both languages' texts.
	 *
	 * @param array<string, mixed> $more
	 * @return array<string, mixed>
	 */
	private static function add( int $position, array $more = [] ): array {
		return $more + [
			'service_id'     => self::UK,
			'action'         => 'add',
			'position'       => $position,
			'title'          => 'Тестовий рядок',
			'description'    => 'Тестовий опис',
			'title_ru'       => 'Тестовая строка',
			'description_ru' => 'Тестовое описание',
		];
	}

	/**
	 * @param list<array<string, mixed>> $rows
	 * @return list<string>
	 */
	private static function titles( array $rows ): array {
		return array_column( $rows, 'field_t' );
	}

	/**
	 * The diff as [field, from, to].
	 *
	 * @param array{diff: \dovira\ContentMcp\Diff} $plan
	 * @return list<array{string, mixed, mixed}>
	 */
	private static function fields( array $plan ): array {
		return array_map( static fn( array $line ) => [ $line['field'], $line['from'], $line['to'] ], $plan['diff']->lines() );
	}

	/**
	 * A stored row, raw.
	 *
	 * @return array<string, mixed>
	 */
	private static function row( string $title, string $price ): array {
		return [
			'field_t'  => $title,
			'field_d'  => "Опис: {$title}",
			'field_p'  => $price,
			'field_pp' => '',
		];
	}

	/**
	 * @return array<string, mixed>
	 */
	private static function field(): array {
		return [
			'key'        => 'field_prices',
			'name'       => 'prices',
			'type'       => 'repeater',
			'sub_fields' => [
				[ 'key' => 'field_t', 'name' => 'title' ],
				[ 'key' => 'field_d', 'name' => 'description' ],
				[ 'key' => 'field_p', 'name' => 'price' ],
				[ 'key' => 'field_pp', 'name' => 'price_page' ],
			],
		];
	}
}
