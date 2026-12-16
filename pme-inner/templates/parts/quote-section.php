<?php
/**
 * Quote form section with contact details. Every page ends with this,
 * so header "Get a Free Quote" buttons can jump straight to #quote.
 *
 * Args: heading, text, form (quote|contact).
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args(
	$args,
	array(
		'heading' => __( 'Get your free, no-obligation quote', 'pme-inner' ),
		'text'    => __( 'Tell us a little about your property and what you need. We’ll come back to you with clear advice and an itemised quote.', 'pme-inner' ),
		'form'    => 'quote',
		'id'      => 'pme-quote',
	)
);
if ( 'pme-quote' === $a['id'] && ! empty( $GLOBALS['pmi_hero_has_form'] ) ) {
	$a['id'] = 'pmi-quote'; // The banner form already uses #pme-quote.
}
?>
<section class="pmi-section pmi-quote" id="<?php echo esc_attr( $a['id'] ); ?>">
	<div class="pmi-container">
		<div class="pmi-quote__card">
			<div class="pmi-quote__info">
				<p class="pmi-eyebrow pmi-eyebrow--light"><?php esc_html_e( 'Free quote', 'pme-inner' ); ?></p>
				<h2 class="pmi-h2"><?php echo esc_html( $a['heading'] ); ?></h2>
				<p><?php echo esc_html( $a['text'] ); ?></p>

				<ul class="pmi-quote__points">
					<li><?php echo pmi_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Honest advice, no pushy sales', 'pme-inner' ); ?></li>
					<li><?php echo pmi_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Itemised quotes with eligible rebates included', 'pme-inner' ); ?></li>
					<li><?php echo pmi_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Installed by licensed, accredited electricians', 'pme-inner' ); ?></li>
				</ul>

				<div class="pmi-quote__contact">
					<a href="<?php echo esc_url( pmi_biz( 'phone_href' ) ); ?>"><span><?php echo pmi_icon( 'phone' ); // phpcs:ignore ?></span><span><small><?php esc_html_e( 'Call PME Solar', 'pme-inner' ); ?></small><?php pmi_e( 'phone' ); ?></span></a>
					<a href="mailto:<?php echo esc_attr( pmi_biz( 'email' ) ); ?>"><span><?php echo pmi_icon( 'mail' ); // phpcs:ignore ?></span><span><small><?php esc_html_e( 'Email us', 'pme-inner' ); ?></small><?php pmi_e( 'email' ); ?></span></a>
				</div>

				<a class="pmi-quote__google" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
					<?php echo pmi_icon( 'google' ); // phpcs:ignore ?>
					<span><strong><?php pmi_e( 'google.rating' ); ?></strong> <?php echo pmi_stars( false ); // phpcs:ignore ?></span>
					<small><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-inner' ), pmi_biz( 'google.count' ) ) ); ?></small>
				</a>
			</div>
			<div class="pmi-quote__form pmi-form">
				<h3><?php esc_html_e( 'Request a free quote', 'pme-inner' ); ?></h3>
				<?php pmi_form( $a['form'] ); ?>
				<p class="pmi-quote__privacy"><?php echo pmi_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Your details are safe with us. No spam, ever.', 'pme-inner' ); ?></p>
			</div>
		</div>
	</div>
</section>
