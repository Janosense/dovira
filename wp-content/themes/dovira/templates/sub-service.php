<?php
/**
 * Template Name: Sub-Service
 * Template Post Type: service
 */

get_header(); ?>
<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
<?php while ( have_posts() ) :
	the_post(); ?>
	<section class="section section--mb-small">
		<div class="wrapper">
			<header class="section__header">
				<h1 class="heading heading--h1"><?php the_title(); ?></h1>
			</header>
		</div>
	</section>
	<?php the_content(); ?>
<?php endwhile; ?>

<?php get_footer(); ?>
