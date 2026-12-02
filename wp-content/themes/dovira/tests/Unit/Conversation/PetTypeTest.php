<?php
/**
 * Tests for the pet type of a contact form: the values its `pet-type` field
 * posts, and what dovira_wpcf7_submit_action() saves of it (form-to-record
 * pipeline, a test-critical zone of root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Conversation;

use Brain\Monkey\Functions;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Every test runs in a process of its own: the bot token is a constant, which
 * cannot be undefined (docs/TESTING.md → Rules).
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState( false )]
final class PetTypeTest extends TestCase {

	private const CONTACT   = 6;
	private const FRANCHISE = 1430;
	/** The form named in the booking setting, another than the contact form. */
	private const BOOKING = 2000;

	/**
	 * The fields of the record.
	 *
	 * @var array<string, string>
	 */
	private array $fields = [];

	private int $inserted = 0;

	protected function setUp(): void {
		parent::setUp();

		$theme = dirname( __DIR__, 3 );
		require_once $theme . '/inc/features/site-search/PriceRows.php';
		require_once $theme . '/inc/features/site-search/Settings.php';
		require_once $theme . '/inc/features/site-search/BookingForm.php';
		require_once $theme . '/inc/features/site-search/BookingRow.php';
		require_once $theme . '/inc/utils/telegram.php';
		// Adds its hooks when it is loaded, so only once Brain\Monkey is set up.
		require_once $theme . '/inc/utils/conversation.php';

		putenv( 'IS_DDEV_PROJECT' );
		define( 'DOVIRA_TELEGRAM_BOT_TOKEN', '123456:test-token' );

		$lang = '';
		\Brain\Monkey\Filters\expectAdded( 'acf/settings/current_language' )->zeroOrMoreTimes()->whenHappen(
			static function ( callable $language ) use ( &$lang ): void {
				$lang = $language();
			}
		);
		Functions\when( 'dovira_get_acf_field' )->alias(
			static function () use ( &$lang ): ?string {
				return 'uk' === $lang ? (string) self::BOOKING : null;
			}
		);

		Functions\when( 'wp_unslash' )->alias( 'stripslashes' );
		Functions\when( 'sanitize_text_field' )->alias( static fn( string $text ): string => trim( strip_tags( $text ) ) );
		Functions\when( 'is_wp_error' )->justReturn( false );
		Functions\when( 'get_site_url' )->justReturn( 'https://dovira.vet' );
		Functions\when( 'admin_url' )->justReturn( 'https://dovira.vet/wp-admin/edit.php?post_type=conversation' );
		Functions\when( 'get_option' )->justReturn( [] );
		Functions\when( 'wp_remote_get' )->justReturn( [] );
		Functions\when( 'wp_insert_post' )->alias(
			function (): int {
				++$this->inserted;

				return 77;
			}
		);
		Functions\when( 'update_field' )->alias(
			function ( string $name, string $value ): void {
				$this->fields[ $name ] = $value;
			}
		);

		$_POST = [
			'your-name'  => 'Олена',
			'your-phone' => '+38 (050) 111-22-33',
			'pet-name'   => 'Мурка',
		];
	}

	protected function tearDown(): void {
		$_POST = [];
		parent::tearDown();
	}

	private static function submit( int $form_id ): void {
		dovira_wpcf7_submit_action(
			null,
			[
				'contact_form_id' => $form_id,
				'status'          => 'mail_sent',
			]
		);
	}

	public function test_the_pet_type_field_posts_the_part_after_the_pipe_and_shows_the_part_before_it(): void {
		$tag = dovira_pet_type_form_tag(
			[
				'name'       => 'pet-type',
				'raw_values' => [ 'Кіт|cat', 'Собака|dog', 'Хтось інший|other' ],
				'values'     => [ 'Кіт', 'Собака', 'Хтось інший' ],
				'labels'     => [ 'Кіт', 'Собака', 'Хтось інший' ],
			]
		);

		$this->assertSame( [ 'cat', 'dog', 'other' ], $tag['values'] );
		$this->assertSame( [ 'Кіт', 'Собака', 'Хтось інший' ], $tag['labels'] );
	}

	public function test_another_field_keeps_what_it_shows_so_a_recipient_after_the_pipe_never_reaches_the_page(): void {
		$recipient = [
			'name'       => 'department',
			'raw_values' => [ 'Харків|kharkiv@example.com' ],
			'values'     => [ 'Харків' ],
			'labels'     => [ 'Харків' ],
		];

		$this->assertSame( $recipient, dovira_pet_type_form_tag( $recipient ) );
	}

	/**
	 * @return array<string, array{0: array<string, string>, 1: string}>
	 */
	public static function posted(): array {
		return [
			'a known pet type' => [ [ 'pet-type' => 'dog' ], 'dog' ],
			'an unknown value' => [ [ 'pet-type' => 'hamster' ], '' ],
			'no choice'        => [ [], '' ],
		];
	}

	/**
	 * @param array<string, string> $posted
	 */
	#[DataProvider( 'posted' )]
	public function test_a_contact_form_saves_a_known_pet_type_and_nothing_else( array $posted, string $saved ): void {
		$_POST += $posted;

		self::submit( self::CONTACT );

		$this->assertSame( 1, $this->inserted );
		$this->assertSame( $saved, $this->fields['pet_type'] );
	}

	public function test_a_franchise_or_another_booking_form_has_no_pet_type(): void {
		$_POST['pet-type'] = 'cat';

		self::submit( self::FRANCHISE );
		self::submit( self::BOOKING );

		$this->assertSame( 2, $this->inserted );
		$this->assertArrayNotHasKey( 'pet_type', $this->fields );
	}
}
