<?php
/**
 * Tests for the permissions of TelegramController's routes: the two manual
 * routes answer only an administrator, the bot's webhook stays open
 * (REST routes under dovira/v1, a test-critical zone of root CLAUDE.md).
 */

declare( strict_types=1 );

namespace dovira\Tests\Unit\Telegram;

use Brain\Monkey\Functions;
use dovira\TelegramController;
use dovira\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname( __DIR__, 3 ) . '/inc/rest-api/TelegramController.php';

/**
 * Each route's settings are recorded from register_rest_route(), and its
 * permission callback is called as WordPress would.
 */
final class ManualRoutesTest extends TestCase {

	/**
	 * The settings of each registered route, by its path.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private array $routes = [];

	/**
	 * The capabilities the current user has.
	 *
	 * @var list<string>
	 */
	private array $caps = [];

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'register_rest_route' )->alias(
			function ( string $namespace, string $route, array $args ): bool {
				$this->routes[ $namespace . $route ] = $args;

				return true;
			}
		);
		Functions\when( 'current_user_can' )->alias( fn( string $cap ): bool => in_array( $cap, $this->caps, true ) );

		( new TelegramController() )->register_routes();
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function manual_routes(): array {
		return [
			'send-test-message'  => [ 'dovira/v1/telegram/send-test-message/' ],
			'reset-telegram-log' => [ 'dovira/v1/telegram/reset-telegram-log/' ],
		];
	}

	#[DataProvider( 'manual_routes' )]
	public function test_a_manual_route_is_refused_to_anyone_but_an_administrator( string $route ): void {
		$allow = $this->routes[ $route ]['permission_callback'];

		$this->caps = [];
		$this->assertFalse( $allow(), 'no one signed in' );

		$this->caps = [ 'read', 'edit_posts', 'edit_others_posts', 'edit_others_conversations' ];
		$this->assertFalse( $allow(), 'an editor or the support role' );
	}

	#[DataProvider( 'manual_routes' )]
	public function test_a_manual_route_answers_an_administrator( string $route ): void {
		$this->caps = [ 'read', 'manage_options' ];

		$this->assertTrue( ( $this->routes[ $route ]['permission_callback'] )() );
	}

	public function test_the_bots_webhook_stays_open_to_anyone(): void {
		$this->assertSame( '__return_true', $this->routes['dovira/v1/telegram/handle-updates/']['permission_callback'] );
	}
}
