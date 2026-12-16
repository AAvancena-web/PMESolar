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
		<div class="pmi-section-head pmi-section-head--split pmi-reveal">
			<div>
				<p class="pmi-eyebrow pmi-eyebrow--light"><?php echo esc_html( $a['eyebrow'] ); ?></p>
				<h2 class="pmi-h2"><?php echo esc_html( $a['heading'] ); ?></h2>
			</div>
			<?php if ( $a['text'] ) : ?><p><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
		</div>
		<ol class="pmi-steps pmi-steps--<?php echo (int) count( $a['steps'] ); ?>">
			<?php foreach ( $a['steps'] as $i => $step ) : ?>
				<li class="pmi-step pmi-reveal" style="--d:<?php echo (int) $i; ?>">
					<span class="pmi-step__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo esc_html( $step['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
