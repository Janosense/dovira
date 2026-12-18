<?php get_header(); ?>
	<main>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'template-parts/breadcrumbs', null, [ 'wrapper' => 'wrapper--tight' ] ); ?>
			<article class="article">
				<div class="wrapper wrapper--tight article__wrapper">
					<?php
					// Feature seo: the dates of the article, the update only on another day.
					$updated = \dovira\Seo\ArticleDates::updated( (string) $post->post_date, (string) $post->post_modified );
					?>
					<div class="article__meta article__dates">
						<span><?= esc_html( dovira_translate_string( 'Published' ) ); ?> <time datetime="<?= esc_attr( (string) get_the_date( 'c' ) ); ?>"><?= esc_html( (string) get_the_date( 'd.m.Y' ) ); ?></time></span>
						<?php if ( null !== $updated ) : ?>
							<span aria-hidden="true">·</span>
							<span><?= esc_html( dovira_translate_string( 'Updated' ) ); ?> <time datetime="<?= esc_attr( (string) get_the_modified_date( 'c' ) ); ?>"><?= esc_html( (string) get_the_modified_date( 'd.m.Y' ) ); ?></time></span>
						<?php endif; ?>
					</div>
					<h1 class="heading heading--h2 article__heading"><?php the_title(); ?></h1>
					<?php the_post_thumbnail( 'full', [
						'class' => 'article__thumbnail',
						'alt' => get_the_title(),
					] ); ?>
					<div class="article__content">
						<?php the_content(); ?>
					</div>
					<?php get_template_part( 'template-parts/article-author', null, [ 'author' => \dovira\Seo\ArticleAuthor::of( $post ) ] ); ?>
				</div>
			</article>
		<?php endwhile; ?>
		<?php
		$posts = get_posts( array(
			'numberposts'  => 3,
			'post_type'    => 'post',
			'post__not_in' => array( $post->ID ),
			'fields'       => 'ids',
		) );
		if ( ! empty( $posts ) ) :
			acf_render_block( [
				'name' => 'acf/news',
				'id'   => 'article-news-' . $post->ID,
				'data' => [
					'is_visible' => 1,
					'_is_visible' => 'field_news_is_visible',
					'heading' => dovira_translate_string( 'Related news' ),
					'_heading' => 'field_news_heading',
					'heading_level' => 'h2',
					'_heading_level' => 'field_news_heading_level',
					'is_latest_news' => 0,
					'_is_latest_news' => 'field_news_is_latest_news',
					'news' => $posts,
					'_news' => 'field_news_news',
					'grid_columns' => 3,
					'_grid_columns' => 'field_news_grid_columns',
					'margin_bottom' => 'standard',
					'_margin_bottom' => 'field_news_margin_bottom',
				],
			], '', false, $post->ID, null, [
				'postId'   => $post->ID,
				'postType' => 'post',
			] );
		endif; ?>
	</main>
<?php get_footer();
