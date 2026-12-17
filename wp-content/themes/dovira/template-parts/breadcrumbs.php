<?php
/**
 * The breadcrumb row of the open page, from the trail its markup carries too
 * (feature seo, docs/features/seo/FEATURE.md). A page whose trail is itself
 * alone — the home page — or that has no trail prints no row.
 *
 * @var array $args {
 *     @type string $wrapper The width class of the row, when it is not the default one.
 * }
 */

$trail = \dovira\Seo\Trail::of_page();

if ( count( $trail ) < 2 ) {
	return;
}
?>
<!-- BREADCRUMBS start -->
<div class="breadcrumbs">
	<div class="<?= esc_attr( trim( 'wrapper ' . ( $args['wrapper'] ?? '' ) ) ); ?>">
		<ul class="breadcrumbs__list">
			<?php foreach ( $trail as $item ) : ?>
				<li class="breadcrumbs__item">
					<?php if ( null !== $item['url'] ) : ?>
						<a href="<?= esc_url( $item['url'] ); ?>" class="breadcrumbs__link"><?= esc_html( $item['name'] ); ?></a>
					<?php else : ?>
						<span class="breadcrumbs__current"><?= esc_html( $item['name'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
<!-- BREADCRUMBS end -->
