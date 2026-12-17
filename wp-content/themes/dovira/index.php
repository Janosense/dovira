<?php get_header(); ?>
	<main>
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php the_content(); ?>
			<?php get_template_part( 'template-parts/seo-description' ); ?>
		<?php endwhile; ?>
	</main>
<?php get_footer();
