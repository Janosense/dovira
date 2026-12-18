<?php

namespace dovira\Seo;

use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * The fields of an article (`post`) that name its author. Their names are
 * read by every copy of an article — the translate commands and the
 * connector's Russian copy.
 */
final class ArticleAuthorFields {

	public const KIND     = 'author_kind';
	public const STAFF    = 'author_staff';
	public const NAME     = 'author_name';
	public const POSITION = 'author_position';
	public const PHOTO    = 'author_photo';

	/** The kinds of author, the publishing user first: it stands for no choice. */
	public const BY_USER  = 'user';
	public const BY_STAFF = 'staff';
	public const BY_HAND  = 'typed';

	/** The fields whose text a translation changes. */
	public const TEXTS = [ self::NAME, self::POSITION ];

	/** Every field, each stored as its value and its ACF key. */
	public const ALL = [ self::KIND, self::STAFF, self::NAME, self::POSITION, self::PHOTO ];

	public static function register(): void {
		$fields = new FieldsBuilder( 'article_author', [
			'title'    => __( 'Author of the article', 'dovira' ),
			'position' => 'side',
		] );

		$fields->addRadio( self::KIND, [
			'label'         => __( 'Author', 'dovira' ),
			'choices'       => [
				self::BY_USER  => __( 'The user who published it', 'dovira' ),
				self::BY_STAFF => __( 'A staff member', 'dovira' ),
				self::BY_HAND  => __( 'Typed by hand', 'dovira' ),
			],
			'default_value' => self::BY_USER,
			'return_format' => 'value',
		] )
			->addPostObject( self::STAFF, [
				'label'         => __( 'Staff member', 'dovira' ),
				'post_type'     => [ StaffMember::POST_TYPE ],
				'return_format' => 'id',
				'allow_null'    => 1,
				'multiple'      => 0,
				'ui'            => 1,
			] )
			->conditional( self::KIND, '==', self::BY_STAFF )
			->addText( self::NAME, [ 'label' => __( 'Name', 'dovira' ) ] )
			->conditional( self::KIND, '==', self::BY_HAND )
			->addText( self::POSITION, [ 'label' => __( 'Position', 'dovira' ) ] )
			->conditional( self::KIND, '==', self::BY_HAND )
			->addImage( self::PHOTO, [
				'label'         => __( 'Photo', 'dovira' ),
				'return_format' => 'id',
				'preview_size'  => 'thumbnail',
			] )
			->conditional( self::KIND, '==', self::BY_HAND );

		$fields->setLocation( 'post_type', '==', 'post' );

		acf_add_local_field_group( $fields->build() );
	}
}
