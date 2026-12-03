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
<main class="price-page">
	<!-- BREADCRUMBS start -->
	<div class="breadcrumbs">
		<div class="wrapper">
			<ul class="breadcrumbs__list">
				<li class="breadcrumbs__item">
					<a href="<?= esc_url( pll_home_url( $language ) ); ?>"
					   class="breadcrumbs__link"><?= dovira_translate_string( 'Home' ); ?></a>
				</li>
				<?php if ( $services_page_id > 0 ) : ?>
					<li class="breadcrumbs__item">
						<a href="<?= esc_url( get_permalink( $services_page_id ) ); ?>"
						   class="breadcrumbs__link"><?= dovira_translate_string( 'Services' ); ?></a>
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
		the_post();
		$price_page = \dovira\SiteSearch\PricePage::of( get_the_ID(), $language );
		$priced     = $price_page->priced();
		$booked     = $price_page->booked();
		$addresses  = $price_page->city?->addresses() ?? [];
		$phone      = $price_page->city?->phone() ?? '';
		$lead       = (string) dovira_get_acf_field( 'lead' );
		$picture    = dovira_get_acf_field( 'picture' );
		$button     = null === $booked ? '' : \dovira\SiteSearch\BookingButton::html( $booked, 'button button--violet price-page__booking' ); ?>
		<!-- PRICE PAGE start -->
		<section
			class="price-page__hero">
			<div class="wrapper price-page__wrapper">
				<div class="price-page__info">
					<h1 class="heading heading--h3"><?php the_title(); ?></h1>
					<?php if ( '' !== $lead ) : ?>
						<p class="text"><?= nl2br( esc_html( $lead ) ); ?></p>
					<?php endif; ?>
					<?php if ( null !== $priced ) : ?>
						<div class="price-page__price">
							<div class="price-page__amount">
								<?php if ( $price_page->has_several() ) : ?>
									<small><?= esc_html( dovira_translate_string( 'from' ) ); ?></small>
								<?php endif; ?>
								<span class="price-page__amount-number"><?= esc_html( $priced['price'] ); ?></span><span
									class="price-page__amount-currency"><?= esc_html( dovira_translate_string( 'UAH' ) ); ?></span>
							</div>
							<?php if ( '' !== $priced['description'] ) : ?>
								<p class="price-page__description"><?= esc_html( $priced['description'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php elseif ( null !== $booked ) : ?>
						<div class="price-page__price">
							<div>
								<p class="price-page__no-price"><?= esc_html( dovira_translate_string( 'Get a price' ) ); ?>
									:</p>
								<div
									class="price-page__amount price-page__amount--phone"><?= esc_html( $booked['phone'] ); ?></div>
							</div>
						</div>
					<?php endif; ?>
					<?php if ( count( $addresses ) > 1 ) : ?>
						<ul class="price-page__facts">
							<?php foreach ( $addresses as $address ) : ?>
								<li class="price-page__address">
									<?php if ( '' !== $address['address'] ) : ?>
										<small><?= esc_html( dovira_translate_string( 'Address' ) ); ?></small>
										<span><?= wp_kses( $address['address'], [ 'br' => [] ] ); ?></span>
									<?php endif; ?>
									<?php if ( '' !== $address['schedule'] ) : ?>
										<small><?= esc_html( dovira_translate_string( 'Schedule' ) ); ?></small>
										<span><?= esc_html( dovira_translate_string( 'Vetclinic' ) . ' ' . $address['schedule'] ); ?></span>
									<?php endif; ?>
									<?php if ( '' !== $address['phone'] ) : ?>
										<a href="tel:<?= esc_attr( preg_replace( '/[^+\d]/', '', $address['phone'] ) ); ?>"
										   class="price-page__address-phone"><?= esc_html( $address['phone'] ); ?></a>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php elseif ( '' !== ( $addresses[0]['address'] ?? '' ) || '' !== ( $addresses[0]['schedule'] ?? '' ) ) : ?>
						<ul class="price-page__facts">
							<?php if ( '' !== $addresses[0]['address'] ) : ?>
								<li>
									<small><?= esc_html( dovira_translate_string( 'Address' ) ); ?></small>
									<?= wp_kses( $addresses[0]['address'], [ 'br' => [] ] ); ?>
								</li>
							<?php endif; ?>
							<?php if ( '' !== $addresses[0]['schedule'] ) : ?>
								<li>
									<small><?= esc_html( dovira_translate_string( 'Schedule' ) ); ?></small>
									<?= esc_html( dovira_translate_string( 'Vetclinic' ) . ' ' . $addresses[0]['schedule'] ); ?>
								</li>
							<?php endif; ?>
						</ul>
					<?php endif; ?>
					<?php if ( '' !== $button || '' !== $phone ) : ?>
						<div class="price-page__actions">
							<?= $button; ?>
							<?php if ( '' !== $phone ) : ?>
								<a href="tel:<?= esc_attr( preg_replace( '/[^+\d]/', '', $phone ) ); ?>"
								   class="price-page__actions-phone"><?= esc_html( $phone ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $picture ) ) : ?>
					<?= wp_get_attachment_image( $picture['id'], 'full', false, [
						'class' => 'price-page__picture',
						'alt'   => get_the_title(),
					] ); ?>
				<?php else : ?>
					<img width="2381" height="1883" src="/wp-content/themes/dovira/source/images/price-page-cover.png"
					     class="price-page__picture" alt="<?php the_title(); ?>" decoding="async"
					     fetchpriority="high"
					     sizes="(max-width: 2381px) 100vw, 2381px">
				<?php endif; ?>
			</div>
		</section>
		<?php if ( $price_page->has_several() ) : ?>
		<section class="price-page__table">
			<div class="wrapper">
				<h2 class="heading heading--h5 price-page__subheading"><?= esc_html( dovira_translate_string( 'Prices' ) ); ?>
					:</h2>
				<ul class="price-page__rows">
					<?php foreach ( $price_page->rows as $row ) : ?>
						<li class="sub-service price-page__row">
							<h3 class="heading heading--h6"><?= esc_html( $row['title'] ); ?></h3>
							<div class="sub-service__price">
								<span class="sub-service__price-city"><?= esc_html( $row['city'] ); ?></span>
								<?php if ( null === $row['price'] ) : ?>
									<div
										class="sub-service__price-empty"><?= esc_html( dovira_translate_string( 'Get a price' ) ); ?>
										:
										<span><?= esc_html( $row['phone'] ); ?></span></div>
								<?php else : ?>
									<div class="sub-service__price-amount">
										<?= esc_html( $row['price'] ); ?>
										<span><?= esc_html( dovira_translate_string( 'UAH' ) ); ?></span>
									</div>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
		<!-- PRICE PAGE end -->
		<section class="article">
			<div class="wrapper wrapper--tight article__wrapper">
				<div class="article__content">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
