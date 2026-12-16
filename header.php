<?php
/**
 * Site header.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$nav      = pme_data( 'nav' );
$services = $nav['services'];
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0A1628">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="pme-skip" href="#pme-main"><?php esc_html_e( 'Skip to content', 'pme-solar' ); ?></a>

<div class="pme-topbar">
	<div class="pme-container pme-topbar__inner">
		<ul class="pme-topbar__list">
			<li><?php echo pme_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php pme_e( 'hours_label' ); ?></li>
			<li class="pme-hide-sm"><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><?php pme_e( 'licence_label' ); ?></li>
			<li class="pme-hide-md"><?php echo pme_icon( 'badge' ); // phpcs:ignore ?><?php pme_e( 'accreditation' ); ?> <?php esc_html_e( 'installers', 'pme-solar' ); ?></li>
		</ul>
		<ul class="pme-topbar__list">
			<li class="pme-hide-sm">
				<a class="pme-topbar__rating" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
					<?php echo pme_icon( 'google' ); // phpcs:ignore ?>
					<strong><?php pme_e( 'google.rating' ); ?></strong>
					<?php echo pme_stars( false ); // phpcs:ignore ?>
					<span><?php echo esc_html( sprintf( /* translators: %s review count */ __( '%s Google reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></span>
				</a>
			</li>
			<li><a href="mailto:<?php echo esc_attr( pme_biz( 'email' ) ); ?>"><?php echo pme_icon( 'mail' ); // phpcs:ignore ?><?php pme_e( 'email' ); ?></a></li>
		</ul>
	</div>
</div>

<header class="pme-header" data-header>
	<div class="pme-container">
		<div class="pme-header__bar">
			<a class="pme-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'PME Solar home', 'pme-solar' ); ?>">
				<?php
				if ( has_custom_logo() ) {
					$logo_id = get_theme_mod( 'custom_logo' );
					echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'alt' => 'PME Solar', 'loading' => 'eager' ) );
				} else {
					echo '<img src="' . esc_url( pme_upload_url( pme_biz( 'logo' ) ) ) . '" alt="PME Solar" width="263" height="80" loading="eager">';
				}
				?>
			</a>

			<nav class="pme-nav" aria-label="<?php esc_attr_e( 'Primary', 'pme-solar' ); ?>">
				<ul class="pme-nav__list">
					<?php foreach ( $nav['primary'] as $item ) : ?>
						<?php if ( ! empty( $item['mega'] ) ) : ?>
							<?php
							$active = false;
							foreach ( $services as $group ) {
								if ( pme_is_current( $group['url'] ) ) {
									$active = true;
								}
								foreach ( $group['children'] as $child ) {
									if ( pme_is_current( $child['url'] ) ) {
										$active = true;
									}
								}
							}
							?>
							<li class="pme-nav__item pme-nav__item--mega<?php echo $active ? ' is-current' : ''; ?>">
								<button class="pme-nav__link" type="button" aria-expanded="false" aria-controls="pme-mega"><?php echo esc_html( $item['label'] ); ?><?php echo pme_icon( 'chevron' ); // phpcs:ignore ?></button>
								<div class="pme-mega" id="pme-mega">
									<div class="pme-mega__grid">
										<?php foreach ( $services as $group ) : ?>
											<div class="pme-mega__col">
												<a class="pme-mega__head" href="<?php echo esc_url( pme_url( $group['url'] ) ); ?>">
													<span class="pme-mega__icon"><?php echo pme_icon( $group['icon'] ); // phpcs:ignore ?></span>
													<span><strong><?php echo esc_html( $group['label'] ); ?></strong><small><?php echo esc_html( $group['desc'] ); ?></small></span>
												</a>
												<?php if ( $group['children'] ) : ?>
													<ul<?php echo count( $group['children'] ) > 6 ? ' class="is-two-col"' : ''; ?>>
														<?php foreach ( $group['children'] as $child ) : ?>
															<li><a href="<?php echo esc_url( pme_url( $child['url'] ) ); ?>"<?php echo pme_is_current( $child['url'] ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $child['label'] ); ?></a></li>
														<?php endforeach; ?>
													</ul>
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									</div>
									<div class="pme-mega__foot">
										<span><?php esc_html_e( 'Not sure what you need?', 'pme-solar' ); ?> <?php esc_html_e( 'Our team will point you in the right direction.', 'pme-solar' ); ?></span>
										<a href="<?php echo esc_url( pme_biz( 'phone_href' ) ); ?>"><?php echo pme_icon( 'phone' ); // phpcs:ignore ?><?php pme_e( 'phone' ); ?></a>
									</div>
								</div>
							</li>
						<?php else : ?>
							<li class="pme-nav__item<?php echo pme_is_current( $item['url'] ) ? ' is-current' : ''; ?>">
								<a class="pme-nav__link" href="<?php echo esc_url( pme_url( $item['url'] ) ); ?>"<?php echo pme_is_current( $item['url'] ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></a>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="pme-header__actions">
				<a class="pme-header__phone" href="<?php echo esc_url( pme_biz( 'phone_href' ) ); ?>">
					<span class="pme-header__phone-icon"><?php echo pme_icon( 'phone' ); // phpcs:ignore ?></span>
					<span class="pme-header__phone-text"><small><?php esc_html_e( 'Call PME Solar', 'pme-solar' ); ?></small><?php pme_e( 'phone' ); ?></span>
				</a>
				<?php echo pme_button( __( 'Get a Free Quote', 'pme-solar' ), '/contact/#quote', 'primary', 'arrow', 'pme-header__cta' ); // phpcs:ignore ?>
				<button class="pme-burger" type="button" aria-expanded="false" aria-controls="pme-drawer" data-drawer-open>
					<?php echo pme_icon( 'menu' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'pme-solar' ); ?></span>
				</button>
			</div>
		</div>
	</div>
</header>

<div class="pme-drawer" id="pme-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'pme-solar' ); ?>" hidden>
	<div class="pme-drawer__panel">
		<div class="pme-drawer__top">
			<img src="<?php echo esc_url( pme_upload_url( pme_biz( 'logo' ) ) ); ?>" alt="PME Solar" width="160" height="49">
			<button class="pme-drawer__close" type="button" data-drawer-close><?php echo pme_icon( 'close' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'pme-solar' ); ?></span></button>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'pme-solar' ); ?>">
			<ul class="pme-drawer__nav">
				<?php foreach ( $nav['primary'] as $item ) : ?>
					<?php if ( ! empty( $item['mega'] ) ) : ?>
						<?php foreach ( $services as $i => $group ) : ?>
							<li class="pme-drawer__group">
								<div class="pme-drawer__row">
									<a href="<?php echo esc_url( pme_url( $group['url'] ) ); ?>"><?php echo esc_html( $group['label'] ); ?></a>
									<?php if ( $group['children'] ) : ?>
										<button type="button" aria-expanded="false" aria-controls="pme-sub-<?php echo (int) $i; ?>"><?php echo pme_icon( 'chevron' ); // phpcs:ignore ?><span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s menu group */ __( 'Show %s pages', 'pme-solar' ), $group['label'] ) ); ?></span></button>
									<?php endif; ?>
								</div>
								<?php if ( $group['children'] ) : ?>
									<ul id="pme-sub-<?php echo (int) $i; ?>" hidden>
										<?php foreach ( $group['children'] as $child ) : ?>
											<li><a href="<?php echo esc_url( pme_url( $child['url'] ) ); ?>"><?php echo esc_html( $child['label'] ); ?></a></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					<?php else : ?>
						<li><div class="pme-drawer__row"><a href="<?php echo esc_url( pme_url( $item['url'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a></div></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="pme-drawer__foot">
			<?php echo pme_button( __( 'Get a Free Quote', 'pme-solar' ), '/contact/#quote', 'primary' ); // phpcs:ignore ?>
			<?php echo pme_button( sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-solar' ), pme_biz( 'phone' ) ), pme_biz( 'phone_href' ), 'ghost' ); // phpcs:ignore ?>
			<p><?php pme_e( 'hours_label' ); ?></p>
		</div>
	</div>
</div>

<main id="pme-main" class="pme-main">
