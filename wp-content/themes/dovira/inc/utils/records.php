<?php
/**
 * Records — contact requests, vacancy applications and blood-donor
 * questionnaires — hold people's personal data, and their content is shown
 * only to staff who process them: the right the support role and the
 * administrator have (`edit_others_conversations`). Anyone else asking for a
 * record on the front end — its page, its embed or feed, a list of records,
 * the page of a file attached to one — is redirected home before anything of
 * it is sent.
 */

/** The post types that are records. */
const DOVIRA_RECORD_TYPES = [ 'conversation', 'application', 'questionary' ];

/**
 * Whether the current viewer may see records of this type.
 *
 * The type's `edit_others_posts` capability, never `read_post`: the records
 * are `publish`, and core maps `read_post` of a public status to plain `read`.
 *
 * @param string $type A post type.
 *
 * @return bool
 */
function dovira_viewer_may_see_record( string $type ): bool {
	$object = get_post_type_object( $type );

	return null !== $object && current_user_can( $object->cap->edit_others_posts );
}

/**
 * The record types the main front-end query asks for: a record's own page
 * (its embed and feed too), a list named by the `post_type` query var, or the
 * page of a file attached to a record.
 *
 * @return list<string>
 */
function dovira_requested_record_types(): array {
	$asked = (array) get_query_var( 'post_type' );

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$asked[] = $post->post_type;
			if ( 'attachment' === $post->post_type && $post->post_parent > 0 ) {
				$asked[] = (string) get_post_type( $post->post_parent );
			}
		}
	}

	return array_values( array_intersect( DOVIRA_RECORD_TYPES, $asked ) );
}

/**
 * Whether the front-end request asks for a record the viewer may not see.
 *
 * @return bool
 */
function dovira_record_request_refused(): bool {
	foreach ( dovira_requested_record_types() as $type ) {
		if ( ! dovira_viewer_may_see_record( $type ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Redirects a refused request home and stops, so the redirect carries no page.
 *
 * @return void
 */
function dovira_guard_record_pages(): void {
	if ( dovira_record_request_refused() ) {
		wp_safe_redirect( home_url() );
		exit;
	}
}

add_action( 'template_redirect', 'dovira_guard_record_pages', 1 );

/**
 * Refuses the oEmbed data of a record the viewer may not see, so
 * `/wp-json/oembed/1.0/embed` answers 404 for a record's address.
 *
 * @param array|false $data The embed data.
 * @param WP_Post     $post The embedded post.
 *
 * @return array|false
 */
function dovira_refuse_record_embed( $data, WP_Post $post ) {
	if ( in_array( $post->post_type, DOVIRA_RECORD_TYPES, true ) && ! dovira_viewer_may_see_record( $post->post_type ) ) {
		return false;
	}

	return $data;
}

add_filter( 'oembed_response_data', 'dovira_refuse_record_embed', 10, 2 );
