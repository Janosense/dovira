<?php
/**
 * Tests for dovira\SiteSearch\StaffSearch — which staff members a query finds
 * and in which order the results page lists them.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\SiteSearch\Matcher;
use dovira\SiteSearch\StaffSearch;
use dovira\SiteSearch\Title;
use dovira\Tests\TestCase;

require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Normalizer.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Title.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Limits.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Settings.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Synonyms.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/Matcher.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageFields.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PricePageLink.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRow.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/PriceRows.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/SiteCity.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/site-search/StaffSearch.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/city-popup/Sites.php';
require_once dirname( __DIR__, 3 ) . '/inc/features/content-mcp/CityPrice.php';

/**
 * The staff of the Kharkiv install (term 4) in the order of its team page; the
 * Kyiv term is 3. The dictionary holds «стоматолог, дантист».
 */
final class StaffSearchTest extends TestCase {

	private const TERMS = [
		'kharkiv' => [ 'term_id' => 4, 'name' => 'Харків' ],
		'kyiv'    => [ 'term_id' => 3, 'name' => 'Київ' ],
	];

	/** By id: the name, the position and the text of the page. */
	private const STAFF = [
		11 => [ 'Форкун Валерія Ігорівна', 'Лікар-хірург', '' ],
		12 => [ 'Хірургова Олена', 'Терапевт', '' ],
		13 => [ 'Суворова Олександра', 'Лікар-стоматолог', 'Вакцинація і чипування' ],
		14 => [ 'Негуляєв Ілля', 'Лікар-хірург', '' ],
	];

	/** @var array<string, mixed>|null What the staff were asked for with. */
	private ?array $asked = null;

	/**
	 * @return list<int> The ids of the staff members found.
	 */
	private function find( string $query, string $city = 'kharkiv', ?string $lang = null ): array {
		Functions\when( 'pll_current_language' )->justReturn( 'uk' );
		Functions\when( 'get_site_url' )->justReturn( 'kyiv' === $city ? 'https://kyiv.dovira.vet' : 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->alias(
			static fn( string $by, string $slug ): object => (object) self::TERMS[ $slug ]
		);
		Functions\when( 'dovira_translate_string' )->returnArg();
		Functions\when( 'dovira_get_acf_field' )->alias(
			static fn( string $name, $id ): mixed => match ( $name ) {
				StaffSearch::POSITION_FIELD => self::STAFF[ $id ][1],
				'search_synonyms'           => [ [ 'words' => 'стоматолог, дантист' ] ],
				default                     => [],
			}
		);
		Functions\when( 'get_posts' )->alias(
			function ( array $args ): array {
				$this->asked = $args;

				return array_map(
					static fn( int $id, array $member ): object => (object) [ 'ID' => $id, 'post_title' => $member[0], 'post_content' => $member[2] ],
					array_keys( self::STAFF ),
					self::STAFF
				);
			}
		);

		return array_map( static fn( object $member ): int => $member->ID, StaffSearch::find( $query, $lang ) );
	}

	public function test_a_staff_member_is_found_by_a_word_of_the_name_or_the_position_in_any_case_also_begun(): void {
		$this->assertSame( [ 11 ], $this->find( 'ФОРКУН' ) );
		$this->assertSame( [ 11 ], $this->find( 'форк' ), 'A word only begun.' );
		$this->assertSame( [ 13 ], $this->find( 'стоматолог' ) );
		$this->assertSame( [ 13 ], $this->find( 'Стомат' ), 'A position word only begun.' );
	}

	public function test_a_mistyped_word_finds_nobody(): void {
		$this->assertSame( [], $this->find( 'форкан' ) );
		$this->assertTrue( Matcher::current( 'форкан' )->finds( new Title( 'Форкун' ) ), 'The price rows\' rule would forgive it.' );
		$this->assertSame( [], $this->find( 'хирург' ), 'A Russian spelling one letter off.' );
	}

	public function test_a_word_of_a_dictionary_group_finds_nobody_by_its_synonym(): void {
		$this->assertSame( [], $this->find( 'дантист' ) );
		$this->assertTrue( Matcher::current( 'дантист' )->finds( new Title( 'Лікар-стоматолог' ) ), 'The dictionary of this install links the two.' );
	}

	public function test_every_word_must_be_in_the_name_and_the_position_of_one_staff_member(): void {
		$this->assertSame( [ 13 ], $this->find( 'суворова стоматолог' ) );
		$this->assertSame( [], $this->find( 'суворова хірург' ), 'Each word is in another staff member.' );
	}

	public function test_a_word_only_in_the_page_text_finds_nobody(): void {
		$this->assertSame( [], $this->find( 'вакцинація' ) );
	}

	public function test_only_published_staff_members_of_this_city_in_the_language_of_the_page_are_asked_for(): void {
		foreach ( [ [ 'kharkiv', 4, null, 'uk' ], [ 'kyiv', 3, 'ru', 'ru' ] ] as [ $city, $term_id, $lang, $asked_lang ] ) {
			$this->find( 'лікар', $city, $lang );

			$this->assertSame(
				[
					'numberposts' => -1,
					'post_type'   => 'employee',
					'post_status' => 'publish',
					'lang'        => $asked_lang,
					'tax_query'   => [ [ 'taxonomy' => 'service-city', 'field' => 'term_id', 'terms' => $term_id ] ],
				],
				$this->asked,
				'No orderby: the team page\'s order, as the team block asks; without a language, the page\'s current one.'
			);
		}
	}

	public function test_name_matches_come_before_position_matches_each_in_the_teams_order(): void {
		$this->assertSame( [ 12, 11, 14 ], $this->find( 'хірург' ) );
		$this->assertSame( [ 11, 13, 14 ], $this->find( 'лікар' ) );
	}

	public function test_a_query_without_a_counted_word_or_a_site_without_its_city_finds_nobody(): void {
		$this->assertSame( [], $this->find( 'ла' ) );
		$this->assertNull( $this->asked );

		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'get_term_by' )->justReturn( false );
		$this->assertSame( [], StaffSearch::find( 'лікар' ) );
	}
}
