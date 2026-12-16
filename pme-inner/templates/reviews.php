<?php
/**
 * Reviews page: /reviews/ (created automatically when the theme is activated).
 * Reviews come from inc/data/reviews.php; photos from inc/data/projects.php.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

pmi_shell_open();

$all      = pmi_reviews();
// Featured stories: the longest featured review leads, with two short ones beside it.
$featured = pmi_reviews( array( 'featured' => true ) );
usort(
	$featured,
	function ( $x, $y ) {
		return strlen( $y['text'] ) - strlen( $x['text'] );
	}
);
$featured = array_merge( array_slice( $featured, 0, 1 ), array_slice( $featured, -2 ) );
$labels   = pmi_category_labels();
$counts   = array();
foreach ( $all as $r ) {
	foreach ( $r['services'] as $s ) {
		$counts[ $s ] = isset( $counts[ $s ] ) ? $counts[ $s ] + 1 : 1;
	}
}
$filters = array_intersect_key( $labels, array_flip( array( 'solar', 'battery', 'inverter', 'electrical', 'repair', 'ev' ) ) );

pmi_part(
	'page-hero',
	array(
		'title'     => __( 'Real Customers. Real Installations. Real Reviews.', 'pme-inner' ),
		'lead'      => __( 'Homeowners and businesses across Perth and the Peel region share their experience of PME Solar on Google. Here’s what they said, in their own words.', 'pme-inner' ),
		'img'       => '2025/09/Solar.png',
		'alt'       => __( 'Two-storey Perth home with solar panels installed by PME Solar', 'pme-inner' ),
		'crumbs'    => array( array( 'label' => __( 'Reviews', 'pme-inner' ) ) ),
		'primary'   => array( 'label' => __( 'Get a Free Quote', 'pme-inner' ), 'url' => '#pme-quote' ),
		'secondary' => array( 'label' => __( 'Read reviews on Google', 'pme-inner' ), 'url' => pmi_biz( 'google.reviews_url' ) ),
	)
);
?>

<section class="pmi-section pmi-ratingband">
	<div class="pmi-container">
		<div class="pmi-ratingband__card pmi-reveal">
			<div class="pmi-ratingband__score">
				<div class="pmi-score__brand"><?php echo pmi_icon( 'google' ); // phpcs:ignore ?><span><?php esc_html_e( 'Google Business Profile', 'pme-inner' ); ?></span></div>
				<div class="pmi-ratingband__num"><?php pmi_e( 'google.rating' ); ?><small>/5</small></div>
				<?php echo pmi_stars(); // phpcs:ignore ?>
				<p><?php echo esc_html( sprintf( /* translators: %s count */ __( 'Based on %s Google reviews', 'pme-inner' ), pmi_biz( 'google.count' ) ) ); ?></p>
			</div>
			<?php if ( '5.0' === (string) pmi_biz( 'google.rating' ) ) : // A 5.0 average means every review is five stars. ?>
				<div class="pmi-ratingband__bars" aria-hidden="true">
					<?php foreach ( array( 5, 4, 3, 2, 1 ) as $star ) : ?>
						<div class="pmi-bar"><span><?php echo (int) $star; ?></span><span class="pmi-bar__track"><span style="width:<?php echo 5 === $star ? 100 : 0; ?>%"></span></span></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="pmi-ratingband__text">
				<h2 class="pmi-h3"><?php esc_html_e( 'A perfect 5.0 rating on Google', 'pme-inner' ); ?></h2>
				<p class="pmi-muted"><?php echo esc_html( sprintf( /* translators: %s date */ __( 'Every review on this page was left by a customer on our Google Business Profile. Rating and count checked %s.', 'pme-inner' ), pmi_biz( 'google.checked' ) ) ); ?></p>
				<div class="pmi-ratingband__actions">
					<?php echo pmi_button( __( 'Read all reviews on Google', 'pme-inner' ), pmi_biz( 'google.reviews_url' ), 'dark', 'external' ); // phpcs:ignore ?>
					<?php echo pmi_button( __( 'Leave a review', 'pme-inner' ), pmi_biz( 'google.write_url' ), 'link', 'arrow' ); // phpcs:ignore ?>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="pmi-section pmi-featured-reviews">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-reveal">
			<p class="pmi-eyebrow"><?php esc_html_e( 'Featured', 'pme-inner' ); ?></p>
			<h2 class="pmi-h2"><?php esc_html_e( 'Customer stories', 'pme-inner' ); ?></h2>
		</div>
		<div class="pmi-stories">
			<?php foreach ( $featured as $i => $r ) : ?>
				<figure class="pmi-story pmi-reveal<?php echo 0 === $i ? ' pmi-story--lead' : ''; ?>" style="--d:<?php echo (int) $i; ?>">
					<?php echo pmi_icon( 'quote' ); // phpcs:ignore ?>
					<?php echo pmi_stars(); // phpcs:ignore ?>
					<blockquote><p><?php echo esc_html( $r['text'] ); ?></p></blockquote>
					<figcaption>
						<span class="pmi-review__avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $r['name'], 0, 1 ) ); ?></span>
						<span><strong><?php echo esc_html( $r['name'] ); ?></strong><small><?php echo esc_html( pmi_review_date( $r['date'] ) ); ?> · <?php esc_html_e( 'Google review', 'pme-inner' ); ?></small></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="pmi-section pmi-section--tint">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-section-head--split pmi-reveal">
			<div>
				<p class="pmi-eyebrow"><?php esc_html_e( 'Photo gallery', 'pme-inner' ); ?></p>
				<h2 class="pmi-h2"><?php esc_html_e( 'The work behind the reviews', 'pme-inner' ); ?></h2>
			</div>
			<p class="pmi-muted"><?php esc_html_e( 'Photos shared by our customers alongside installations completed by the PME team. Tap any photo to see it larger.', 'pme-inner' ); ?></p>
		</div>
		<?php
		// Customer photos from reviews first, then PME's own job photos.
		$main_cat = array( 'ev' => 'ev', 'battery' => 'battery', 'electrical' => 'electrical', 'repair' => 'electrical', 'inverter' => 'solar', 'hotwater' => 'solar', 'solar' => 'solar' );
		$customer = array();
		foreach ( $all as $r ) {
			$cat = 'solar';
			foreach ( $main_cat as $k => $v ) {
				if ( in_array( $k, $r['services'], true ) ) {
					$cat = $v;
					break;
				}
			}
			foreach ( pmi_review_photos( $r ) as $img ) {
				$customer[] = array(
					'img'      => $img,
					'title'    => sprintf( /* translators: %s name */ __( 'Photo from %s’s review', 'pme-inner' ), $r['name'] ),
					'category' => $cat,
					'tags'     => array(),
					'location' => '',
					'text'     => '',
					'source'   => 'customer',
					'credit'   => sprintf( /* translators: %s name */ __( 'Photo: %s', 'pme-inner' ), $r['name'] ),
				);
			}
		}
		pmi_part( 'gallery', array( 'items' => array_merge( $customer, pmi_projects() ), 'filter' => true, 'layout' => 'masonry', 'id' => 'photos' ) );
		?>
	</div>
