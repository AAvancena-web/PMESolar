<?php
/**
 * 404 page.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="pme-section pme-404">
	<div class="pme-container pme-center">
		<p class="pme-eyebrow"><?php esc_html_e( 'Error 404', 'pme-solar' ); ?></p>
		<h1 class="pme-h1"><?php esc_html_e( 'We couldn’t find that page', 'pme-solar' ); ?></h1>
		<p class="pme-lead"><?php esc_html_e( 'It may have moved. Try one of these instead, or give us a call.', 'pme-solar' ); ?></p>
		<div class="pme-404__links">
			<?php
			echo pme_button( __( 'Home', 'pme-solar' ), '/', 'dark' ); // phpcs:ignore
			foreach ( pme_data( 'nav' )['services'] as $g ) {
				echo pme_button( $g['label'], $g['url'], 'ghost' ); // phpcs:ignore
			}
			echo pme_button( pme_biz( 'phone' ), pme_biz( 'phone_href' ), 'primary' ); // phpcs:ignore
			?>
		</div>
	</div>
</section>
<?php
get_footer();
