<?php
/**
 * Google rating summary + review carousel.
 *
 * Args: eyebrow, title, text, tags[], limit, tone (light|dark), id.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args(
	$args,
	array(
		'eyebrow' => __( 'Google reviews', 'pme-solar' ),
		'title'   => __( 'Trusted by Perth Homeowners and Businesses', 'pme-solar' ),
		'text'    => __( 'Every review below was left by a real customer on our Google Business Profile.', 'pme-solar' ),
		'tags'    => array(),
		'limit'   => 8,
		'tone'    => 'light',
		'id'      => 'reviews',
	)
);

$reviews = $a['tags'] ? pme_reviews( array( 'tags' => $a['tags'], 'limit' => $a['limit'] ) ) : pme_reviews( array( 'featured' => true, 'limit' => $a['limit'] ) );
if ( count( $reviews ) < 3 ) {
	$reviews = array_merge( $reviews, pme_reviews( array( 'featured' => true ) ) );
	$reviews = array_slice( array_values( array_unique( $reviews, SORT_REGULAR ) ), 0, max( 3, $a['limit'] ) );
}
?>
<section class="pme-section pme-showcase pme-showcase--<?php echo esc_attr( $a['tone'] ); ?>" id="<?php echo esc_attr( $a['id'] ); ?>">
	<div class="pme-container">
		<div class="pme-showcase__layout">
			<aside class="pme-showcase__summary pme-reveal">
				<p class="pme-eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p>
				<h2 class="pme-h2"><?php echo esc_html( $a['title'] ); ?></h2>
				<p class="pme-muted"><?php echo esc_html( $a['text'] ); ?></p>

				<div class="pme-score">
					<div class="pme-score__brand"><?php echo pme_icon( 'google' ); // phpcs:ignore ?><span>Google</span></div>
					<div class="pme-score__num"><?php pme_e( 'google.rating' ); ?></div>
					<?php echo pme_stars(); // phpcs:ignore ?>
					<p class="pme-score__count">
						<?php echo esc_html( sprintf( /* translators: %s count */ __( 'Based on %s reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?>
					</p>
					<p class="pme-score__checked"><?php echo esc_html( sprintf( /* translators: %s date */ __( 'Checked %s', 'pme-solar' ), pme_biz( 'google.checked' ) ) ); ?></p>
				</div>

				<div class="pme-showcase__links">
					<a class="pme-link" href="<?php echo esc_url( pme_biz( 'google.reviews_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read all reviews on Google', 'pme-solar' ); ?><?php echo pme_icon( 'external' ); // phpcs:ignore ?></a>
					<?php if ( ! is_page( 'reviews' ) ) : ?>
						<a class="pme-link" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>"><?php esc_html_e( 'Read customer reviews', 'pme-solar' ); ?><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?></a>
					<?php endif; ?>
				</div>
			</aside>

			<div class="pme-carousel" data-carousel>
				<div class="pme-carousel__track" data-track tabindex="0" aria-label="<?php esc_attr_e( 'Customer reviews', 'pme-solar' ); ?>">
					<?php foreach ( $reviews as $review ) : ?>
						<?php pme_part( 'review-card', array( 'review' => $review, 'clamp' => true, 'class' => 'pme-carousel__slide' ) ); ?>
					<?php endforeach; ?>
				</div>
				<div class="pme-carousel__controls">
					<button type="button" class="pme-round-btn" data-prev><?php echo pme_icon( 'arrow-left' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Previous reviews', 'pme-solar' ); ?></span></button>
					<div class="pme-carousel__progress" aria-hidden="true"><span data-progress></span></div>
					<button type="button" class="pme-round-btn pme-round-btn--solid" data-next><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Next reviews', 'pme-solar' ); ?></span></button>
				</div>
			</div>
		</div>
	</div>
</section>
