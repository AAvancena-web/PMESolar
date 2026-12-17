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
		'heading' => __( 'Ready to talk about your project?', 'pme-inner' ),
		'text'    => __( 'Speak with a friendly expert for fast, honest advice and a free quote.', 'pme-inner' ),
		'img'     => '2024/07/1-10.jpg',
	)
);
?>
<section class="pmi-ctaband">
	<div class="pmi-container">
		<div class="pmi-ctaband__card pmi-reveal">
			<div class="pmi-ctaband__media"><?php echo pmi_img( $a['img'], '', array( 'size' => 'large' ) ); // phpcs:ignore ?></div>
			<div class="pmi-ctaband__body">
				<h2 class="pmi-h2"><?php echo esc_html( $a['heading'] ); ?></h2>
				<p><?php echo esc_html( $a['text'] ); ?></p>
				<div class="pmi-ctaband__actions">
					<?php echo pmi_button( __( 'Get My Free Quote', 'pme-inner' ), '#pme-quote', 'primary' ); // phpcs:ignore ?>
					<?php echo pmi_button( sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-inner' ), pmi_biz( 'phone' ) ), pmi_biz( 'phone_href' ), 'outline-light' ); // phpcs:ignore ?>
				</div>
			</div>
		</div>
	</div>
</section>
