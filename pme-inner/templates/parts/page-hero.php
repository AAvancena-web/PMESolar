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
		'form'      => 'quote', // Contact Form 7 key from business.php, or false for no banner form.
	)
);

// The banner form takes the #pme-quote anchor (as on the homepage), so the header's
// "Get a Free Quote" button scrolls to it. The bottom quote section then uses another id.
$pmi_hero_form = $a['form'] && (int) pmi_biz( 'forms.' . $a['form'] );
if ( $pmi_hero_form ) {
	$GLOBALS['pmi_hero_has_form'] = true;
	if ( isset( $a['primary']['url'] ) && '#pme-quote' === $a['primary']['url'] ) {
		$a['primary'] = false; // The form is right there, so the extra quote button only adds noise.
	}
}
?>
<section class="pmi-hero pmi-hero--<?php echo esc_attr( $a['size'] ); ?><?php echo $pmi_hero_form ? ' pmi-hero--form' : ''; ?>">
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

		<div class="pmi-hero__grid">
		<div class="pmi-hero__main">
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

		<?php if ( $pmi_hero_form ) : ?>
			<?php /* Same markup and classes as the homepage banner form (PME Solar Homepage Redesign plugin). */ ?>
			<div class="pme-form-card pme-form pmi-hero__form" id="pme-quote">
				<span class="pme-form-card__tag"><i></i><?php esc_html_e( 'Free, No Obligation', 'pme-inner' ); ?></span>
				<h2 class="pme-form-card__title"><?php esc_html_e( 'Get Your Free Quote', 'pme-inner' ); ?></h2>
				<p class="pme-form-card__sub"><?php esc_html_e( 'Tell us a little about your property and our team will prepare a tailored, transparent quote.', 'pme-inner' ); ?></p>
				<?php pmi_form( $a['form'] ); ?>
				<p class="pme-form-card__note"><?php echo pmi_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Your details are safe with us. No spam, ever.', 'pme-inner' ); ?></p>
			</div>
		<?php endif; ?>
		</div>
	</div>
</section>
