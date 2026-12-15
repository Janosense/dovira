<?php

use StoutLogic\AcfBuilder\FieldsBuilder;

function acf_add_post_type_service_fields(): void {
	$fields = new FieldsBuilder( 'service', array(
		'title' => __( 'Service information', 'dovira' ),
	) );

	$fields->addImage( 'image', array(
		'label'        => __( 'Image', 'dovira' ),
		'required'     => true,
		'preview_size' => 'thumbnail',
	) );

	$fields->addWysiwyg( 'description', array(
		'label' => __( 'Description', 'dovira' ),
	) );

	$repeater = $fields->addRepeater( 'prices', array(
		'label'  => __( 'Prices', 'dovira' ),
		'layout' => 'table',
	) );

	$repeater->addTextarea( 'title', array(
		'label'   => __( 'Title', 'dovira' ),
		'rows'    => '5',
		'wrapper' => array(
			'width' => '30',
		),
	) );
	$repeater->addTextarea( 'description', array(
		'label'   => __( 'Description', 'dovira' ),
		'rows'    => '5',
		'wrapper' => array(
			'width' => '35',
		),
	) );

	// Feature price-list: a row's one price; without one the site shows the city's phone.
	$repeater->addNumber( 'price', array(
		'label'   => __( 'Price', 'dovira' ),
		'wrapper' => array(
			'width' => '10',
		),
	) );

	// Feature site-search: the page of this priced item, in the copy's own language.
	$repeater->addPostObject( 'price_page', array(
		'label'         => __( 'Price page', 'dovira' ),
		'post_type'     => array( 'service' ),
		'allow_null'    => 1,
		'multiple'      => 0,
		'return_format' => 'id',
		'wrapper'       => array(
			'width' => '25',
		)
	) );

	$fields->addTextarea( 'key_words', array(
		'label' => __( 'Keywords', 'dovira' ),
	) );

	$fields->addWysiwyg( 'seo_description', array(
		'label' => __( 'SEO description', 'dovira' ),
	));

	$fields->setLocation( 'post_type', '==', 'service' )
	       ->and('page_template', '!=', 'templates/sub-service.php')
	       ->and('page_template', '!=', 'templates/price-page.php');

	acf_add_local_field_group( $fields->build() );
}

add_action( 'acf/init', 'acf_add_post_type_service_fields' );
