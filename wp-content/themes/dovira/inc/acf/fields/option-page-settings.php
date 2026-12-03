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
	       ) );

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
