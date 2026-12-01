<?php
/**
 * Template Name: Сторінка ціни
 * Template Post Type: service
 *
 * Feature site-search: the page of one priced item (docs/features/site-search/FEATURE.md).
 */

get_header();
global $post;

$language         = (string) pll_current_language( 'slug' );
$services_page    = get_page_by_path( 'services' );
$services_page_id = $services_page ? (int) pll_get_post( $services_page->ID, $language ) : 0; ?>
<!-- BREADCRUMBS start -->
<div class="breadcrumbs">
	<div class="wrapper">
		<ul class="breadcrumbs__list">
			<li class="breadcrumbs__item">
				<a href="<?= esc_url( pll_home_url( $language ) ); ?>" class="breadcrumbs__link"><?= dovira_translate_string( 'Home' ); ?></a>
			</li>
			<?php if ( $services_page_id > 0 ) : ?>
				<li class="breadcrumbs__item">
					<a href="<?= esc_url( get_permalink( $services_page_id ) ); ?>" class="breadcrumbs__link"><?= dovira_translate_string( 'Services' ); ?></a>
				</li>
			<?php endif; ?>
			<?php if ( ! empty( $post->post_parent ) ) : ?>
				<li class="breadcrumbs__item">
					<a href="<?= esc_url( get_permalink( $post->post_parent ) ); ?>"
					   class="breadcrumbs__link"><?= get_the_title( $post->post_parent ); ?></a>
				</li>
			<?php endif; ?>
			<li class="breadcrumbs__item">
				<span class="breadcrumbs__current"><?php the_title(); ?></span>
			</li>
		</ul>
	</div>
</div>
<!-- BREADCRUMBS end -->
<?php while ( have_posts() ) :
	the_post(); ?>
	<section class="section section--mb-standard price-page">
		<div class="wrapper">
			<h1 class="heading heading--h3"><?php the_title(); ?></h1>
		</div>
	</section>
	<?php the_content(); ?>
<?php endwhile; ?>

<?php get_footer(); ?>
