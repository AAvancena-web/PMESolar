<?php
/**
 * Photo CTA band.
 *
 * Args: heading, text, img.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args(
	$args,
	array(
		'heading' => __( 'Ready to talk about your project?', 'pme-solar' ),
		'text'    => __( 'Speak with a friendly expert for fast, honest advice and a free quote.', 'pme-solar' ),
		'img'     => '2024/07/1-10.jpg',
	)
);
?>
<section class="pme-ctaband">
	<div class="pme-container">
		<div class="pme-ctaband__card pme-reveal">
			<div class="pme-ctaband__media"><?php echo pme_img( $a['img'], '', array( 'size' => 'large' ) ); // phpcs:ignore ?></div>
			<div class="pme-ctaband__body">
				<h2 class="pme-h2"><?php echo esc_html( $a['heading'] ); ?></h2>
				<p><?php echo esc_html( $a['text'] ); ?></p>
				<div class="pme-ctaband__actions">
					<?php echo pme_button( __( 'Get a Free Quote', 'pme-solar' ), '#quote', 'primary' ); // phpcs:ignore ?>
					<?php echo pme_button( sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-solar' ), pme_biz( 'phone' ) ), pme_biz( 'phone_href' ), 'outline-light' ); // phpcs:ignore ?>
				</div>
			</div>
		</div>
	</div>
</section>
