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
		'heading' => __( 'Get your free, no-obligation quote', 'pme-solar' ),
		'text'    => __( 'Tell us a little about your property and what you need. We’ll come back to you with clear advice and an itemised quote.', 'pme-solar' ),
		'form'    => 'quote',
		'id'      => 'quote',
	)
);
?>
<section class="pme-section pme-quote" id="<?php echo esc_attr( $a['id'] ); ?>">
	<div class="pme-container">
		<div class="pme-quote__card">
			<div class="pme-quote__info">
				<p class="pme-eyebrow pme-eyebrow--light"><?php esc_html_e( 'Free quote', 'pme-solar' ); ?></p>
				<h2 class="pme-h2"><?php echo esc_html( $a['heading'] ); ?></h2>
				<p><?php echo esc_html( $a['text'] ); ?></p>

				<ul class="pme-quote__points">
					<li><?php echo pme_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Honest advice, no pushy sales', 'pme-solar' ); ?></li>
					<li><?php echo pme_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Itemised quotes with eligible rebates included', 'pme-solar' ); ?></li>
					<li><?php echo pme_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Installed by licensed, accredited electricians', 'pme-solar' ); ?></li>
				</ul>

				<div class="pme-quote__contact">
					<a href="<?php echo esc_url( pme_biz( 'phone_href' ) ); ?>"><span><?php echo pme_icon( 'phone' ); // phpcs:ignore ?></span><span><small><?php esc_html_e( 'Call PME Solar', 'pme-solar' ); ?></small><?php pme_e( 'phone' ); ?></span></a>
					<a href="mailto:<?php echo esc_attr( pme_biz( 'email' ) ); ?>"><span><?php echo pme_icon( 'mail' ); // phpcs:ignore ?></span><span><small><?php esc_html_e( 'Email us', 'pme-solar' ); ?></small><?php pme_e( 'email' ); ?></span></a>
				</div>

				<a class="pme-quote__google" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
					<?php echo pme_icon( 'google' ); // phpcs:ignore ?>
					<span><strong><?php pme_e( 'google.rating' ); ?></strong> <?php echo pme_stars( false ); // phpcs:ignore ?></span>
					<small><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></small>
				</a>
			</div>
			<div class="pme-quote__form pme-form">
				<h3><?php esc_html_e( 'Request a free quote', 'pme-solar' ); ?></h3>
				<?php pme_form( $a['form'] ); ?>
				<p class="pme-quote__privacy"><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Your details are safe with us. No spam, ever.', 'pme-solar' ); ?></p>
			</div>
		</div>
	</div>
</section>
