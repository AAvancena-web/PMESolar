<?php
/**
 * Default page. Used by the individual service pages (e.g. /rcd-installation-perth/),
 * the privacy policy and any other page without its own template.
 * The page's existing content (including WPBakery layouts) is shown unchanged
 * inside the new design.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Work out which service group this page belongs to.
$path   = '/' . trim( (string) wp_parse_url( get_permalink(), PHP_URL_PATH ), '/' ) . '/';
$group  = null;
foreach ( pme_data( 'nav' )['services'] as $g ) {
	foreach ( $g['children'] as $child ) {
		if ( $child['url'] === $path ) {
			$group = $g;
		}
	}
}
$services   = pme_data( 'services' );
$group_slug = $group ? trim( $group['url'], '/' ) : '';
$group_data = isset( $services[ $group_slug ] ) ? $services[ $group_slug ] : null;

$img = $group_data ? $group_data['hero_img'] : '2024/07/1-10.jpg';
$crumbs = array();
if ( $group ) {
	$crumbs[] = array( 'label' => $group['label'], 'url' => $group['url'] );
}
$crumbs[] = array( 'label' => get_the_title() );

while ( have_posts() ) :
	the_post();

	if ( has_post_thumbnail() ) {
		$thumb = wp_get_attachment_url( get_post_thumbnail_id() );
		$up    = wp_get_upload_dir();
		if ( $thumb && 0 === strpos( $thumb, $up['baseurl'] ) ) {
			$img = ltrim( substr( $thumb, strlen( $up['baseurl'] ) ), '/' );
		}
	}

	$is_service = (bool) $group;

	pme_part(
		'page-hero',
		array(
			'title'   => get_the_title(),
			'lead'    => has_excerpt() ? get_the_excerpt() : ( $is_service ? $group['desc'] . '. ' . __( 'Licensed, insured and accredited, with more than 15 years of experience.', 'pme-solar' ) : '' ),
			'img'     => $img,
			'alt'     => '',
			'crumbs'  => $crumbs,
			'size'    => 'md',
			'rating'  => $is_service,
			'primary' => $is_service ? array( 'label' => __( 'Get a Free Quote', 'pme-solar' ), 'url' => '#quote' ) : null,
			'secondary' => $is_service ? array( 'label' => sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-solar' ), pme_biz( 'phone' ) ), 'url' => pme_biz( 'phone_href' ) ) : null,
		)
	);

	if ( $is_service ) {
		pme_part( 'trust-strip' );
	}
	?>

	<section class="pme-section pme-page">
		<div class="pme-container<?php echo $is_service ? ' pme-page__layout' : ''; ?>">
			<article <?php post_class( 'pme-prose' ); ?>>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</article>

			<?php if ( $is_service ) : ?>
				<aside class="pme-page__aside">
					<div class="pme-aside-card">
						<h2 class="pme-h4"><?php esc_html_e( 'Get a free quote', 'pme-solar' ); ?></h2>
						<p><?php esc_html_e( 'Talk to a licensed electrician about your job today.', 'pme-solar' ); ?></p>
						<?php echo pme_button( pme_biz( 'phone' ), pme_biz( 'phone_href' ), 'primary', 'phone' ); // phpcs:ignore ?>
						<?php echo pme_button( __( 'Send an enquiry', 'pme-solar' ), '#quote', 'ghost' ); // phpcs:ignore ?>
						<a class="pme-aside-card__rating" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>"><?php echo pme_icon( 'google' ); // phpcs:ignore ?><strong><?php pme_e( 'google.rating' ); ?></strong><?php echo pme_stars( false ); // phpcs:ignore ?><small><?php echo esc_html( pme_biz( 'google.count' ) ); ?> <?php esc_html_e( 'reviews', 'pme-solar' ); ?></small></a>
					</div>
					<nav class="pme-aside-nav" aria-label="<?php echo esc_attr( $group['label'] ); ?>">
						<h2 class="pme-h4"><?php echo esc_html( $group['label'] ); ?></h2>
						<ul>
							<li><a href="<?php echo esc_url( pme_url( $group['url'] ) ); ?>"><?php esc_html_e( 'Overview', 'pme-solar' ); ?></a></li>
							<?php foreach ( $group['children'] as $child ) : ?>
								<li><a href="<?php echo esc_url( pme_url( $child['url'] ) ); ?>"<?php echo $child['url'] === $path ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $child['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</nav>
				</aside>
			<?php endif; ?>
		</div>
	</section>

	<?php
	if ( $is_service ) {
		$gallery = pme_projects( $group_data ? $group_data['gallery'] : 'solar', 3 );
		if ( $gallery ) {
			echo '<section class="pme-section pme-section--tint"><div class="pme-container"><div class="pme-section-head pme-section-head--split pme-reveal"><div><p class="pme-eyebrow">' . esc_html__( 'Our work', 'pme-solar' ) . '</p><h2 class="pme-h2">' . esc_html__( 'Real jobs by the PME team', 'pme-solar' ) . '</h2></div>' . pme_button( __( 'View Our Projects', 'pme-solar' ), '/our-work/', 'ghost' ) . '</div>'; // phpcs:ignore
			pme_part( 'gallery', array( 'items' => $gallery, 'layout' => 'grid', 'id' => 'work' ) );
			echo '</div></section>';
		}
		pme_part(
			'reviews-showcase',
			array(
				'eyebrow' => __( 'Customer reviews', 'pme-solar' ),
				'title'   => __( 'What our customers say', 'pme-solar' ),
				'tags'    => $group_data ? $group_data['review_tags'] : array(),
			)
		);
		pme_part( 'quote-section' );
	}
endwhile;

get_footer();
