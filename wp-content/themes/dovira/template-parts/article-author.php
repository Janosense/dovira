<?php
/**
 * The author block at the end of an article (feature seo,
 * docs/features/seo/FEATURE.md): photo, name, position; a staff member's name
 * and «About the doctor» lead to their page.
 *
 * @var array $args {
 *     @type \dovira\Seo\ArticleAuthor $author
 * }
 */

$author = $args['author'] ?? null;
if ( ! $author instanceof \dovira\Seo\ArticleAuthor || '' === $author->name ) {
	return;
}
?>
<aside class="article-author">
	<?php if ( $author->photo > 0 ) : ?>
		<?= wp_get_attachment_image( $author->photo, 'thumbnail', false, [
			'class' => 'article-author__photo',
			'alt'   => $author->name,
		] ); ?>
	<?php endif; ?>
	<div class="article-author__text">
		<span class="article-author__label"><?= esc_html( dovira_translate_string( 'Author' ) ); ?></span>
		<?php if ( $author->has_page() ) : ?>
			<a href="<?= esc_url( (string) $author->url ); ?>" class="article-author__name"><?= esc_html( $author->name ); ?></a>
		<?php else : ?>
			<span class="article-author__name"><?= esc_html( $author->name ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $author->position ) : ?>
			<span class="article-author__position"><?= esc_html( $author->position ); ?></span>
		<?php endif; ?>
		<?php if ( $author->has_page() ) : ?>
			<a href="<?= esc_url( (string) $author->url ); ?>" class="article-author__more"><?= esc_html( dovira_translate_string( 'About the doctor' ) ); ?></a>
		<?php endif; ?>
	</div>
</aside>
