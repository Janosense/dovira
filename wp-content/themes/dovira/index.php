<?php get_header(); ?>
	<main>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( ! is_front_page() ) : ?>
				<!-- BREADCRUMBS start -->
				<div class="breadcrumbs">
					<div class="wrapper">
						<ul class="breadcrumbs__list">
							<li class="breadcrumbs__item">
								<a href="<?= esc_url( \dovira\Seo\HomeLink::url() ); ?>" class="breadcrumbs__link"><?= dovira_translate_string('Home'); ?></a>
							</li>
							<li class="breadcrumbs__item">
								<span class="breadcrumbs__current"><?php the_title(); ?></span>
							</li>
						</ul>
					</div>
				</div>
				<!-- BREADCRUMBS end -->
			<?php endif; ?>
			<?php the_content(); ?>
			<?php get_template_part( 'template-parts/seo-description' ); ?>
		<?php endwhile; ?>
	</main>
<?php get_footer();
