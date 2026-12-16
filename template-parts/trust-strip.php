<?php
/**
 * Row of trust indicators shown under heroes.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="pme-trust" aria-label="<?php esc_attr_e( 'Why customers trust PME Solar', 'pme-solar' ); ?>">
	<div class="pme-container">
		<ul class="pme-trust__list">
			<li>
				<a href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>" class="pme-trust__item pme-trust__item--google">
					<?php echo pme_icon( 'google' ); // phpcs:ignore ?>
					<span><strong><?php pme_e( 'google.rating' ); ?> <?php echo pme_stars( false ); // phpcs:ignore ?></strong><small><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></small></span>
				</a>
			</li>
			<li class="pme-trust__item"><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Licensed electrical contractor', 'pme-solar' ); ?></strong><small><?php pme_e( 'licence' ); ?></small></span></li>
			<li class="pme-trust__item"><?php echo pme_icon( 'badge' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Accredited installers', 'pme-solar' ); ?></strong><small><?php pme_e( 'accreditation' ); ?></small></span></li>
			<li class="pme-trust__item"><?php echo pme_icon( 'clock' ); // phpcs:ignore ?><span><strong><?php echo esc_html( pme_biz( 'experience' ) . ' ' . __( 'years', 'pme-solar' ) ); ?></strong><small><?php esc_html_e( 'Industry experience', 'pme-solar' ); ?></small></span></li>
			<li class="pme-trust__item"><?php echo pme_icon( 'check' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Fully insured', 'pme-solar' ); ?></strong><small><?php esc_html_e( 'Homes and businesses', 'pme-solar' ); ?></small></span></li>
		</ul>
	</div>
</section>
