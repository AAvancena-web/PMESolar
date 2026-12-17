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
		'eyebrow' => __( 'Google reviews', 'pme-inner' ),
		'title'   => __( 'Trusted by Perth Homeowners and Businesses', 'pme-inner' ),
		'text'    => __( 'Every review below was left by a real customer on our Google Business Profile.', 'pme-inner' ),
		'tags'    => array(),
		'limit'   => 10,
		'tone'    => 'light',
		'id'      => 'reviews',
		'bare'    => false, // true: only the carousel and buttons (used inside the homepage's own reviews section).
	)
);

// Reviews for this context, topped up with featured ones so the carousel is never thin.
$reviews = $a['tags'] ? pmi_reviews( array( 'tags' => $a['tags'] ) ) : pmi_reviews( array( 'featured' => true ) );
$reviews = array_merge( $reviews, pmi_reviews( array( 'featured' => true ) ), pmi_reviews() );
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
		return (int) (bool) pmi_review_photos( $y ) - (int) (bool) pmi_review_photos( $x );
	}
);
$reviews = pmi_reviews_with_photos( array_slice( $reviews, 0, $a['limit'] ) );
?>
<?php if ( ! $a['bare'] ) : ?>
<section class="pmi-section pmi-showcase pmi-showcase--<?php echo esc_attr( $a['tone'] ); ?>" id="<?php echo esc_attr( $a['id'] ); ?>">
	<div class="pmi-container">
		<header class="pme-head pme-head--center pmi-head pmi-showcase__head pmi-reveal">
			<?php if ( $a['eyebrow'] ) : ?><span class="pme-eyebrow"><span class="pme-eyebrow__icon"><?php echo pmi_icon( 'bolt' ); // phpcs:ignore ?></span><?php echo esc_html( $a['eyebrow'] ); ?></span><?php endif; ?>
			<h2 class="pme-title"><?php echo wp_kses( pmi_highlight( $a['title'] ), array( 'em' => array() ) ); ?></h2>
			<a class="pmi-showcase__rating" href="<?php echo esc_url( pmi_biz( 'google.reviews_url' ) ); ?>" target="_blank" rel="noopener">
				<span class="pmi-showcase__google"><?php echo pmi_icon( 'google' ); // phpcs:ignore ?>Google</span>
				<?php echo pmi_stars(); // phpcs:ignore ?>
				<strong><?php pmi_e( 'google.rating' ); ?></strong>
				<span><?php echo esc_html( sprintf( /* translators: %s count */ __( '(%s reviews)', 'pme-inner' ), pmi_biz( 'google.count' ) ) ); ?></span>
			</a>
			<p class="pme-lead"><?php echo esc_html( $a['text'] ); ?></p>
		</header>
<?php endif; ?>

		<?php
		$pmi_widget = trim( (string) pmi_biz( 'google.widget_shortcode' ) );
		if ( $pmi_widget && preg_match( '/^\[(\w[\w-]*)/', $pmi_widget, $pmi_tag ) && shortcode_exists( $pmi_tag[1] ) ) :
			?>
			<div class="pmi-showcase__widget"><?php echo do_shortcode( $pmi_widget ); // phpcs:ignore ?></div>
		<?php else : ?>
		<div class="pmi-carousel" data-carousel>
			<button type="button" class="pmi-round-btn pmi-carousel__arrow pmi-carousel__arrow--prev" data-prev><?php echo pmi_icon( 'arrow-left' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Previous reviews', 'pme-inner' ); ?></span></button>
			<div class="pmi-carousel__track" data-track tabindex="0" aria-label="<?php esc_attr_e( 'Customer reviews', 'pme-inner' ); ?>">
				<?php foreach ( $reviews as $review ) : ?>
					<?php pmi_part( 'review-card', array( 'review' => $review, 'clamp' => true, 'with_photo' => true, 'class' => 'pmi-carousel__slide' ) ); ?>
				<?php endforeach; ?>
			</div>
			<button type="button" class="pmi-round-btn pmi-round-btn--solid pmi-carousel__arrow pmi-carousel__arrow--next" data-next><?php echo pmi_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Next reviews', 'pme-inner' ); ?></span></button>
			<div class="pmi-carousel__progress" aria-hidden="true"><span data-progress></span></div>
		</div>

		<?php endif; ?>

		<?php
		$pmi_cta = array();
		if ( ! is_page( 'reviews' ) ) {
			$pmi_cta[] = array( __( 'Read All Reviews', 'pme-inner' ), '/reviews/', 'primary' );
		}
		$pmi_cta[] = array( __( 'View Reviews on Google', 'pme-inner' ), pmi_biz( 'google.reviews_url' ), 'dark' );
		echo pmi_section_cta( $pmi_cta ); // phpcs:ignore
		?>
		<p class="pmi-showcase__note"><?php echo esc_html( sprintf( /* translators: %s date */ __( 'Rating and review count from Google, checked %s. Photos marked “PME installation” are our own job photos of the same type of work.', 'pme-inner' ), pmi_biz( 'google.checked' ) ) ); ?></p>
<?php if ( ! $a['bare'] ) : ?>
	</div>
</section>
<?php endif; ?>
