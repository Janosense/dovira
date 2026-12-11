<?php

namespace dovira\PageCache;

/**
 * Marks every way what a public page shows can change, and drops every copy
 * of the install once, at the end of the request that changed it.
 *
 * A change is marked on the WordPress hooks that follow it — in wp-admin,
 * through the connector, by a `wp dovira` command or by WordPress's own timer
 * — and `dovira_content_changed` is fired on `shutdown`, so a request that
 * writes many pieces (a post and then its fields, a run of options) drops
 * once, after its last write. Any code may also fire the action itself after
 * a write no hook marks. A form record, its file, a revision, a draft and the
 * options of other features or of WordPress's housekeeping mark nothing.
 */
final class Changes {

	public const ACTION = 'dovira_content_changed';

	/**
	 * Hooks that only follow a change of what a page shows. The reset of
	 * Simple Custom Post Order fires nothing of its own, so its request is
	 * marked before the plugin's handler runs.
	 */
	private const ALWAYS = [
		'created_term',
		'edited_term',
		'delete_term',
		'pll_save_strings_translations',
		'wp_update_nav_menu',
		'wp_delete_nav_menu',
		'wp_update_nav_menu_item',
		'customize_save_after',
		'scp_update_menu_order',
		'scp_update_menu_order_tags',
		'wp_ajax_scpo_reset_order',
		'emr/cache/flush',
		'wpcf7_after_save',
		'profile_update',
		'switch_theme',
		'activated_plugin',
		'deactivated_plugin',
		'upgrader_process_complete',
		'permalink_structure_changed',
	];

	/** Post types with no page of their own whose posts a page still shows. */
	private const SHOWN_TYPES = [ 'nav_menu_item', 'wpcf7_contact_form', 'wp_block', 'custom_css' ];

	/** Post fields WordPress writes while staff only open a post. */
	private const IGNORED_META = [ '_edit_lock', '_edit_last' ];

	/** Options a page prints: the site's, Polylang's, Yoast's titles and social. */
	private const OPTIONS = [
		'blogname',
		'blogdescription',
		'show_on_front',
		'page_on_front',
		'page_for_posts',
		'date_format',
		'time_format',
		'permalink_structure',
		'site_icon',
		'sticky_posts',
		'polylang',
		'wpseo_titles',
		'wpseo_social',
	];

	/** The «Settings» page in each language, and the theme's own options. */
	private const OPTION_PREFIXES = [ 'options_', '_options_', 'theme_mods_' ];

	/**
	 * Yoast keeps its own bookkeeping (counts, timestamps) in the option
	 * `wpseo` beside the settings a page prints: the site verification codes
	 * (`*verify`) and what it removes from the page's head (`remove_*`). Only
	 * a change of those marks.
	 */
	private const YOAST = 'wpseo';

	/** Where Polylang keeps the string translations of a language. */
	private const STRINGS_META = '_pll_strings_translations';

	private Store $store;
	private bool $changed = false;

	public function __construct( Store $store ) {
		$this->store = $store;
	}

	/**
	 * Watches the changes of this install and drops its copies on the action.
	 */
	public static function register(): void {
		( new self( new Store( WP_CONTENT_DIR . '/' . Store::FOLDER ) ) )->hook();
	}

	public function hook(): void {
		foreach ( self::ALWAYS as $hook ) {
			add_action( $hook, [ $this, 'mark' ], 0, 0 );
		}

		add_action( 'save_post', [ $this, 'on_post' ], 10, 2 );
		add_action( 'transition_post_status', [ $this, 'on_transition' ], 10, 3 );
		add_action( 'deleted_post', [ $this, 'on_post' ], 10, 2 );
		foreach ( [ 'add_attachment', 'edit_attachment', 'delete_attachment' ] as $hook ) {
			add_action( $hook, [ $this, 'on_post_id' ], 10, 1 );
		}
		add_action( 'set_object_terms', [ $this, 'on_post_id' ], 10, 1 );
		foreach ( [ 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ] as $hook ) {
			add_action( $hook, [ $this, 'on_post_meta' ], 10, 3 );
		}
		foreach ( [ 'added_term_meta', 'updated_term_meta', 'deleted_term_meta' ] as $hook ) {
			add_action( $hook, [ $this, 'on_term_meta' ], 10, 3 );
		}
		foreach ( [ 'added_option', 'updated_option', 'deleted_option' ] as $hook ) {
			add_action( $hook, [ $this, 'on_option' ], 10, 3 );
		}

		// Last, after the writes other code makes on `shutdown` itself.
		add_action( 'shutdown', [ $this, 'flush' ], PHP_INT_MAX, 0 );
		add_action( self::ACTION, [ $this->store, 'drop_all' ], 10, 0 );
	}

