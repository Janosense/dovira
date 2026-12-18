<?php
/**
 * Reviews Block Template (feature seo, docs/features/seo/FEATURE.md).
 *
 * @var array  $block      The block settings and attributes.
 * @var bool   $is_preview True during backend preview render.
 * @var int    $post_id    The post the block is rendered on.
 */

use dovira\Seo\Reviews;
use dovira\Seo\ReviewsBlock;
use dovira\Seo\ReviewsPage;

$block_id      = ! empty( $block['anchor'] ) ? $block['anchor'] : $block['id'];
$is_visible    = dovira_get_acf_field( 'is_visible' );
$heading       = (string) dovira_get_acf_field( 'heading' );
$per_page      = (int) dovira_get_acf_field( 'per_page' );
$margin_bottom = (string) dovira_get_acf_field( 'margin_bottom' );
$language      = (string) ( $is_preview ? pll_get_post_language( (int) $post_id ) : pll_current_language( 'slug' ) );

// A page past the last answers 404 before the block is printed; the editor shows the first.
$reviews_page = ReviewsPage::of( Reviews::of( $language ), $per_page, $is_preview ? 1 : (int) get_query_var( 'paged' ) )
	?? ReviewsPage::of( Reviews::of( $language ), $per_page, 1 );
?>
<?php if ( $is_visible || $is_preview ) : ?>
	<!-- REVIEWS start -->
	<section id="<?= esc_attr( $block_id ); ?>"
			 class="section section--mb-<?= esc_attr( $margin_bottom ); ?> <?php if ( ! $is_visible ) : ?>is-not-visible<?php endif; ?> <?= esc_attr( $block['className'] ?? '' ); ?>">
		<?= ReviewsBlock::html( $heading, $reviews_page, (string) get_permalink( (int) $post_id ) ); ?>
	</section>
	<!-- REVIEWS end -->
<?php endif; ?>
