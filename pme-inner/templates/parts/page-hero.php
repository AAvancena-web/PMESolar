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
		'primary'   => array( 'label' => __( 'Get a Free Quote', 'pme-inner' ), 'url' => '#pme-quote' ),
		'secondary' => array( 'label' => sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-inner' ), pmi_biz( 'phone' ) ), 'url' => pmi_biz( 'phone_href' ) ),
		'crumbs'    => array(),
		'rating'    => true,
		'size'      => 'lg',
	)
);
?>
<section class="pmi-hero pmi-hero--<?php echo esc_attr( $a['size'] ); ?>">
	<div class="pmi-hero__media">
		<?php echo pmi_img( $a['img'], $a['alt'], array( 'size' => 'full', 'eager' => true, 'sizes' => '100vw' ) ); // phpcs:ignore ?>
	</div>
	<div class="pmi-container pmi-hero__inner">
		<?php if ( $a['crumbs'] ) : ?>
			<nav class="pmi-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pme-inner' ); ?>">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pme-inner' ); ?></a></li>
					<?php foreach ( $a['crumbs'] as $crumb ) : ?>
						<li><?php if ( ! empty( $crumb['url'] ) ) : ?><a href="<?php echo esc_url( pmi_url( $crumb['url'] ) ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a><?php else : ?><span aria-current="page"><?php echo esc_html( $crumb['label'] ); ?></span><?php endif; ?></li>
					<?php endforeach; ?>
				</ol>
			</nav>
		<?php endif; ?>

		<div class="pmi-hero__content">
			<?php if ( $a['rating'] ) : ?>
				<a class="pmi-hero__rating" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
					<?php echo pmi_icon( 'google' ); // phpcs:ignore ?>
					<strong><?php pmi_e( 'google.rating' ); ?></strong>
					<?php echo pmi_stars(); // phpcs:ignore ?>
					<span><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-inner' ), pmi_biz( 'google.count' ) ) ); ?></span>
				</a>
			<?php elseif ( $a['eyebrow'] ) : ?>
				<p class="pmi-eyebrow pmi-eyebrow--light"><?php echo esc_html( $a['eyebrow'] ); ?></p>
			<?php endif; ?>

			<h1 class="pmi-hero__title"><?php echo wp_kses( $a['title'], array( 'em' => array(), 'br' => array(), 'span' => array( 'class' => array() ) ) ); ?></h1>

			<?php if ( $a['lead'] ) : ?>
				<p class="pmi-hero__lead"><?php echo esc_html( $a['lead'] ); ?></p>
			<?php endif; ?>

			<?php if ( $a['primary'] || $a['secondary'] ) : ?>
				<div class="pmi-hero__actions">
					<?php if ( $a['primary'] ) { echo pmi_button( $a['primary']['label'], $a['primary']['url'], 'primary' ); } // phpcs:ignore ?>
					<?php if ( $a['secondary'] ) { echo pmi_button( $a['secondary']['label'], $a['secondary']['url'], 'outline-light' ); } // phpcs:ignore ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $a['chips'] ) : ?>
			<ul class="pmi-hero__chips">
				<?php foreach ( $a['chips'] as $chip ) : ?>
					<li><?php echo pmi_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $chip ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
