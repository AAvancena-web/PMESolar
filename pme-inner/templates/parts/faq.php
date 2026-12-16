<?php
/**
 * FAQ accordion (native <details>) with FAQPage schema.
 *
 * Args: faqs[], heading, text.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args(
	$args,
	array(
		'faqs'    => array(),
		'heading' => __( 'Your questions, answered', 'pme-inner' ),
		'text'    => __( 'Can’t find what you’re looking for? Our team is happy to help.', 'pme-inner' ),
	)
);
if ( ! $a['faqs'] ) {
	return;
}
pmi_register_faqs( $a['faqs'] );
?>
<section class="pmi-section pmi-faq" id="faqs">
	<div class="pmi-container pmi-faq__layout">
		<div class="pmi-faq__intro pmi-reveal">
			<p class="pmi-eyebrow"><?php esc_html_e( 'FAQs', 'pme-inner' ); ?></p>
			<h2 class="pmi-h2"><?php echo esc_html( $a['heading'] ); ?></h2>
			<p class="pmi-muted"><?php echo esc_html( $a['text'] ); ?></p>
			<div class="pmi-faq__help">
				<?php echo pmi_button( __( 'Speak With Our Team', 'pme-inner' ), pmi_biz( 'phone_href' ), 'dark', 'phone' ); // phpcs:ignore ?>
			</div>
		</div>
		<div class="pmi-faq__list">
			<?php foreach ( $a['faqs'] as $i => $faq ) : ?>
				<details class="pmi-faq__item"<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><span><?php echo esc_html( $faq['q'] ); ?></span><span class="pmi-faq__icon" aria-hidden="true"><?php echo pmi_icon( 'plus' ); // phpcs:ignore ?></span></summary>
					<div class="pmi-faq__answer"><p><?php echo esc_html( $faq['a'] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
