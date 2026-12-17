<?php
/**
 * Numbered process steps.
 *
 * Args: heading, text, steps[], tone.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args( $args, array( 'heading' => '', 'text' => '', 'steps' => array(), 'eyebrow' => __( 'How it works', 'pme-inner' ) ) );
if ( ! $a['steps'] ) {
	return;
}
?>
<section class="pmi-section pmi-process">
	<div class="pmi-container">
		<?php echo pmi_head( array( 'eyebrow' => $a['eyebrow'], 'title' => $a['heading'], 'lead' => $a['text'] ) ); // phpcs:ignore ?>
		<ol class="pmi-steps pmi-steps--<?php echo (int) count( $a['steps'] ); ?>">
			<?php foreach ( $a['steps'] as $i => $step ) : ?>
				<li class="pmi-step pmi-reveal" style="--d:<?php echo (int) $i; ?>">
					<span class="pmi-step__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo esc_html( $step['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php echo pmi_section_cta( array( array( __( 'Get My Free Quote', 'pme-inner' ), '#pme-quote', 'primary' ), array( sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-inner' ), pmi_biz( 'phone' ) ), pmi_biz( 'phone_href' ), 'light', 'phone' ) ) ); // phpcs:ignore ?>
	</div>
</section>
