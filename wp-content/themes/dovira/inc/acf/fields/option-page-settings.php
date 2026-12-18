<?php
/**
 * Option page Fonts Fields.
 *
 * @package cargill
 */

use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * @return void
 * @throws \StoutLogic\AcfBuilder\FieldNameCollisionException
 */
function acf_add_options_page_fonts_fields(): void {

	$fields = new FieldsBuilder( 'settings' );

	$fields->addTab( 'contacts_tab', [
		'label' => __( 'Contacts', 'dovira' ),
	] );

	$fields->addText( 'contacts_main_phone', array(
		'label' => __( 'Main Phone', 'dovira' ),
	) );
//
//	$fields->addEmail( 'contacts_email', array(
//		'label' => __( 'Main Email', 'dovira' ),
//	) );

	$fields->addText( 'contacts_telegram', array(
		'label' => __( 'Telegram', 'dovira' ),
	) );

	$fields->addText( 'contacts_viber', array(
		'label' => __( 'Viber', 'dovira' ),
	) );

	$fields->addRepeater( 'contacts_cities', array(
		'label'  => __( 'Cities', 'dovira' ),
		'layout' => 'block',
	) )
	       ->addText( 'city', array(
		       'label' => __( 'City', 'dovira' ),
	       ) )
	       ->addRepeater( 'phones', array(
		       'label' => __( 'Phones', 'dovira' ),
	       ) )
	       ->addText( 'number', array(
		       'label' => __( 'Phone Number', 'dovira' ),
	       ) )
	       ->endRepeater()
	       ->addTextarea( 'address', array(
		       'label'     => __( 'Address', 'dovira' ),
		       'rows'      => 4,
		       'new_lines' => 'br',
	       ) )
	       ->addTextarea( 'note', array(
		       'label'     => __( 'Note', 'dovira' ),
		       'rows'      => 3,
		       'new_lines' => 'br',
	       ) )
	       ->addText( 'schedule', array(
		       'label' => __( 'Schedule', 'dovira' ),
	       ) )
	       ->addText( 'schedule_shop', array(
		       'label' => __( 'Schedule Shop', 'dovira' ),
	       ) )
	       ->addUrl( 'map_link', array(
		       'label' => __( 'Map URL', 'dovira' ),
	       ) )
	       ->addTextarea( 'map_iframe', array(
		       'label' => __( 'Map iframe', 'dovira' ),
		       'rows'  => 3,
	       ) )
	       ->addEmail( 'email', array(
		       'label' => __( 'Email', 'dovira' ),
	       ) )
	       ->addUrl( 'instagram_link', array(
		       'label' => __( 'Instagram link', 'dovira' ),
	       ) )
	       // Feature seo: what only the home page's structured data says of an address.
	       ->addText( 'postal_code', array(
		       'label'        => __( 'Postal code', 'dovira' ),
		       'instructions' => __( 'Only for search engines, like every field below: visitors do not see it.', 'dovira' ),
	       ) )
	       ->addImage( 'photo', array(
		       'label'         => __( 'Photo of the clinic', 'dovira' ),
		       'return_format' => 'id',
		       'preview_size'  => 'thumbnail',
	       ) )
	       ->addTrueFalse( 'is_round_the_clock', array(
		       'label'         => __( 'Open round the clock', 'dovira' ),
		       'instructions'  => __( 'The schedule above stays what visitors read: when it changes, change the hours here too.', 'dovira' ),
		       'ui'            => 1,
		       'ui_on_text'    => __( 'Yes', 'dovira' ),
		       'ui_off_text'   => __( 'No', 'dovira' ),
		       'default_value' => 0,
	       ) )
	       ->addCheckbox( 'opening_days', array(
		       'label'         => __( 'Opening days', 'dovira' ),
		       'choices'       => \dovira\Seo\OpeningHours::day_choices(),
		       'layout'        => 'horizontal',
		       'return_format' => 'value',
	       ) )
	       ->conditional( 'is_round_the_clock', '!=', '1' )
	       ->addTimePicker( 'opens_at', array(
		       'label'          => __( 'Opens at', 'dovira' ),
		       'display_format' => 'H:i',
		       'return_format'  => 'H:i',
	       ) )
	       ->conditional( 'is_round_the_clock', '!=', '1' )
	       ->addTimePicker( 'closes_at', array(
		       'label'          => __( 'Closes at', 'dovira' ),
		       'display_format' => 'H:i',
		       'return_format'  => 'H:i',
	       ) )
	       ->conditional( 'is_round_the_clock', '!=', '1' )
	       // Feature seo: the address's reviews, kept in Ukrainian for both languages.
	       ->addNumber( \dovira\Seo\Reviews::RATING, array(
		       'label'        => __( 'Rating in Google', 'dovira' ),
		       'instructions' => __( 'As Google Maps shows it. The rating, the reviews and the two Google addresses are one for both languages and are kept in the Ukrainian «Settings».', 'dovira' ),
		       'min'          => 1,
		       'max'          => 5,
		       'step'         => 0.1,
	       ) )
	       ->addNumber( \dovira\Seo\Reviews::COUNT, array(
		       'label' => __( 'Number of reviews in Google', 'dovira' ),
		       'min'   => 0,
		       'step'  => 1,
	       ) )
	       ->addUrl( \dovira\Seo\Reviews::ALL_URL, array(
		       'label' => __( 'All reviews in Google', 'dovira' ),
	       ) )
	       ->addUrl( \dovira\Seo\Reviews::FORM_URL, array(
		       'label' => __( 'Review form in Google', 'dovira' ),
	       ) )
	       ->addRepeater( \dovira\Seo\Reviews::LIST, array(
		       'label'        => __( 'Reviews', 'dovira' ),
		       'instructions' => __( 'Copied from Google Maps, each in the language it was written in.', 'dovira' ),
		       'layout'       => 'block',
		       'button_label' => __( 'Add a review', 'dovira' ),
	       ) )
	       ->addText( 'author', array(
		       'label'    => __( 'Author', 'dovira' ),
		       'required' => 1,
		       'wrapper'  => array( 'width' => '40' ),
	       ) )
	       ->addNumber( 'rating', array(
		       'label'    => __( 'Rating', 'dovira' ),
		       'required' => 1,
		       'min'      => 1,
		       'max'      => 5,
		       'step'     => 1,
		       'wrapper'  => array( 'width' => '20' ),
	       ) )
	       ->addDatePicker( 'date', array(
		       'label'          => __( 'Date', 'dovira' ),
		       'required'       => 1,
		       'display_format' => 'd.m.Y',
		       'return_format'  => 'Y-m-d',
		       'first_day'      => 1,
		       'wrapper'        => array( 'width' => '40' ),
	       ) )
	       ->addTextarea( 'text', array(
		       'label' => __( 'Text', 'dovira' ),
		       'rows'  => 4,
	       ) )
	       ->addTextarea( 'reply', array(
		       'label' => __( 'Reply of the clinic', 'dovira' ),
		       'rows'  => 3,
	       ) )
	       ->endRepeater();

	$fields->addTab( 'social_links_tab', [
		'label' => __( 'Social links', 'dovira' ),
	] );

	$fields->addRepeater( 'social_links', array(
		'label' => __( 'Social links', 'dovira' ),
	) )
	       ->addURL( 'url', array(
		       'label' => __( 'Social network URL', 'dovira' ),
	       ) )
	       ->addTrueFalse( 'is_icon_image_file', array(
		       'label'         => __( 'Image or SVG tag?', 'dovira' ),
		       'ui'            => 1,
		       'ui_on_text'    => __( 'Image', 'dovira' ),
		       'ui_off_text'   => __( 'SVG tag', 'dovira' ),
		       'default_value' => 1
	       ) )
	       ->addImage( 'icon_image', array(
		       'label'             => __( 'Social network Icon', 'dovira' ),
		       'required'          => 1,
		       'conditional_logic' => array(
			       array(
				       array(
					       'field'    => 'is_icon_image_file',
					       'operator' => '==',
					       'value'    => 1,
				       ),
			       ),
		       )
	       ) )
	       ->addTextarea( 'icon_svg_tag', array(
		       'label'             => __( 'Social network Icon', 'dovira' ),
		       'required'          => 1,
		       'conditional_logic' => array(
			       array(
				       array(
					       'field'    => 'is_icon_image_file',
					       'operator' => '==',
					       'value'    => 0
				       ),
			       ),
		       ),
	       ) );

	// Feature site-search: the form «Записатись» opens, named per language.
	$fields->addTab( 'booking_tab', [
		'label' => __( 'Booking', 'dovira' ),
	] );

	$fields->addSelect( 'booking_form', array(
		'label'         => __( 'Booking form', 'dovira' ),
		'instructions'  => __( 'The contact form the booking dialog shows in this language. Without it no booking button is shown.', 'dovira' ),
		'choices'       => \dovira\SiteSearch\BookingForm::choices(),
		'allow_null'    => 1,
		'return_format' => 'value',
	) );

	// Feature site-search: the synonym dictionary, kept in Ukrainian for both languages.
	$fields->addTab( 'search_tab', [
		'label' => __( 'Search', 'dovira' ),
	] );

	$fields->addMessage( 'search_synonyms_note', __( 'Words that mean the same for the search: a visitor who types one of them also finds what is named by the others. The list is one for both languages and is kept in the Ukrainian «Settings».', 'dovira' ), array(
		'label' => __( 'Synonym dictionary', 'dovira' ),
	) );

	$fields->addRepeater( 'search_synonyms', array(
		'label'        => __( 'Groups', 'dovira' ),
		'instructions' => __( 'One group per row, its words or phrases separated by commas, in both languages together. Words of one or two letters are passed over.', 'dovira' ),
		'layout'       => 'table',
		'button_label' => __( 'Add a group', 'dovira' ),
	) )
	       ->addText( 'words', array(
		       'label' => __( 'Words that mean the same', 'dovira' ),
	       ) );

	// Feature site-search: the quick links, kept in Ukrainian for both languages.
	$fields->addMessage( 'search_quick_links_note', __( 'A visitor who searches for exactly one of an entry’s words sees a card that leads to its page, above the results. The list is one for both languages and is kept in the Ukrainian «Settings»; a Russian page leads to the Russian copy.', 'dovira' ), array(
		'label' => __( 'Quick links', 'dovira' ),
	) );

	$fields->addRepeater( \dovira\SiteSearch\QuickLink::SETTING, array(
		'label'        => __( 'Entries', 'dovira' ),
		'instructions' => __( 'One page per row, with its words or phrases separated by commas, in both languages together.', 'dovira' ),
		'layout'       => 'table',
		'button_label' => __( 'Add a quick link', 'dovira' ),
	) )
	       ->addText( \dovira\SiteSearch\QuickLink::WORDS_FIELD, array(
		       'label' => __( 'Words', 'dovira' ),
	       ) )
	       ->addPostObject( \dovira\SiteSearch\QuickLink::PAGE_FIELD, array(
		       'label'         => __( 'Page', 'dovira' ),
		       'post_type'     => \dovira\SiteSearch\QuickLink::POST_TYPES,
		       'return_format' => 'id',
		       'allow_null'    => 1,
		       'ui'            => 1,
	       ) );

	// Feature site-search: the popular services, kept in Ukrainian for both languages.
	$fields->addMessage( 'search_popular_services_note', __( 'A search that finds nothing offers these services, in this order. The list is one for both languages and is kept in the Ukrainian «Settings»; a Russian page shows the Russian copies.', 'dovira' ), array(
		'label' => __( 'Popular services', 'dovira' ),
	) );

	$fields->addRelationship( \dovira\SiteSearch\PopularServices::SETTING, array(
		'label'         => __( 'Services', 'dovira' ),
		'post_type'     => array( 'service' ),
		'filters'       => array( 'search' ),
		'return_format' => 'id',
	) );

	$fields->setLocation( 'options_page', '==', 'acf-options-settings' );
	acf_add_local_field_group( $fields->build() );

}

add_action( 'acf/init', 'acf_add_options_page_fonts_fields' );
