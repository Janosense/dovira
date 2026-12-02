<?php
/**
 * Tests for dovira_wpcf7_submit_action() — the form-to-record pipeline
 * (test-critical zone, root CLAUDE.md), with the form «Записатись» opens.
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\SiteSearch;

use Brain\Monkey\Functions;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Every test runs in a process of its own: the bot token is a constant, which
 * cannot be undefined (docs/TESTING.md → Rules).
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState( false )]
final class BookingRequestTest extends TestCase {

	/** The form named in the Ukrainian setting; the Russian one names none. */
	private const BOOKING = 2000;
	private const CONTACT = 6;

	/**
	 * What was done, in order.
	 *
	 * @var list<string>
	 */
	private array $log = [];

	/**
	 * The fields of the record.
	 *
	 * @var array<string, string>
	 */
	private array $fields = [];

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
		Functions\when( 'get_option' )->justReturn( [ 111 => 111 ] );
		Functions\when( 'wp_insert_post' )->alias(
			function ( array $post ): int {
				$this->log[] = 'insert ' . $post['post_type'] . ': ' . $post['post_title'];

				return 77;
			}
		);
		Functions\when( 'update_field' )->alias(
			function ( string $name, string $value, int $post_id ): void {
				self::assertSame( 77, $post_id );
				$this->log[]           = 'field ' . $name;
				$this->fields[ $name ] = $value;
			}
		);
		Functions\when( 'wp_remote_get' )->alias(
			function ( string $url, array $args ): \WP_Error {
				$this->log[] = 'telegram: ' . $args['body']['text'];

				return new \WP_Error( 'http_request_failed', 'timeout' );
			}
		);

		$_POST = [
			'your-name'         => 'Олена',
			'your-phone'        => '+38 (050) 111-22-33',
			'pet-name'          => 'Мурка',
			'your-email'        => '',
			'your-message'      => '',
			'price-row'         => 'Стерилізація кішки',
			'price-row-service' => 'Ендоскопія',
		];
	}

	protected function tearDown(): void {
		$_POST = [];
		putenv( 'IS_DDEV_PROJECT' );
		parent::tearDown();
	}

	private static function submit( int $form_id, string $status = 'mail_sent' ): void {
		dovira_wpcf7_submit_action(
			null,
			[
				'contact_form_id' => $form_id,
				'status'          => $status,
			]
		);
	}

	public function test_a_request_is_saved_with_its_price_row_before_telegram_is_called_and_survives_its_failure(): void {
		self::submit( self::BOOKING );

		$this->assertSame( 'insert conversation: Олена | +38 (050) 111-22-33', $this->log[0] );
		$this->assertSame( 'Мурка', $this->fields['pet_name'] );
		$this->assertSame( 'Стерилізація кішки — Ендоскопія', $this->fields['price_row'] );

		// The one request, which failed, came last: nothing was done after it.
		$telegram = array_keys( array_filter( $this->log, static fn( string $entry ): bool => str_starts_with( $entry, 'telegram' ) ) );
		$this->assertSame( [ count( $this->log ) - 1 ], $telegram );
		$this->assertStringEndsWith( "\nЗапис на: Стерилізація кішки — Ендоскопія", $this->log[ $telegram[0] ] );
	}

	public function test_a_submission_of_the_ordinary_contact_form_has_no_price_row(): void {
		self::submit( self::CONTACT );

		$this->assertSame( [ 'name', 'pet_name', 'pet_type', 'phone', 'email', 'message' ], array_keys( $this->fields ) );
		$this->assertStringNotContainsString( 'Запис на', implode( "\n", $this->log ) );
		$this->assertCount( 8, $this->log, 'One record, its six fields and one message.' );
	}

	public function test_a_refused_submission_leaves_no_record(): void {
		self::submit( self::BOOKING, 'validation_failed' );
		self::submit( self::CONTACT, 'validation_failed' );

		putenv( 'IS_DDEV_PROJECT=true' );
		self::submit( self::BOOKING, 'validation_failed' );
		self::submit( self::CONTACT, 'acceptance_missing' );

		$this->assertSame( [], $this->log );
	}
}
