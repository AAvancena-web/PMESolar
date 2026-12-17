<?php
/**
 * Contact page: /contact/
 * Uses the existing Contact Form 7 enquiry form (ID 204), which includes
 * service selection, single/three phase and storeys.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

pmi_shell_open();

$map_q = rawurlencode( pmi_biz( 'map_query' ) );
?>

<section class="pmi-contact-hero">
	<div class="pmi-container">
		<nav class="pmi-crumbs pmi-crumbs--dark" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pme-inner' ); ?>">
			<ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pme-inner' ); ?></a></li><li><span aria-current="page"><?php esc_html_e( 'Contact', 'pme-inner' ); ?></span></li></ol>
		</nav>
		<div class="pmi-contact-hero__layout">
			<div class="pmi-contact-hero__text">
				<a class="pmi-hero__rating pmi-hero__rating--dark" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
					<?php echo pmi_icon( 'google' ); // phpcs:ignore ?><strong><?php pmi_e( 'google.rating' ); ?></strong><?php echo pmi_stars(); // phpcs:ignore ?><span><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-inner' ), pmi_biz( 'google.count' ) ) ); ?></span>
				</a>
				<h1 class="pmi-h1"><?php esc_html_e( 'Let’s talk about your project', 'pme-inner' ); ?></h1>
				<p class="pmi-lead"><?php esc_html_e( 'Get a free quote or expert advice on solar, batteries, EV chargers, hot water and electrical work. Call us or send the form and our team will get back to you as soon as possible.', 'pme-inner' ); ?></p>

				<div class="pmi-contact-cards">
					<a class="pmi-contact-card pmi-contact-card--primary" href="<?php echo esc_url( pmi_biz( 'phone_href' ) ); ?>">
						<span class="pmi-contact-card__icon"><?php echo pmi_icon( 'phone' ); // phpcs:ignore ?></span>
						<span><small><?php esc_html_e( 'Call PME Solar', 'pme-inner' ); ?></small><strong><?php pmi_e( 'phone' ); ?></strong></span>
					</a>
					<a class="pmi-contact-card" href="mailto:<?php echo esc_attr( pmi_biz( 'email' ) ); ?>">
						<span class="pmi-contact-card__icon"><?php echo pmi_icon( 'mail' ); // phpcs:ignore ?></span>
						<span><small><?php esc_html_e( 'Email us', 'pme-inner' ); ?></small><strong><?php pmi_e( 'email' ); ?></strong></span>
					</a>
					<div class="pmi-contact-card">
						<span class="pmi-contact-card__icon"><?php echo pmi_icon( 'clock' ); // phpcs:ignore ?></span>
						<span><small><?php esc_html_e( 'Business hours', 'pme-inner' ); ?></small><strong><?php pmi_e( 'hours_label' ); ?></strong></span>
					</div>
				</div>

				<ul class="pmi-contact-badges">
					<li><?php echo pmi_icon( 'shield' ); // phpcs:ignore ?><?php pmi_e( 'licence_label' ); ?></li>
					<li><?php echo pmi_icon( 'badge' ); // phpcs:ignore ?><?php pmi_e( 'accreditation' ); ?></li>
					<li><?php echo pmi_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Fully insured', 'pme-inner' ); ?></li>
				</ul>
			</div>

			<div class="pmi-contact-form pmi-form" id="pme-quote">
				<h2 class="pmi-h3"><?php esc_html_e( 'Request a free quote', 'pme-inner' ); ?></h2>
				<p class="pmi-muted"><?php esc_html_e( 'Choose the service you need and tell us a little about your property.', 'pme-inner' ); ?></p>
				<?php pmi_form( 'contact' ); ?>
				<p class="pmi-quote__privacy"><?php echo pmi_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Your details are safe with us. No spam, ever.', 'pme-inner' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="pmi-section">
	<div class="pmi-container pmi-area">
		<div class="pmi-area__text pmi-reveal">
			<?php echo pmi_head( array( 'eyebrow' => __( 'Service area', 'pme-inner' ), 'title' => __( 'Servicing Perth and surrounds', 'pme-inner' ), 'align' => 'left' ) ); // phpcs:ignore ?>
			<p><?php echo esc_html( sprintf( /* translators: %s area */ __( 'We look after residential and commercial customers across %s. Not sure if we cover your suburb? Give us a call and ask.', 'pme-inner' ), pmi_biz( 'service_area' ) ) ); ?></p>
			<ul class="pmi-area__list">
				<?php foreach ( pmi_biz( 'service_area_list' ) as $area ) : ?>
					<li><?php echo pmi_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( $area ); ?></li>
				<?php endforeach; ?>
			</ul>
			<address class="pmi-area__address">
				<strong><?php pmi_e( 'legal_name' ); ?></strong><br>
				<a href="<?php echo esc_url( pmi_biz( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php pmi_e( 'address' ); ?></a>
			</address>
			<a class="pmi-link" href="<?php echo esc_url( pmi_biz( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions', 'pme-inner' ); ?><?php echo pmi_icon( 'external' ); // phpcs:ignore ?></a>
		</div>
		<div class="pmi-area__map pmi-reveal">
			<iframe title="<?php esc_attr_e( 'Map showing the PME Solar location', 'pme-inner' ); ?>" src="https://maps.google.com/maps?q=<?php echo esc_attr( $map_q ); ?>&amp;z=10&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
</section>

<?php
pmi_part( 'reviews-showcase', array( 'tone' => 'tint', 'limit' => 6 ) );

pmi_part(
	'faq',
	array(
		'faqs' => array(
			array( 'q' => 'Which areas do you service?', 'a' => 'We look after residential and commercial customers across Perth metro, the Peel region and surrounding areas. Get in touch and we will confirm we can help at your location.' ),
			array( 'q' => 'How quickly will you get back to me?', 'a' => 'We aim to respond to every enquiry as soon as possible during business hours. For anything urgent, please call us.' ),
			array( 'q' => 'Is the quote really free?', 'a' => 'Yes. Quotes are free and there is no obligation to go ahead.' ),
			array( 'q' => 'What should I have ready when I contact you?', 'a' => 'For solar and batteries, a recent power bill helps us understand your usage. For electrical work, a short description and a photo of the problem or switchboard is useful.' ),
		),
	)
);

pmi_shell_close();
