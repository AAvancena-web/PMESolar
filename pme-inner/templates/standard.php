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

pmi_shell_open();

// Work out which service group this page belongs to.
$path   = '/' . trim( (string) wp_parse_url( get_permalink(), PHP_URL_PATH ), '/' ) . '/';
$group  = null;
foreach ( pmi_data( 'nav' )['services'] as $g ) {
	foreach ( $g['children'] as $child ) {
		if ( $child['url'] === $path ) {
			$group = $g;
		}
	}
}
$services   = pmi_data( 'services' );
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

	pmi_part(
		'page-hero',
		array(
			'title'   => get_the_title(),
			'lead'    => has_excerpt() ? get_the_excerpt() : ( $is_service ? $group['desc'] . '. ' . __( 'Licensed, insured and accredited, with more than 15 years of experience.', 'pme-inner' ) : '' ),
			'img'     => $img,
			'alt'     => '',
			'crumbs'  => $crumbs,
			'size'    => 'md',
			'rating'  => $is_service,
			'primary' => $is_service ? array( 'label' => __( 'Get a Free Quote', 'pme-inner' ), 'url' => '#pme-quote' ) : null,
			'secondary' => $is_service ? array( 'label' => sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-inner' ), pmi_biz( 'phone' ) ), 'url' => pmi_biz( 'phone_href' ) ) : null,
		)
	);

	if ( $is_service ) {
		pmi_part( 'trust-strip' );
	}
	?>

	<section class="pmi-section pmi-page">
		<div class="pmi-container<?php echo $is_service ? ' pmi-page__layout' : ''; ?>">
			<article <?php post_class( 'pmi-prose' ); ?>>
				<?php // Existing page content keeps the #content wrapper the site's styles expect. ?>
				<div id="content" class="pmi-legacy" tabindex="-1">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>
			</article>

			<?php if ( $is_service ) : ?>
				<aside class="pmi-page__aside">
					<div class="pmi-aside-card">
						<h2 class="pmi-h4"><?php esc_html_e( 'Get a free quote', 'pme-inner' ); ?></h2>
						<p><?php esc_html_e( 'Talk to a licensed electrician about your job today.', 'pme-inner' ); ?></p>
						<?php echo pmi_button( pmi_biz( 'phone' ), pmi_biz( 'phone_href' ), 'primary', 'phone' ); // phpcs:ignore ?>
						<?php echo pmi_button( __( 'Send an enquiry', 'pme-inner' ), '#pme-quote', 'ghost' ); // phpcs:ignore ?>
						<a class="pmi-aside-card__rating" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>"><?php echo pmi_icon( 'google' ); // phpcs:ignore ?><strong><?php pmi_e( 'google.rating' ); ?></strong><?php echo pmi_stars( false ); // phpcs:ignore ?><small><?php echo esc_html( pmi_biz( 'google.count' ) ); ?> <?php esc_html_e( 'reviews', 'pme-inner' ); ?></small></a>
					</div>
					<nav class="pmi-aside-nav" aria-label="<?php echo esc_attr( $group['label'] ); ?>">
						<h2 class="pmi-h4"><?php echo esc_html( $group['label'] ); ?></h2>
						<ul>
							<li><a href="<?php echo esc_url( pmi_url( $group['url'] ) ); ?>"><?php esc_html_e( 'Overview', 'pme-inner' ); ?></a></li>
							<?php foreach ( $group['children'] as $child ) : ?>
								<li><a href="<?php echo esc_url( pmi_url( $child['url'] ) ); ?>"<?php echo $child['url'] === $path ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $child['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</nav>
				</aside>
			<?php endif; ?>
		</div>
	</section>

	<?php
	if ( $is_service ) {
		$gallery = pmi_projects( $group_data ? $group_data['gallery'] : 'solar', 3 );
		if ( $gallery ) {
			echo '<section class="pmi-section pmi-section--tint"><div class="pmi-container"><div class="pmi-section-head pmi-section-head--split pmi-reveal"><div><p class="pmi-eyebrow">' . esc_html__( 'Our work', 'pme-inner' ) . '</p><h2 class="pmi-h2">' . esc_html__( 'Real jobs by the PME team', 'pme-inner' ) . '</h2></div>' . pmi_button( __( 'View Our Projects', 'pme-inner' ), '/our-work/', 'ghost' ) . '</div>'; // phpcs:ignore
			pmi_part( 'gallery', array( 'items' => $gallery, 'layout' => 'grid', 'id' => 'work' ) );
			echo '</div></section>';
		}
		pmi_part(
			'reviews-showcase',
			array(
				'eyebrow' => __( 'Customer reviews', 'pme-inner' ),
				'title'   => __( 'What our customers say', 'pme-inner' ),
				'tags'    => $group_data ? $group_data['review_tags'] : array(),
			)
		);
		pmi_part( 'quote-section' );
	}
endwhile;

pmi_shell_close();
