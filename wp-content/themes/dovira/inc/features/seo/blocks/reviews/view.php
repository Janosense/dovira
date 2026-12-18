<?php
/**
 * The markup of the block «Відгуки», printed by ReviewsBlock::html().
 *
 * @var string                    $heading
 * @var \dovira\Seo\ReviewsPage   $page
 * @var string                    $page_url
 * @var bool                      $several  Whether the city has several addresses, each then named.
 */

use dovira\Seo\ReviewsBlock;
use dovira\Seo\ReviewsPage;
?>
<div class="wrapper reviews">
	<?php if ( '' !== $heading ) : ?>
		<h1 class="heading heading--h2 reviews__heading"><?= esc_html( $heading ); ?></h1>
	<?php endif; ?>
	<ul class="reviews__addresses">
		<?php foreach ( $page->all->addresses as $address ) : ?>
			<li class="reviews__address">
				<?php if ( $several ) : ?>
					<p class="reviews__address-name"><?= esc_html( $address['address'] ); ?></p>
				<?php endif; ?>
				<?php if ( null !== $address['rating'] ) : ?>
					<p class="reviews__rating">
						<span class="reviews__rating-number"><?= esc_html( ReviewsBlock::number( $address['rating'] ) ); ?></span>
						<?= ReviewsBlock::stars( $address['rating'] ); ?>
						<?php if ( null !== $address['count'] ) : ?>
							<span class="reviews__count"><?= esc_html( sprintf( dovira_translate_string( 'Reviews: %s' ), $address['count'] ) ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $address['all_url'] || '' !== $address['form_url'] ) : ?>
					<div class="reviews__buttons">
						<?php if ( '' !== $address['all_url'] ) : ?>
							<a href="<?= esc_url( $address['all_url'] ); ?>" class="button button--violet" target="_blank" rel="noopener"><?= esc_html( dovira_translate_string( 'All reviews in Google' ) ); ?></a>
						<?php endif; ?>
						<?php if ( '' !== $address['form_url'] ) : ?>
							<a href="<?= esc_url( $address['form_url'] ); ?>" class="button button--violet-border" target="_blank" rel="noopener"><?= esc_html( dovira_translate_string( 'Leave a review' ) ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( [] !== $page->reviews ) : ?>
		<ol class="reviews__list">
			<?php foreach ( $page->reviews as $review ) : ?>
				<li class="reviews__item">
					<div class="reviews__item-head">
						<span class="reviews__author"><?= esc_html( $review['author'] ); ?></span>
						<?= ReviewsBlock::stars( (float) $review['rating'] ); ?>
						<time class="reviews__date" datetime="<?= esc_attr( $review['date'] ); ?>"><?= esc_html( ReviewsBlock::date( $review['date'] ) ); ?></time>
					</div>
					<?php if ( $several ) : ?>
						<p class="reviews__item-address"><?= esc_html( $review['address'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $review['text'] ) : ?>
						<p class="reviews__text"><?= nl2br( esc_html( $review['text'] ) ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $review['reply'] ) : ?>
						<div class="reviews__reply">
							<span class="reviews__reply-label"><?= esc_html( dovira_translate_string( 'Reply of the clinic' ) ); ?></span>
							<p><?= nl2br( esc_html( $review['reply'] ) ); ?></p>
						</div>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>
	<?php if ( $page->pages > 1 ) : ?>
		<nav class="reviews__pages" aria-label="<?= esc_attr( dovira_translate_string( 'Pages of reviews' ) ); ?>">
			<?php for ( $number = 1; $number <= $page->pages; $number++ ) : ?>
				<?php if ( $number === $page->number ) : ?>
					<span class="reviews__page reviews__page--current" aria-current="page"><?= (int) $number; ?></span>
				<?php else : ?>
					<a class="reviews__page" href="<?= esc_url( ReviewsPage::url( $page_url, $number ) ); ?>"><?= (int) $number; ?></a>
				<?php endif; ?>
			<?php endfor; ?>
		</nav>
	<?php endif; ?>
</div>
