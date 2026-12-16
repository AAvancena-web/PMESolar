<?php
/**
 * Google review showcase: centred rating header + full-width carousel of photo review cards.
 *
 * Args: eyebrow, title, text, tags[], limit, tone (light|tint), id.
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
		'limit'   => 10,
		'tone'    => 'light',
		'id'      => 'reviews',
	)
);

// Reviews for this context, topped up with featured ones so the carousel is never thin.
$reviews = $a['tags'] ? pme_reviews( array( 'tags' => $a['tags'] ) ) : pme_reviews( array( 'featured' => true ) );
$reviews = array_merge( $reviews, pme_reviews( array( 'featured' => true ) ), pme_reviews() );
$seen    = array();
$reviews = array_values(
	array_filter(
		$reviews,
		function ( $r ) use ( &$seen ) {
			if ( isset( $seen[ $r['name'] ] ) ) {
				return false;
			}
			$seen[ $r['name'] ] = true;
			return true;
		}
	)
);
// Reviews with a customer photo go first.
usort(
	$reviews,
	function ( $x, $y ) {
		return (int) (bool) pme_review_photos( $y ) - (int) (bool) pme_review_photos( $x );
	}
);
$reviews = pme_reviews_with_photos( array_slice( $reviews, 0, $a['limit'] ) );
?>
<section class="pme-section pme-showcase pme-showcase--<?php echo esc_attr( $a['tone'] ); ?>" id="<?php echo esc_attr( $a['id'] ); ?>">
	<div class="pme-container">
		<header class="pme-showcase__head pme-reveal">
			<p class="pme-eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p>
			<h2 class="pme-h2"><?php echo esc_html( $a['title'] ); ?></h2>
			<a class="pme-showcase__rating" href="<?php echo esc_url( pme_biz( 'google.reviews_url' ) ); ?>" target="_blank" rel="noopener">
				<span class="pme-showcase__google"><?php echo pme_icon( 'google' ); // phpcs:ignore ?>Google</span>
				<?php echo pme_stars(); // phpcs:ignore ?>
				<strong><?php pme_e( 'google.rating' ); ?></strong>
				<span><?php echo esc_html( sprintf( /* translators: %s count */ __( '(%s reviews)', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></span>
			</a>
			<p class="pme-muted"><?php echo esc_html( $a['text'] ); ?></p>
		</header>

		<div class="pme-carousel" data-carousel>
			<button type="button" class="pme-round-btn pme-carousel__arrow pme-carousel__arrow--prev" data-prev><?php echo pme_icon( 'arrow-left' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Previous reviews', 'pme-solar' ); ?></span></button>
			<div class="pme-carousel__track" data-track tabindex="0" aria-label="<?php esc_attr_e( 'Customer reviews', 'pme-solar' ); ?>">
				<?php foreach ( $reviews as $review ) : ?>
					<?php pme_part( 'review-card', array( 'review' => $review, 'clamp' => true, 'with_photo' => true, 'class' => 'pme-carousel__slide' ) ); ?>
				<?php endforeach; ?>
			</div>
			<button type="button" class="pme-round-btn pme-round-btn--solid pme-carousel__arrow pme-carousel__arrow--next" data-next><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Next reviews', 'pme-solar' ); ?></span></button>
			<div class="pme-carousel__progress" aria-hidden="true"><span data-progress></span></div>
		</div>

		<div class="pme-showcase__foot pme-reveal">
			<?php echo pme_button( __( 'View all Google reviews', 'pme-solar' ), pme_biz( 'google.reviews_url' ), 'ghost', 'external', 'pme-btn--google' ); // phpcs:ignore ?>
			<?php if ( ! is_page( 'reviews' ) ) : ?>
				<?php echo pme_button( __( 'Read Customer Reviews', 'pme-solar' ), '/reviews/', 'link' ); // phpcs:ignore ?>
			<?php endif; ?>
		</div>
		<p class="pme-showcase__note"><?php echo esc_html( sprintf( /* translators: %s date */ __( 'Rating and review count from Google, checked %s. Photos marked “PME installation” are our own job photos of the same type of work.', 'pme-solar' ), pme_biz( 'google.checked' ) ) ); ?></p>
	</div>
</section>