</section>

<section class="pmi-section" id="all-reviews">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-section-head--split pmi-reveal">
			<div>
				<p class="pmi-eyebrow"><?php esc_html_e( 'In their words', 'pme-inner' ); ?></p>
				<h2 class="pmi-h2"><?php esc_html_e( 'What customers say', 'pme-inner' ); ?></h2>
			</div>
			<p class="pmi-muted"><?php echo esc_html( sprintf( /* translators: 1 shown 2 total */ __( 'Showing %1$d recent reviews. Some longer reviews are shortened (…); read them in full, along with all %2$s reviews, on Google.', 'pme-inner' ), count( $all ), pmi_biz( 'google.count' ) ) ); ?></p>
		</div>

		<div class="pmi-filter" role="group" aria-label="<?php esc_attr_e( 'Filter reviews by service', 'pme-inner' ); ?>" data-review-filter>
			<button type="button" class="is-active" aria-pressed="true" data-filter="all"><?php esc_html_e( 'All', 'pme-inner' ); ?> <span><?php echo count( $all ); ?></span></button>
			<?php foreach ( $filters as $key => $label ) : ?>
				<?php if ( ! empty( $counts[ $key ] ) ) : ?>
					<button type="button" aria-pressed="false" data-filter="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?> <span><?php echo (int) $counts[ $key ]; ?></span></button>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<div class="pmi-masonry" data-review-grid>
			<?php foreach ( $all as $r ) : ?>
				<?php pmi_part( 'review-card', array( 'review' => $r ) ); ?>
			<?php endforeach; ?>
		</div>

		<div class="pmi-center pmi-reveal">
			<?php echo pmi_button( sprintf( /* translators: %s count */ __( 'Read all %s reviews on Google', 'pme-inner' ), pmi_biz( 'google.count' ) ), pmi_biz( 'google.reviews_url' ), 'dark', 'external' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<?php
pmi_part(
	'quote-section',
	array(
		'heading' => __( 'Join our happy customers', 'pme-inner' ),
		'text'    => __( 'Request a free quote and find out why so many Perth homeowners recommend PME Solar to their friends and family.', 'pme-inner' ),
	)
);

pmi_shell_close();
