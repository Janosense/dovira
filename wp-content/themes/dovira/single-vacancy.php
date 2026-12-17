<?php get_header(); ?>
<main>
	<?php while ( have_posts() ) : the_post();
		$cities      = wp_get_object_terms( $post->ID, 'service-city' );
		$is_open     = dovira_get_acf_field( 'is_open' );
		$description = dovira_get_acf_field( 'description' );
		$salary_type = dovira_get_acf_field( 'salary_type' );
		$contacts    = dovira_get_acf_field( 'contacts' );

		?>
		<!-- BREADCRUMBS start -->
		<div class="breadcrumbs">
			<div class="wrapper">
				<ul class="breadcrumbs__list">
					<li class="breadcrumbs__item">
						<a href="<?= esc_url( \dovira\Seo\HomeLink::url() ); ?>" class="breadcrumbs__link"><?= dovira_translate_string('Home'); ?></a>
					</li>
					<?php $section_url = dovira_page_url( 'vacancies' ); ?>
					<?php if ( '' !== $section_url ) : ?>
						<li class="breadcrumbs__item">
							<a href="<?= esc_url( $section_url ); ?>" class="breadcrumbs__link"><?= dovira_translate_string( 'Vacancies' ); ?></a>
						</li>
					<?php endif; ?>
					<li class="breadcrumbs__item">
						<span class="breadcrumbs__current"><?php the_title(); ?></span>
					</li>
				</ul>
			</div>
		</div>
		<!-- BREADCRUMBS end -->
		<!-- VACANCY start -->
		<?php if ( $is_open ) : ?>
			<div class="vacancy">
				<div class="wrapper vacancy__wrapper">
					<div class="vacancy__layer vacancy__info">
						<h1 class="heading heading--h1"><?php the_title(); ?></h1>
						<div class="vacancy__locations">
							<?php foreach ( $cities as $city ): ?>
								<div class="vacancy__location">
									<svg width="20" height="20" viewBox="0 0 20 20" fill="none"
									     xmlns="http://www.w3.org/2000/svg">
										<path opacity="0.4"
										      d="M17.1829 7.04183C16.3079 3.19183 12.9496 1.4585 9.99959 1.4585C9.99959 1.4585 9.99959 1.4585 9.99126 1.4585C7.04959 1.4585 3.68292 3.1835 2.80792 7.0335C1.83292 11.3335 4.46626 14.9752 6.84959 17.2668C7.73292 18.1168 8.86626 18.5418 9.99959 18.5418C11.1329 18.5418 12.2663 18.1168 13.1413 17.2668C15.5246 14.9752 18.1579 11.3418 17.1829 7.04183Z"
										      fill="#C06F94"/>
										<path
											d="M10 11.2168C11.4497 11.2168 12.625 10.0415 12.625 8.5918C12.625 7.14205 11.4497 5.9668 10 5.9668C8.55025 5.9668 7.375 7.14205 7.375 8.5918C7.375 10.0415 8.55025 11.2168 10 11.2168Z"
											fill="#C06F94"/>
									</svg>
									<?= dovira_translate_string( $city->name ); ?>
								</div>
							<?php endforeach; ?>
						</div>
						<?php if ( $salary_type === 'static' ) :
							$salary = dovira_get_acf_field( 'static_salary' );
							if ( ! empty( $salary ) ) :?>
								<div class="vacancy__salary vacancy__salary--desktop">
									<span
										class="vacancy__salary-value"><?= number_format( (int) $salary, 0, '.', ' ' ); ?></span><?= dovira_translate_string( 'UAH' ); ?>
								</div>
							<?php endif; ?>
						<?php elseif ( $salary_type === 'from' ):
							$salary_from = dovira_get_acf_field( 'salary_from' );
							if ( ! empty( $salary_from ) ) :?>
								<div class="vacancy__salary vacancy__salary--desktop">
									<?= dovira_translate_string( 'from' ); ?> <span
										class="vacancy__salary-value"><?= number_format( (int) $salary_from, 0, '.', ' ' ); ?></span><?= dovira_translate_string( 'UAH' ); ?>
								</div>
							<?php endif; ?>
						<?php elseif ( $salary_type === 'range' ):
							$salary_from = dovira_get_acf_field( 'salary_from' );
							$salary_to = dovira_get_acf_field( 'salary_to' );
							if ( ! empty( $salary_from ) && ! empty( $salary_to ) ) :?>
								<div class="vacancy__salary vacancy__salary--desktop">
									<span
										class="vacancy__salary-value"><?= number_format( (int) $salary_from, 0, '.', ' ' ); ?></span>
									- <span
										class="vacancy__salary-value"><?= number_format( (int) $salary_to, 0, '.', ' ' ); ?></span><?= dovira_translate_string( 'UAH' ); ?>
								</div>
							<?php endif; ?>
						<?php endif; ?>
						<?php if ( ! empty( $contacts ) ) : ?>
							<div class="vacancy__contacts vacancy__contacts--desktop">
								<h3 class="heading heading--h5"><?= dovira_translate_string( 'Contacts' ); ?>:</h3>
								<ul class="vacancy__contacts-list">
									<?php foreach ( $contacts as $contact ) : ?>
										<li class="vacancy__contacts-item"><?= $contact['phone']; ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>
					</div>
					<div class="vacancy__layer vacancy__description">
						<div class="vacancy__text">
							<?= $description; ?>
						</div>
						<?php if ( $salary_type === 'static' ) :
							$salary = dovira_get_acf_field( 'static_salary' );
							if ( ! empty( $salary ) ) :?>
								<div class="vacancy__salary vacancy__salary--mobile">
									<span
										class="vacancy__salary-value"><?= number_format( (int) $salary, 0, '.', ' ' ); ?></span><?= dovira_translate_string( 'UAH' ); ?>
								</div>
							<?php endif; ?>
						<?php elseif ( $salary_type === 'from' ):
							$salary_from = dovira_get_acf_field( 'salary_from' );
							if ( ! empty( $salary_from ) ) :?>
								<div class="vacancy__salary vacancy__salary--mobile">
									<?= dovira_translate_string( 'from' ); ?> <span
										class="vacancy__salary-value"><?= number_format( (int) $salary_from, 0, '.', ' ' ); ?></span><?= dovira_translate_string( 'UAH' ); ?>
								</div>
							<?php endif; ?>
						<?php elseif ( $salary_type === 'range' ):
							$salary_from = dovira_get_acf_field( 'salary_from' );
							$salary_to = dovira_get_acf_field( 'salary_to' );
							if ( ! empty( $salary_from ) && ! empty( $salary_to ) ) :?>
								<div class="vacancy__salary vacancy__salary--mobile">
									<span
										class="vacancy__salary-value"><?= number_format( (int) $salary_from, 0, '.', ' ' ); ?></span>
									- <span
										class="vacancy__salary-value"><?= number_format( (int) $salary_to, 0, '.', ' ' ); ?></span><?= dovira_translate_string( 'UAH' ); ?>
								</div>
							<?php endif; ?>
						<?php endif; ?>
						<?php if ( ! empty( $contacts ) ) : ?>
							<div class="vacancy__contacts vacancy__contacts--mobile">
								<h3 class="heading heading--h5"><?= dovira_translate_string( 'Contacts' ); ?>:</h3>
								<ul class="vacancy__contacts-list">
									<?php foreach ( $contacts as $contact ) : ?>
										<li class="vacancy__contacts-item"><?= $contact['phone']; ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>
						<div class="vacancy__form-holder contacts-form7">
							<h3 class="heading heading--h5 contacts-form7__heading"><?= dovira_translate_string( 'Send your CV' ); ?>:</h3>
							<?php if ( getenv( 'IS_DDEV_PROJECT' ) == 'true' ) : ?>
								<?= do_shortcode( '[contact-form-7 id="1321657" title="Форма заявки на вакансію" vacancy="' . $post->ID . '"]' ); ?>
							<?php else :
								$current_language_slug = pll_current_language( 'slug' );
								if ( $current_language_slug === 'uk' ) :?>
									<?= do_shortcode( '[contact-form-7 id="f8f78c9" title="Форма заявки на вакансію" vacancy="' . $post->ID . '"]' ); ?>
								<?php elseif ( $current_language_slug === 'ru' ) : ?>
									<?= do_shortcode( '[contact-form-7 id="48d74aa" title="Форма заявки на вакансію RU" vacancy="' . $post->ID . '"]' ); ?>
								<?php endif; ?>
							<?php endif; ?>
							<div class="contacts-form7__google-disclaimer">
								<?= dovira_recaptcha_disclaimer(); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php else: ?>
			<div class="wrapper">
				<p><?= sprintf( dovira_translate_string( 'This vacancy is no longer active. Back to %s' ), '<a href="/vacancies/">' . dovira_translate_string( 'the list of all open vacancies' ) . '</a>' ); ?></p>
			</div>
		<?php endif; ?>
		<!-- VACANCY end -->
		<?php get_template_part( 'template-parts/seo-description' ); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
