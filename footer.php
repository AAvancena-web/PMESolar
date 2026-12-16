<?php
/**
 * Site footer.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$services = pme_data( 'nav' )['services'];
?>
</main>

<footer class="pme-footer">
	<div class="pme-container">
		<div class="pme-footer__trust">
			<a class="pme-footer__google" href="<?php echo esc_url( pme_biz( 'google.reviews_url' ) ); ?>" target="_blank" rel="noopener">
				<?php echo pme_icon( 'google' ); // phpcs:ignore ?>
				<span>
					<strong><?php pme_e( 'google.rating' ); ?> <?php echo pme_stars( false ); // phpcs:ignore ?></strong>
					<small><?php echo esc_html( sprintf( /* translators: %s count */ __( 'From %s Google reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></small>
				</span>
			</a>
			<ul class="pme-footer__badges">
				<li><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Licensed', 'pme-solar' ); ?></strong><small><?php pme_e( 'licence_label' ); ?></small></span></li>
				<li><?php echo pme_icon( 'badge' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Accredited', 'pme-solar' ); ?></strong><small><?php pme_e( 'accreditation' ); ?></small></span></li>
				<li><?php echo pme_icon( 'check' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Fully insured', 'pme-solar' ); ?></strong><small><?php echo esc_html( pme_biz( 'experience' ) . ' ' . __( 'years of experience', 'pme-solar' ) ); ?></small></span></li>
			</ul>
		</div>

		<div class="pme-footer__grid">
			<div class="pme-footer__about">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pme-footer__logo"><img src="<?php echo esc_url( pme_upload_url( pme_biz( 'logo' ) ) ); ?>" alt="PME Solar" width="180" height="55" loading="lazy"></a>
				<p><?php esc_html_e( 'Power Motive Electrical Pty Ltd is a family-owned Perth business delivering solar, battery storage, EV charging, hot water and electrical services for homes and businesses.', 'pme-solar' ); ?></p>
				<div class="pme-footer__social">
					<a href="<?php echo esc_url( pme_biz( 'social.facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'PME Solar on Facebook', 'pme-solar' ); ?>"><?php echo pme_icon( 'facebook' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( pme_biz( 'google.profile_url' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'PME Solar on Google', 'pme-solar' ); ?>"><?php echo pme_icon( 'google' ); // phpcs:ignore ?></a>
				</div>
			</div>

			<div>
				<h2 class="pme-footer__title"><?php esc_html_e( 'Services', 'pme-solar' ); ?></h2>
				<ul class="pme-footer__links">
					<?php foreach ( $services as $group ) : ?>
						<li><a href="<?php echo esc_url( pme_url( $group['url'] ) ); ?>"><?php echo esc_html( $group['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h2 class="pme-footer__title"><?php esc_html_e( 'Company', 'pme-solar' ); ?></h2>
				<ul class="pme-footer__links">
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'pme-solar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-work/' ) ); ?>"><?php esc_html_e( 'Our Work', 'pme-solar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>"><?php esc_html_e( 'Customer Reviews', 'pme-solar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'pme-solar' ); ?></a></li>
					<li><a href="<?php echo esc_url( pme_biz( 'google.write_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Leave us a Google review', 'pme-solar' ); ?></a></li>
				</ul>
			</div>

			<div>
				<h2 class="pme-footer__title"><?php esc_html_e( 'Get in touch', 'pme-solar' ); ?></h2>
				<ul class="pme-footer__contact">
					<li><?php echo pme_icon( 'phone' ); // phpcs:ignore ?><a href="<?php echo esc_url( pme_biz( 'phone_href' ) ); ?>"><?php pme_e( 'phone' ); ?></a></li>
					<li><?php echo pme_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( pme_biz( 'email' ) ); ?>"><?php pme_e( 'email' ); ?></a></li>
					<li><?php echo pme_icon( 'pin' ); // phpcs:ignore ?><span><?php pme_e( 'address' ); ?></span></li>
					<li><?php echo pme_icon( 'clock' ); // phpcs:ignore ?><span><?php pme_e( 'hours_label' ); ?></span></li>
				</ul>
			</div>
		</div>

		<div class="pme-footer__bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php pme_e( 'legal_name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'pme-solar' ); ?> &middot; <?php pme_e( 'licence' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'pme-solar' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/user-sitemap/' ) ); ?>"><?php esc_html_e( 'Sitemap', 'pme-solar' ); ?></a></li>
			</ul>
		</div>
	</div>
</footer>

<div class="pme-mobilebar" aria-label="<?php esc_attr_e( 'Quick contact', 'pme-solar' ); ?>">
	<a href="<?php echo esc_url( pme_biz( 'phone_href' ) ); ?>" class="pme-mobilebar__call"><?php echo pme_icon( 'phone' ); // phpcs:ignore ?><?php esc_html_e( 'Call now', 'pme-solar' ); ?></a>
	<a href="<?php echo esc_url( home_url( '/contact/#quote' ) ); ?>" class="pme-mobilebar__quote"><?php esc_html_e( 'Free quote', 'pme-solar' ); ?><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?></a>
</div>

<div class="pme-lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image viewer', 'pme-solar' ); ?>">
	<button class="pme-lightbox__close" type="button" data-lb-close><?php echo pme_icon( 'close' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Close', 'pme-solar' ); ?></span></button>
	<button class="pme-lightbox__nav pme-lightbox__nav--prev" type="button" data-lb-prev><?php echo pme_icon( 'arrow-left' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Previous image', 'pme-solar' ); ?></span></button>
	<figure class="pme-lightbox__figure">
		<img src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="" data-lb-img>
		<figcaption data-lb-caption></figcaption>
	</figure>
	<button class="pme-lightbox__nav pme-lightbox__nav--next" type="button" data-lb-next><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Next image', 'pme-solar' ); ?></span></button>
</div>

<?php wp_footer(); ?>
</body>
</html>
