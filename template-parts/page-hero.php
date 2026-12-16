<?php
/**
 * Full-bleed photographic page hero.
 *
 * Args: eyebrow, title, lead, img, alt, chips[], primary[label,url], secondary[label,url],
 *       crumbs[[label,url]], rating (bool), size (lg|md).
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args(
	$args,
	array(
		'eyebrow'   => '',
		'title'     => get_the_title(),
		'lead'      => '',
		'img'       => '2025/09/Solar-Banner.png',
		'alt'       => '',
		'chips'     => array(),
		'primary'   => array( 'label' => __( 'Get a Free Quote', 'pme-solar' ), 'url' => '#quote' ),
		'secondary' => array( 'label' => sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-solar' ), pme_biz( 'phone' ) ), 'url' => pme_biz( 'phone_href' ) ),
		'crumbs'    => array(),
		'rating'    => true,
		'size'      => 'lg',
	)
);
?>
<section class="pme-hero pme-hero--<?php echo esc_attr( $a['size'] ); ?>">
	<div class="pme-hero__media">
		<?php echo pme_img( $a['img'], $a['alt'], array( 'size' => 'full', 'eager' => true, 'sizes' => '100vw' ) ); // phpcs:ignore ?>
	</div>
	<div class="pme-container pme-hero__inner">
		<?php if ( $a['crumbs'] ) : ?>
			<nav class="pme-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pme-solar' ); ?>">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pme-solar' ); ?></a></li>
					<?php foreach ( $a['crumbs'] as $crumb ) : ?>
						<li><?php if ( ! empty( $crumb['url'] ) ) : ?><a href="<?php echo esc_url( pme_url( $crumb['url'] ) ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a><?php else : ?><span aria-current="page"><?php echo esc_html( $crumb['label'] ); ?></span><?php endif; ?></li>
					<?php endforeach; ?>
				</ol>
			</nav>
		<?php endif; ?>

		<div class="pme-hero__content">
			<?php if ( $a['rating'] ) : ?>
				<a class="pme-hero__rating" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
					<?php echo pme_icon( 'google' ); // phpcs:ignore ?>
					<strong><?php pme_e( 'google.rating' ); ?></strong>
					<?php echo pme_stars(); // phpcs:ignore ?>
					<span><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></span>
				</a>
			<?php elseif ( $a['eyebrow'] ) : ?>
				<p class="pme-eyebrow pme-eyebrow--light"><?php echo esc_html( $a['eyebrow'] ); ?></p>
			<?php endif; ?>

			<h1 class="pme-hero__title"><?php echo wp_kses( $a['title'], array( 'em' => array(), 'br' => array(), 'span' => array( 'class' => array() ) ) ); ?></h1>

			<?php if ( $a['lead'] ) : ?>
				<p class="pme-hero__lead"><?php echo esc_html( $a['lead'] ); ?></p>
			<?php endif; ?>

			<?php if ( $a['primary'] || $a['secondary'] ) : ?>
				<div class="pme-hero__actions">
					<?php if ( $a['primary'] ) { echo pme_button( $a['primary']['label'], $a['primary']['url'], 'primary' ); } // phpcs:ignore ?>
					<?php if ( $a['secondary'] ) { echo pme_button( $a['secondary']['label'], $a['secondary']['url'], 'outline-light' ); } // phpcs:ignore ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $a['chips'] ) : ?>
			<ul class="pme-hero__chips">
				<?php foreach ( $a['chips'] as $chip ) : ?>
					<li><?php echo pme_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $chip ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
