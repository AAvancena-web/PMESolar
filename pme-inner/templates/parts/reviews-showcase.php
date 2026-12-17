<?php
/**
 * Google review showcase: centred rating header + auto-advancing spotlight slider of reviews
 * with the customer's own photos (one at a time, big photo beside the quote).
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

// Spotlight slider: reviews that have the customer's own photos, ones about this service first.
$with_photos = array_values( array_filter( pmi_reviews(), 'pmi_review_photos' ) );
if ( $a['tags'] ) {
	usort(
		$with_photos,
		function ( $x, $y ) use ( $a ) {
			return (int) (bool) array_intersect( $y['services'], $a['tags'] ) - (int) (bool) array_intersect( $x['services'], $a['tags'] );
		}
	);
}
$reviews = array_slice( $with_photos, 0, $a['limit'] );
$labels  = pmi_category_labels();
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
		<div class="pmi-spot pmi-reveal" data-spot aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Customer reviews with photos', 'pme-inner' ); ?>">
			<div class="pmi-spot__stage">
				<?php foreach ( $reviews as $i => $r ) : ?>
					<?php $photos = pmi_review_photos( $r ); ?>
					<article class="pmi-spot__slide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( /* translators: 1 number 2 total */ __( '%1$d of %2$d', 'pme-inner' ), $i + 1, count( $reviews ) ) ); ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true"'; ?>>
						<div class="pmi-spot__media">
							<button type="button" class="pmi-spot__main" data-spot-main data-lb-src="<?php echo esc_url( pmi_upload_url( $photos[0] ) ); ?>" data-lb-caption="<?php echo esc_attr( __( 'Customer photo', 'pme-inner' ) . ' · ' . $r['name'] ); ?>">
								<?php echo pmi_img( $photos[0], sprintf( /* translators: %s name */ __( 'Installation photo shared by %s', 'pme-inner' ), $r['name'] ), array( 'size' => 'large', 'sizes' => '(max-width: 900px) 100vw, 55vw', 'eager' => 0 === $i ) ); // phpcs:ignore ?>
							</button>
							<span class="pmi-review__media-label is-customer"><?php echo pmi_icon( 'camera' ); // phpcs:ignore ?><?php esc_html_e( 'Customer photo', 'pme-inner' ); ?></span>
							<?php if ( count( $photos ) > 1 ) : ?>
								<div class="pmi-spot__thumbs">
									<?php foreach ( $photos as $k => $ph ) : ?>
										<button type="button" class="<?php echo 0 === $k ? 'is-on' : ''; ?>" data-spot-thumb="<?php echo esc_url( pmi_upload_url( $ph ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d number */ __( 'Show photo %d', 'pme-inner' ), $k + 1 ) ); ?>"><?php echo pmi_img( $ph, '', array( 'size' => 'thumbnail' ) ); // phpcs:ignore ?></button>
									<?php endforeach; ?>
								</div>
								<?php foreach ( array_slice( $photos, 1 ) as $ph ) : ?>
									<button type="button" hidden data-lb-src="<?php echo esc_url( pmi_upload_url( $ph ) ); ?>" data-lb-caption="<?php echo esc_attr( __( 'Customer photo', 'pme-inner' ) . ' · ' . $r['name'] ); ?>"></button>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
						<div class="pmi-spot__text">
							<span class="pmi-spot__quote" aria-hidden="true"><?php echo pmi_icon( 'quote' ); // phpcs:ignore ?></span>
							<?php echo pmi_stars(); // phpcs:ignore ?>
							<blockquote class="pmi-review__text pmi-spot__q is-clamped"><p><?php echo esc_html( $r['text'] ); ?></p></blockquote>
							<?php if ( $r['services'] ) : ?>
								<div class="pmi-review__tags">
									<?php foreach ( array_slice( $r['services'], 0, 2 ) as $tag ) : ?>
										<span><?php echo esc_html( isset( $labels[ $tag ] ) ? $labels[ $tag ] : $tag ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<footer class="pmi-spot__who">
								<span class="pmi-review__avatar" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $r['name'], 0, 1 ) ) ); ?></span>
								<span><strong><?php echo esc_html( $r['name'] ); ?></strong><small><?php echo esc_html( pmi_review_date( $r['date'] ) ); ?> · <?php esc_html_e( 'Google review', 'pme-inner' ); ?></small></span>
							</footer>
						</div>
					</article>
				<?php endforeach; ?>
				<div class="pmi-spot__controls">
				<button type="button" class="pmi-round-btn" data-spot-prev><?php echo pmi_icon( 'arrow-left' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Previous review', 'pme-inner' ); ?></span></button>
				<button type="button" class="pmi-round-btn pmi-round-btn--solid" data-spot-next><?php echo pmi_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Next review', 'pme-inner' ); ?></span></button>
			</div>
			</div>
			<div class="pmi-spot__dots" role="group" aria-label="<?php esc_attr_e( 'Choose a review', 'pme-inner' ); ?>">
				<?php foreach ( $reviews as $i => $r ) : ?>
					<button type="button" class="<?php echo 0 === $i ? 'is-on' : ''; ?>" data-spot-dot="<?php echo (int) $i; ?>"><span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %d number */ __( 'Review %d', 'pme-inner' ), $i + 1 ) ); ?></span></button>
				<?php endforeach; ?>
			</div>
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
<?php if ( ! $a['bare'] ) : ?>
	</div>
</section>
<?php endif; ?>
