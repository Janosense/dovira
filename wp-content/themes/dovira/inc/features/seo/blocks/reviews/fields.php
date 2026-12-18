<?php
/**
 * Reviews Block Fields (feature seo).
 *
 * @package dovira
 */

use StoutLogic\AcfBuilder\FieldsBuilder;

$fields = new FieldsBuilder( 'reviews' );

$fields->addMessage( 'block-name', '<span style="font-weight: bold; font-size: 32px">REVIEWS</span>', array(
	'label' => __( 'Block name', 'dovira' ),
) );

$fields->addTab( 'general', array(
	'label' => __( 'General', 'dovira' ),
) );

$fields->addTrueFalse( 'is_visible', array(
	'label'         => __( 'Is Visible?', 'dovira' ),
	'ui'            => 1,
	'ui_on_text'    => __( 'Yes', 'dovira' ),
	'ui_off_text'   => __( 'No', 'dovira' ),
	'default_value' => 1,
) );

$fields->addText( 'heading', array(
	'label'        => __( 'Heading', 'dovira' ),
	'instructions' => __( 'The ratings and the reviews come from «Settings» → Contacts, in Ukrainian.', 'dovira' ),
) );

$fields->addNumber( 'per_page', array(
	'label'         => __( 'Reviews per page', 'dovira' ),
	'min'           => 1,
	'step'          => 1,
	'default_value' => \dovira\Seo\ReviewsPage::PER_PAGE,
) );

$fields->addSelect( 'margin_bottom', array(
	'label'         => __( 'Bottom Indent', 'dovira' ),
	'choices'       => array(
		'none'     => __( 'None', 'dovira' ),
		'small'    => __( 'Small', 'dovira' ),
		'standard' => __( 'Standard', 'dovira' ),
	),
	'default_value' => 'standard',
) );

$fields->setLocation( 'block', '==', 'acf/reviews' );

return $fields;
