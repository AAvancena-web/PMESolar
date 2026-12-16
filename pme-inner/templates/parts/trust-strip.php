<?php
/**
 * Row of trust indicators shown under heroes.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="pmi-trust" aria-label="<?php esc_attr_e( 'Why customers trust PME Solar', 'pme-inner' ); ?>">
	<div class="pmi-container">
		<ul class="pmi-trust__list">
			<li>
				<a href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>" class="pmi-trust__item pmi-trust__item--google">
					<?php echo pmi_icon( 'google' ); // phpcs:ignore ?>
					<span><strong><?php pmi_e( 'google.rating' ); ?> <?php echo pmi_stars( false ); // phpcs:ignore ?></strong><small><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-inner' ), pmi_biz( 'google.count' ) ) ); ?></small></span>
				</a>
			</li>
			<li class="pmi-trust__item"><?php echo pmi_icon( 'shield' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Licensed electrical contractor', 'pme-inner' ); ?></strong><small><?php pmi_e( 'licence' ); ?></small></span></li>
			<li class="pmi-trust__item"><?php echo pmi_icon( 'badge' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Accredited installers', 'pme-inner' ); ?></strong><small><?php pmi_e( 'accreditation' ); ?></small></span></li>
			<li class="pmi-trust__item"><?php echo pmi_icon( 'clock' ); // phpcs:ignore ?><span><strong><?php echo esc_html( pmi_biz( 'experience' ) . ' ' . __( 'years', 'pme-inner' ) ); ?></strong><small><?php esc_html_e( 'Industry experience', 'pme-inner' ); ?></small></span></li>
			<li class="pmi-trust__item"><?php echo pmi_icon( 'check' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Fully insured', 'pme-inner' ); ?></strong><small><?php esc_html_e( 'Homes and businesses', 'pme-inner' ); ?></small></span></li>
		</ul>
	</div>
</section>