	/**
	 * Marks the request as one that changed what a page shows.
	 */
	public function mark(): void {
		$this->changed = true;
	}

	/**
	 * Fires the action once if the request changed anything.
	 */
	public function flush(): void {
		if ( $this->changed ) {
			$this->changed = false;
			do_action( self::ACTION );
		}
	}

	/**
	 * A post saved or deleted.
	 *
	 * @param mixed $post
	 */
	public function on_post( $id, $post = null ): void {
		if ( $post instanceof \WP_Post && $this->shows( $post, $post->post_status ) ) {
			$this->mark();
		}
	}

	/**
	 * A post's status changed: a change when it was or becomes shown.
	 *
	 * @param mixed $post
	 */
	public function on_transition( $new_status, $old_status, $post ): void {
		if ( $post instanceof \WP_Post && ( $this->shows( $post, (string) $new_status ) || $this->shows( $post, (string) $old_status ) ) ) {
			$this->mark();
		}
	}

	/**
	 * An attachment or the terms of a post, by the post's id.
	 *
	 * @param mixed $id
	 */
	public function on_post_id( $id ): void {
		$post = get_post( (int) $id );
		if ( $post instanceof \WP_Post && $this->shows( $post, $post->post_status ) ) {
			$this->mark();
		}
	}

	/**
	 * A field of a post: the connector's price-row write and the fields a
	 * command writes after the post are seen here.
	 *
	 * @param mixed $meta_id
	 * @param mixed $object_id
	 * @param mixed $meta_key
	 */
	public function on_post_meta( $meta_id, $object_id, $meta_key ): void {
		if ( ! in_array( (string) $meta_key, self::IGNORED_META, true ) ) {
			$this->on_post_id( $object_id );
		}
	}

	/**
	 * @param mixed $meta_id
	 * @param mixed $object_id
	 * @param mixed $meta_key
	 */
	public function on_term_meta( $meta_id, $object_id, $meta_key ): void {
		if ( self::STRINGS_META === $meta_key ) {
			$this->mark();
		}
	}

	/**
	 * An option added, updated or deleted. For an update the old and the new
	 * value come too; for an addition the value comes second.
	 *
	 * @param mixed $name
	 * @param mixed $old
	 * @param mixed $new
	 */
	public function on_option( $name, $old = null, $new = null ): void {
		$name = (string) $name;
		if ( self::YOAST === $name ) {
			if ( $this->yoast_shown( $old, $new ) ) {
				$this->mark();
			}
			return;
		}

		if ( in_array( $name, self::OPTIONS, true ) ) {
			$this->mark();
			return;
		}

		foreach ( self::OPTION_PREFIXES as $prefix ) {
			if ( str_starts_with( $name, $prefix ) ) {
				$this->mark();
				return;
			}
		}
	}

	/**
	 * Whether two values of Yoast's `wpseo` differ in a setting a page prints.
	 *
	 * @param mixed $old
	 * @param mixed $new
	 */
	private function yoast_shown( $old, $new ): bool {
		$old = is_array( $old ) ? $old : [];
		$new = is_array( $new ) ? $new : [];
		foreach ( array_unique( array_merge( array_keys( $old ), array_keys( $new ) ) ) as $key ) {
			$key = (string) $key;
			if ( ( str_ends_with( $key, 'verify' ) || str_starts_with( $key, 'remove_' ) ) && ( $old[ $key ] ?? null ) !== ( $new[ $key ] ?? null ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether a post in a status is shown on a public page: a published post
	 * of a public type or of a type a page shows; any attachment but the file
	 * of a form record.
	 */
	private function shows( \WP_Post $post, string $status ): bool {
		if ( 'attachment' === $post->post_type ) {
			$parent = $post->post_parent > 0 ? get_post( $post->post_parent ) : null;

			return ! $parent instanceof \WP_Post || $this->shown_type( $parent->post_type );
		}

		return 'publish' === $status && $this->shown_type( $post->post_type );
	}

	private function shown_type( string $type ): bool {
		return in_array( $type, self::SHOWN_TYPES, true )
			|| in_array( $type, (array) get_post_types( [ 'public' => true ] ), true );
	}
}
