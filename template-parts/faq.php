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
		'heading' => __( 'Your questions, answered', 'pme-solar' ),
		'text'    => __( 'Can’t find what you’re looking for? Our team is happy to help.', 'pme-solar' ),
	)
);
if ( ! $a['faqs'] ) {
	return;
}
pme_register_faqs( $a['faqs'] );
?>
<section class="pme-section pme-faq" id="faqs">
	<div class="pme-container pme-faq__layout">
		<div class="pme-faq__intro pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'FAQs', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php echo esc_html( $a['heading'] ); ?></h2>
			<p class="pme-muted"><?php echo esc_html( $a['text'] ); ?></p>
			<div class="pme-faq__help">
				<?php echo pme_button( __( 'Speak With Our Team', 'pme-solar' ), pme_biz( 'phone_href' ), 'dark', 'phone' ); // phpcs:ignore ?>
			</div>
		</div>
		<div class="pme-faq__list">
			<?php foreach ( $a['faqs'] as $i => $faq ) : ?>
				<details class="pme-faq__item"<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><span><?php echo esc_html( $faq['q'] ); ?></span><span class="pme-faq__icon" aria-hidden="true"><?php echo pme_icon( 'plus' ); // phpcs:ignore ?></span></summary>
					<div class="pme-faq__answer"><p><?php echo esc_html( $faq['a'] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
