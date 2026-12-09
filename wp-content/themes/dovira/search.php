<?php get_header(); ?>
	<main>
		<div class="search-results">

			<!-- BREADCRUMBS start -->
			<div class="breadcrumbs">
				<div class="wrapper">
					<ul class="breadcrumbs__list">
						<li class="breadcrumbs__item">
							<a href="<?= home_url(); ?>" class="breadcrumbs__link"><?= dovira_translate_string('Home'); ?></a>
						</li>
						<li class="breadcrumbs__item">
							<span class="breadcrumbs__current"><?= dovira_translate_string('Search'); ?></span>
						</li>
					</ul>
				</div>
			</div>
			<!-- BREADCRUMBS end -->
			<?php
			$search_query_var = get_query_var( 's' );
			global $posts;
			// Feature site-search: the one rule that finds price rows, in this site's city.
			$sub_services = \dovira\SiteSearch\PriceSearch::find( $search_query_var, pll_current_language( 'slug' ) );
			// Feature site-search: a service tile leads to the first found row of its service.
			$row_addresses = \dovira\SiteSearch\PriceSearch::first_addresses( $sub_services );

			// Feature site-search: the page staff tied to the searched word.
			$quick_link = \dovira\SiteSearch\QuickLink::find( $search_query_var, pll_current_language( 'slug' ) );

			$search_posts  = [];
			$posts_by_meta = get_posts( [
				'numberposts' => - 1,
				'post_type'   => 'any',
				'meta_query'  => [
					'relation' => 'OR',
					[
						'key'     => 'key_words',
						'value'   => $search_query_var,
						'compare' => 'LIKE',
					],
					[
						'key'     => 'key_words_services',
						'value'   => $search_query_var,
						'compare' => 'LIKE',
					]
				],
			] );

			if ( ! empty( $posts ) || ! empty( $posts_by_meta ) ) :
				foreach ( $posts as $post_item ) :
					if ( ! isset( $search_posts[ $post_item->post_type ][ $post_item->ID ] ) ) {
						$search_posts[ $post_item->post_type ][ $post_item->ID ] = $post_item;
					}
				endforeach;
				foreach ( $posts_by_meta as $post_item ) :
					if ( ! isset( $search_posts[ $post_item->post_type ][ $post_item->ID ] ) ) {
						$search_posts[ $post_item->post_type ][ $post_item->ID ] = $post_item;
					}
				endforeach;
			endif;

			// Feature site-search: a price page is found through the price rows that name it, never as a tile,
			// nor is a service inside another one; the tiles come in the order of the results.
			$search_posts['service'] = \dovira\SiteSearch\TitleOrder::of(
				$search_query_var,
				array_filter(
					$search_posts['service'] ?? [],
					static fn( $service ): bool => 0 === $service->post_parent && ! \dovira\SiteSearch\PricePageLink::is_price_page( $service->ID )
				),
				static fn( $service ): \dovira\SiteSearch\Title => \dovira\SiteSearch\PriceRows::titles( $service, pll_current_language( 'slug' ) )
			);

			// Feature site-search: the team lists only the staff members of this city the rule finds by name and position.
			$search_posts['employee'] = \dovira\SiteSearch\StaffSearch::find( $search_query_var );

			// Feature search-stats: the browser module records the query with how many results are listed below.
			$search_stats_results = \dovira\SearchStats\ResultsCount::shown( $sub_services, $search_posts, null !== $quick_link ); ?>

			<div class="section section--mb-standard"
			     data-search-stats-query="<?= esc_attr( $search_query_var ); ?>"
			     data-search-stats-results="<?= (int) $search_stats_results; ?>">
				<div class="wrapper">
					<div class="section__header">
						<h2 class="heading heading--h3 search-results__heading"><?= dovira_translate_string( 'Search results for' ); ?>:
							<span><?= esc_html( $search_query_var ); ?></span></h2>
					</div>
					<?= \dovira\SiteSearch\EmptyResults::html( $search_stats_results, pll_current_language( 'slug' ) ); ?>
					<?php if ( null !== $quick_link ) : ?>
						<div class="search-results__holder"><?= $quick_link->html(); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $sub_services ) ) : ?>
						<div class="search-results__holder">
							<h3 class="heading heading--h5 search-results__subheading"><?= dovira_translate_string( 'Prices' ); ?>:</h3>
							<ul class="search-results__sub-services">
								<?php foreach ( $sub_services as $sub_service ) :
									$booking_button = \dovira\SiteSearch\BookingButton::html( $sub_service, 'button button--violet sub-service__booking' ); ?>
									<li class="search-results__sub-service sub-service <?php if ( '' !== $booking_button ) : ?>sub-service--bookable<?php endif; ?>"<?= \dovira\SearchStats\ResultLink::attributes( \dovira\SearchStats\ResultLink::PRICE, $sub_service['service_id'], $sub_service['index'] ); ?>>
										<div class="sub-service__description">
											<p class="sub-service__service"><?= esc_html( $sub_service['service'] ); ?></p>
											<h3 class="heading heading--h6"><?= esc_html( $sub_service['title'] ); ?></h3>
											<?php if ( '' !== $sub_service['description'] ) : ?>
												<p class="text"><?= esc_html( $sub_service['description'] ); ?></p>
											<?php endif; ?>
											<?php if ( ! empty( $sub_service['linked_page'] ) ) : ?>
												<a href="<?= esc_url( $sub_service['linked_page']['url'] ); ?>"
												   class="sub-service__linked-page"
												   target="<?= esc_attr( $sub_service['linked_page']['target'] ); ?>">
													<?= pll__( 'More' ); ?>
												</a>
											<?php endif; ?>
											<?= $sub_service['link']?->html(); ?>
										</div>
										<div class="sub-service__prices">
											<div class="sub-service__price">
												<span class="sub-service__price-city"><?= esc_html( $sub_service['city'] ); ?></span>
												<?php if ( null === $sub_service['price'] ) : ?>
													<div class="sub-service__price-empty"><?= dovira_translate_string( 'Get a price' ); ?>:<br>
														<span><?= esc_html( $sub_service['phone'] ); ?></span></div>
												<?php else : ?>
													<div class="sub-service__price-amount">
														<?= esc_html( $sub_service['price'] ); ?>
														<span><?= dovira_translate_string( 'UAH' ); ?></span>
													</div>
												<?php endif; ?>
											</div>
										</div>
										<?= $booking_button; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $search_posts['service'] ) ): ?>
						<div class="search-results__holder">
							<h3 class="heading heading--h5 search-results__subheading"><?= dovira_translate_string('Services found in'); ?>:</h3>
							<ul class="services__list services__list--3">
								<?php foreach ( $search_posts['service'] as $service ) : ?>
									<?= \dovira\SiteSearch\ServiceTile::html(
										$service,
										$row_addresses[ $service->ID ] ?? (string) get_permalink( $service->ID ),
										\dovira\SearchStats\ResultLink::attributes( \dovira\SearchStats\ResultLink::SERVICE, $service->ID )
									); ?>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $search_posts['page'] ) ): ?>
						<div class="search-results__holder">
							<h3 class="heading heading--h5 search-results__subheading"><?= dovira_translate_string( 'Pages found' ); ?>:</h3>
							<ul class="search-results__list">
								<?php foreach ( $search_posts['page'] as $page ) : ?>
									<li class="search-results__item"<?= \dovira\SearchStats\ResultLink::attributes( \dovira\SearchStats\ResultLink::PAGE, $page->ID ); ?>>
										<a href="<?= get_permalink( $page->ID ); ?>"
										   class="heading heading--h6 search-results__link"><?= $page->post_title; ?></a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $search_posts['employee'] ) ): ?>
						<div class="search-results__holder">
							<h3 class="heading heading--h5 search-results__subheading"><?= dovira_translate_string( 'Team members found' ); ?>:</h3>
							<ul class="employees__grid employees__grid--5">
								<?php foreach ( $search_posts['employee'] as $employee ) :
									$photo = dovira_get_acf_field( 'photo', $employee->ID );
									$position = dovira_get_acf_field( 'position', $employee->ID ); ?>
									<li class="employees__item"<?= \dovira\SearchStats\ResultLink::attributes( \dovira\SearchStats\ResultLink::EMPLOYEE, $employee->ID ); ?>>
										<a href="<?= get_permalink( $employee->ID ); ?>" class="employees__link">
											<div class="employees__photo-holder">
												<?= wp_get_attachment_image( $photo['id'], 'full', false, array(
													'class' => 'employees__photo',
													'alt' =>  $employee->post_title,
												) ) ?>
												<span class="employees__link-more"><?= dovira_translate_string( 'Get to know' ); ?></span>
											</div>
											<span
												class="heading heading--h6 employees__name"><?= $employee->post_title; ?></span>
											<span class="employees__position"><?= $position; ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $search_posts['post'] ) ): ?>
						<div class="search-results__holder">
							<h3 class="heading heading--h5 search-results__subheading"><?= dovira_translate_string('News found'); ?>:</h3>
							<ul class="news__list news__list--3">
								<?php foreach ( $search_posts['post'] as $article ) : ?>
									<li class="news__item"<?= \dovira\SearchStats\ResultLink::attributes( \dovira\SearchStats\ResultLink::POST, $article->ID ); ?>>
										<a href="<?= get_permalink( $article->ID ); ?>" class="news__link">
											<div class="news__thumbnail-holder">
												<?= get_the_post_thumbnail( $article->ID, 'full', array(
													'class' => 'news__thumbnail',
													'alt' => get_the_title( $article->ID ),
												) ) ?>
												<span class="news__link-more"><?= dovira_translate_string( 'Read more' ); ?></span>
											</div>
											<h3 class="heading heading--h6 news__heading"><?= get_the_title( $article->ID ); ?></h3>
											<?php if ( ! empty( get_the_excerpt( $article->ID ) ) ) : ?>
												<p class="news__excerpt"><?= get_the_excerpt( $article->ID ); ?></p>
											<?php endif; ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</main>
<?php get_footer();
