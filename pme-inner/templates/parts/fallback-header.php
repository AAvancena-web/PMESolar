<?php
/**
 * Minimal header, only used if the PME Homepage plugin (which provides the
 * site-wide header and footer) is deactivated.
 *
 * @package PME_Inner
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="pmi-fallback-header">
	<div class="pmi-container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( pmi_upload_url( pmi_biz( 'logo' ) ) ); ?>" alt="PME Solar" width="160" height="56"></a>
		<nav aria-label="<?php esc_attr_e( 'Primary', 'pme-inner' ); ?>">
			<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About', 'pme-inner' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/our-work/' ) ); ?>"><?php esc_html_e( 'Our Work', 'pme-inner' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>"><?php esc_html_e( 'Reviews', 'pme-inner' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'pme-inner' ); ?></a>
			<a class="pmi-fallback-header__phone" href="<?php echo esc_url( pmi_biz( 'phone_href' ) ); ?>"><?php pmi_e( 'phone' ); ?></a>
		</nav>
	</div>
</header>
