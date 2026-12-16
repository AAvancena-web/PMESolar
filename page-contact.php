<?php
/**
 * Contact page: /contact/
 * Uses the existing Contact Form 7 enquiry form (ID 204), which includes
 * service selection, single/three phase and storeys.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

get_header();

$map_q = rawurlencode( pme_biz( 'map_query' ) );
?>

<section class="pme-contact-hero">
	<div class="pme-container">
		<nav class="pme-crumbs pme-crumbs--dark" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pme-solar' ); ?>">
			<ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pme-solar' ); ?></a></li><li><span aria-current="page"><?php esc_html_e( 'Contact', 'pme-solar' ); ?></span></li></ol>
		</nav>
		<div class="pme-contact-hero__layout">
			<div class="pme-contact-hero__text">
				<a class="pme-hero__rating pme-hero__rating--dark" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
					<?php echo pme_icon( 'google' ); // phpcs:ignore ?><strong><?php pme_e( 'google.rating' ); ?></strong><?php echo pme_stars(); // phpcs:ignore ?><span><?php echo esc_html( sprintf( /* translators: %s count */ __( '%s Google reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></span>
				</a>
				<h1 class="pme-h1"><?php esc_html_e( 'Let’s talk about your project', 'pme-solar' ); ?></h1>
				<p class="pme-lead"><?php esc_html_e( 'Get a free quote or expert advice on solar, batteries, EV chargers, hot water and electrical work. Call us or send the form and our team will get back to you as soon as possible.', 'pme-solar' ); ?></p>

				<div class="pme-contact-cards">
					<a class="pme-contact-card pme-contact-card--primary" href="<?php echo esc_url( pme_biz( 'phone_href' ) ); ?>">
						<span class="pme-contact-card__icon"><?php echo pme_icon( 'phone' ); // phpcs:ignore ?></span>
						<span><small><?php esc_html_e( 'Call PME Solar', 'pme-solar' ); ?></small><strong><?php pme_e( 'phone' ); ?></strong></span>
					</a>
					<a class="pme-contact-card" href="mailto:<?php echo esc_attr( pme_biz( 'email' ) ); ?>">
						<span class="pme-contact-card__icon"><?php echo pme_icon( 'mail' ); // phpcs:ignore ?></span>
						<span><small><?php esc_html_e( 'Email us', 'pme-solar' ); ?></small><strong><?php pme_e( 'email' ); ?></strong></span>
					</a>
					<div class="pme-contact-card">
						<span class="pme-contact-card__icon"><?php echo pme_icon( 'clock' ); // phpcs:ignore ?></span>
						<span><small><?php esc_html_e( 'Business hours', 'pme-solar' ); ?></small><strong><?php pme_e( 'hours_label' ); ?></strong></span>
					</div>
				</div>

				<ul class="pme-contact-badges">
					<li><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><?php pme_e( 'licence_label' ); ?></li>
					<li><?php echo pme_icon( 'badge' ); // phpcs:ignore ?><?php pme_e( 'accreditation' ); ?></li>
					<li><?php echo pme_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Fully insured', 'pme-solar' ); ?></li>
				</ul>
			</div>

			<div class="pme-contact-form pme-form" id="quote">
				<h2 class="pme-h3"><?php esc_html_e( 'Request a free quote', 'pme-solar' ); ?></h2>
				<p class="pme-muted"><?php esc_html_e( 'Choose the service you need and tell us a little about your property.', 'pme-solar' ); ?></p>
				<?php pme_form( 'contact' ); ?>
				<p class="pme-quote__privacy"><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Your details are safe with us. No spam, ever.', 'pme-solar' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="pme-section">
	<div class="pme-container pme-area">
		<div class="pme-area__text pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'Service area', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php esc_html_e( 'Servicing Perth and surrounds', 'pme-solar' ); ?></h2>
			<p><?php echo esc_html( sprintf( /* translators: %s area */ __( 'We look after residential and commercial customers across %s. Not sure if we cover your suburb? Give us a call and ask.', 'pme-solar' ), pme_biz( 'service_area' ) ) ); ?></p>
			<ul class="pme-area__list">
				<?php foreach ( pme_biz( 'service_area_list' ) as $area ) : ?>
					<li><?php echo pme_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( $area ); ?></li>
				<?php endforeach; ?>
			</ul>
			<address class="pme-area__address">
				<strong><?php pme_e( 'legal_name' ); ?></strong><br>
				<?php pme_e( 'address' ); ?>
			</address>
			<a class="pme-link" href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo esc_attr( $map_q ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions', 'pme-solar' ); ?><?php echo pme_icon( 'external' ); // phpcs:ignore ?></a>
		</div>
		<div class="pme-area__map pme-reveal">
			<iframe title="<?php esc_attr_e( 'Map showing the PME Solar location', 'pme-solar' ); ?>" src="https://maps.google.com/maps?q=<?php echo esc_attr( $map_q ); ?>&amp;z=10&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
</section>

<?php
pme_part( 'reviews-showcase', array( 'tone' => 'tint', 'limit' => 6 ) );

pme_part(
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

get_footer();
