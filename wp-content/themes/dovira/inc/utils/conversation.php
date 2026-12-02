<?php

use dovira\SiteSearch\BookingForm;
use dovira\SiteSearch\BookingRow;

/**
 * Whether a form's submission becomes a conversation: one that was accepted and
 * sent. In DDEV, where the mail and reCAPTCHA of the live site do not work, any
 * that was not refused for its answers.
 *
 * @param string $status The status of the submission.
 *
 * @return bool
 */
function dovira_is_submission_accepted( string $status ): bool {
	if ( 'true' === getenv( 'IS_DDEV_PROJECT' ) ) {
		return ! in_array( $status, [ 'validation_failed', 'acceptance_missing' ], true );
	}

	return 'mail_sent' === $status;
}

/**
 * The pet types the contact form asks about: the value it posts and the name
 * staff see in the conversation card.
 *
 * @return array<string, string>
 */
function dovira_pet_types(): array {
	return [
		'cat'   => 'Кіт',
		'dog'   => 'Собака',
		'other' => 'Хтось інший',
	];
}

/**
 * The pet type of a submission: one of dovira_pet_types(), or '' for no
 * choice and for any other value.
 *
 * @param mixed $posted The posted value.
 *
 * @return string
 */
function dovira_pet_type( $posted ): string {
	return is_string( $posted ) && array_key_exists( $posted, dovira_pet_types() ) ? $posted : '';
}

/**
 * The `pet-type` field of a form posts the part after the pipe of each option
 * ("Кіт|cat" → cat) while it shows the part before it. Only this field: in
 * another field the part after the pipe may be a recipient's e-mail, which
 * must never reach the page. Callback of `wpcf7_form_tag`.
 *
 * @param mixed $tag The scanned form-tag, an array in Contact Form 7 6.
 *
 * @return mixed
 */
function dovira_pet_type_form_tag( $tag ) {
	if ( ! is_array( $tag ) || 'pet-type' !== ( $tag['name'] ?? '' ) ) {
		return $tag;
	}

	$tag['values'] = array_map(
		static function ( $value ): string {
			$value = (string) $value;
			$pipe  = strpos( $value, '|' );

			return trim( false === $pipe ? $value : substr( $value, $pipe + 1 ) );
		},
		(array) ( $tag['raw_values'] ?? [] )
	);

	return $tag;
}

add_filter( 'wpcf7_form_tag', 'dovira_pet_type_form_tag' );

/**
 * Function for `wpcf7_submit` action-hook.
 *
 * @param  $that
 * @param  $result
 *
 * @return void
 */
function dovira_wpcf7_submit_action( $that, $result ) {
	$form_id = (int) $result['contact_form_id'];

	$is_franchise = in_array( $form_id, [ 1430, 1695 ], true ); // Franchising Form UA, RU
	$is_contact   = in_array( $form_id, [ 6, 1692 ], true ); // Contact Form UA, RU
	// Feature site-search: the form «Записатись» opens, named in the settings.
	$is_booking = BookingForm::is( $form_id );

	if ( ! ( $is_franchise || $is_contact || $is_booking ) || ! dovira_is_submission_accepted( (string) $result['status'] ) ) {
		return;
	}

	$post_title = sanitize_text_field( $_POST['your-name'] ?? '' ) . ' | ' . sanitize_text_field( $_POST['your-phone'] ?? '' );
	if ( $is_franchise ) {
		$post_title = 'Франшиза: ' . $post_title;
	}

	$post_data = array(
		'post_title'  => $post_title,
		'post_status' => 'publish',
		'post_author' => 1,
		'post_type'   => 'conversation',
	);

	$post_id = wp_insert_post( $post_data );

	if ( ! is_wp_error( $post_id ) ) {
		update_field( 'name', sanitize_text_field( $_POST['your-name'] ?? '' ), $post_id );

		if ( ! $is_franchise ) {
			update_field( 'pet_name', sanitize_text_field( $_POST['pet-name'] ?? '' ), $post_id );
		}

		if ( $is_contact ) {
			update_field( 'pet_type', dovira_pet_type( $_POST['pet-type'] ?? '' ), $post_id );
		}

		update_field( 'phone', sanitize_text_field( $_POST['your-phone'] ?? '' ), $post_id );
		update_field( 'email', sanitize_text_field( $_POST['your-email'] ?? '' ), $post_id );
		update_field( 'message', sanitize_text_field( $_POST['your-message'] ?? '' ), $post_id );

		$price_row = $is_booking ? BookingRow::text( $_POST ) : '';
		if ( '' !== $price_row ) {
			update_field( 'price_row', $price_row, $post_id );
		}

		dovira_telegram_notify( dovira_conversation_telegram_message( $form_id, $price_row ) );
	}
}

add_action( 'wpcf7_submit', 'dovira_wpcf7_submit_action', 10, 2 );

/**
 * @param array $columns
 *
 * @return array
 */
function dovira_add_custom_conversation_columns( array $columns ): array {
	unset( $columns['date'] );

	$columns['is_processed']        = __( 'Is processed?', 'dovira' );
	$columns['responsible_persons'] = __( 'Responsible persons', 'dovira' );
	$columns['custom_date']         = __( 'Date', 'dovira' );
	$columns['processing_date']     = __( 'Processing date', 'dovira' );

	return $columns;
}

add_filter( 'manage_conversation_posts_columns', 'dovira_add_custom_conversation_columns' );

/**
 * @param string $column_name
 * @param int $post_id
 *
 * @return void
 */
function dovira_fill_custom_conversation_columns( string $column_name, int $post_id ): void {
	switch ( $column_name ) {
		case 'is_processed':
			$is_processed = dovira_get_acf_field( 'is_processed', $post_id );
			echo ! $is_processed ? "<span class='entity-status entity-status--new'>Нове</span>" : "<span class='entity-status entity-status--processed'>Опрацьовано</span>";
			break;
		case 'custom_date':
			echo get_the_date( 'd.m.Y H:i', $post_id );
			break;
		case 'responsible_persons':
			$responsible_persons = get_post_meta( $post_id, 'responsible_persons', true );
			if ( ! empty( $responsible_persons ) ) {
				$responsible_persons_str = '';
				foreach ( $responsible_persons as $responsible_person ) {
					$responsible_persons_str .= $responsible_person['name'] . '<br>';
				}
				echo $responsible_persons_str;

			} else {
				echo '-';
			}
			break;
		case 'processing_date':
			$processing_date = get_post_meta( $post_id, 'processing_date', true );
			if ( $processing_date ) {
				echo date( 'd.m.Y H:i', $processing_date );
			} else {
				echo '-';
			}
			break;

	}

}

add_action( 'manage_conversation_posts_custom_column', 'dovira_fill_custom_conversation_columns', 10, 2 );

function dovira_save_post_conversation_action( $post_id, $post, $update ) {
	if ( $post->post_status === 'publish' && ! wp_is_post_revision( $post_id ) && ! empty( $_POST['acf'] ) ) {
		if ( isset( $_POST['acf']['field_conversation_is_processed'] ) && $_POST['acf']['field_conversation_is_processed'] === '1' ) {
			update_post_meta( $post_id, 'processing_date', time() + 10800 );
		} else if ( isset( $_POST['acf']['field_conversation_is_processed'] ) && $_POST['acf']['field_conversation_is_processed'] === '0' ) {
			update_post_meta( $post_id, 'processing_date', 0 );
		}
	}
}

add_action( 'save_post_conversation', 'dovira_save_post_conversation_action', 10, 3 );
