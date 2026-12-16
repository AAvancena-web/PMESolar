<?php
/**
 * Template Name: PME Homepage
 *
 * Same file name as the old child theme's homepage template, so the
 * existing Home page keeps using it. Structure and copy follow the current
 * homepage; the testimonials block is upgraded to the Google review showcase.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

get_header();

$services = array(
	array( 'title' => 'Solar Systems', 'url' => '/solar-systems-installer-perth/', 'img' => '2025/09/Solar.png', 'icon' => 'sun', 'text' => 'Accredited design and installation of high-efficiency panels, inverters and complete PV systems, sized to how you use power.' ),
	array( 'title' => 'Battery Storage', 'url' => '/solar-battery-storage-perth/', 'img' => '2025/09/Home-Square.png', 'icon' => 'battery', 'text' => 'Store the energy you generate and use it when you need it most, with leading battery systems sized to your home.' ),
	array( 'title' => 'Electrical Services', 'url' => '/electrical-maintenance-perth/', 'img' => '2025/09/Sungrow.png', 'icon' => 'bolt', 'text' => 'Installations, repairs and maintenance that keep your home or business safe, from switchboards to smoke alarms.' ),
	array( 'title' => 'EV Car Chargers', 'url' => '/ev-car-charger-installation-perth/', 'img' => '2025/09/Charger.png', 'icon' => 'plug', 'text' => 'Safe, professional EV charger installation for homes and businesses, set up to work with your solar and battery.' ),
	array( 'title' => 'Hot Water Systems', 'url' => '/hot-water-system-installation-perth/', 'img' => '2025/09/Contact-Us.png', 'icon' => 'drop', 'text' => 'Energy-efficient heat pump hot water that cuts running costs and pairs perfectly with your solar.' ),
);

$faqs = array(
	array( 'q' => 'How much does a solar system cost in Perth?', 'a' => 'Every property is different, so pricing depends on system size, panel and inverter choice, roof type and whether you add a battery. We provide an itemised quote with eligible rebates already applied.' ),
	array( 'q' => 'Do I need a battery with my solar system?', 'a' => 'Not always. A battery lets you store excess solar energy to use at night, which can increase your savings. We will give you honest advice on whether it suits your household.' ),
	array( 'q' => 'Are you licensed and accredited?', 'a' => 'Yes. Power Motive Electrical Pty Ltd is a licensed electrical contractor (EC 12233), our installers are accredited with Solar Accreditation Australia, and we are fully insured.' ),
	array( 'q' => 'Can you install an EV charger with my solar system?', 'a' => 'Yes. We install home and business EV chargers and can integrate them with your solar and battery set-up.' ),
	array( 'q' => 'Which areas do you service?', 'a' => 'We look after residential and commercial clients across Perth and surrounding areas. Get in touch and we will confirm we can help at your location.' ),
	array( 'q' => 'Do you offer service outside business hours?', 'a' => 'We understand electrical needs go beyond Monday to Friday, 9am to 5pm, and we are committed to responding as quickly as we can. Call us and we will do our best to help.' ),
);
?>

<section class="pme-home-hero">
	<div class="pme-hero__media">
		<?php echo pme_img( '2025/09/Solar-Banner.png', '', array( 'size' => 'full', 'eager' => true, 'sizes' => '100vw' ) ); // phpcs:ignore ?>
	</div>
	<div class="pme-container pme-home-hero__layout">
		<div class="pme-home-hero__text">
			<p class="pme-pill"><?php echo pme_icon( 'sun' ); // phpcs:ignore ?><?php esc_html_e( 'Perth solar and electrical specialists', 'pme-solar' ); ?></p>
			<h1 class="pme-hero__title"><?php esc_html_e( 'Lower Your Power Bills With', 'pme-solar' ); ?> <span class="pme-accent"><?php esc_html_e( 'Premium Solar', 'pme-solar' ); ?></span> <?php esc_html_e( 'Installed Right', 'pme-solar' ); ?></h1>
			<p class="pme-hero__lead"><?php esc_html_e( 'Solar panels, battery storage, EV chargers and electrical services for Perth homes and businesses. Designed, installed and maintained by licensed electricians with over 15 years of hands-on experience.', 'pme-solar' ); ?></p>
			<div class="pme-hero__actions">
				<?php echo pme_button( __( 'Get My Free Quote', 'pme-solar' ), '#quote', 'primary' ); // phpcs:ignore ?>
				<?php echo pme_button( sprintf( /* translators: %s phone */ __( 'Call %s', 'pme-solar' ), pme_biz( 'phone' ) ), pme_biz( 'phone_href' ), 'outline-light' ); // phpcs:ignore ?>
			</div>
			<ul class="pme-home-hero__trust">
				<li>
					<a href="#reviews"><?php echo pme_icon( 'google' ); // phpcs:ignore ?><span><strong><?php pme_e( 'google.rating' ); ?> <?php echo pme_stars( false ); // phpcs:ignore ?></strong><small><?php echo esc_html( sprintf( /* translators: %s count */ __( 'Based on %s Google reviews', 'pme-solar' ), pme_biz( 'google.count' ) ) ); ?></small></span></a>
				</li>
				<li><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Licensed and insured', 'pme-solar' ); ?></strong><small><?php esc_html_e( 'Electrical Contractor', 'pme-solar' ); ?> <?php pme_e( 'licence' ); ?></small></span></li>
				<li><?php echo pme_icon( 'badge' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Accredited installers', 'pme-solar' ); ?></strong><small><?php pme_e( 'accreditation' ); ?></small></span></li>
			</ul>
		</div>

		<div class="pme-home-hero__form pme-form" id="quote">
			<span class="pme-home-hero__tag"><span></span><?php esc_html_e( 'Free, no obligation', 'pme-solar' ); ?></span>
			<h2 class="pme-h3"><?php esc_html_e( 'Get Your Free Solar Quote', 'pme-solar' ); ?></h2>
			<p class="pme-muted"><?php esc_html_e( 'Tell us a little about your property and our team will prepare a tailored, transparent quote.', 'pme-solar' ); ?></p>
			<?php pme_form( 'quote' ); ?>
			<p class="pme-quote__privacy"><?php echo pme_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Your details are safe with us. No spam, ever.', 'pme-solar' ); ?></p>
		</div>
	</div>
</section>

<?php
pme_part(
	'reviews-showcase',
	array(
		'eyebrow' => __( 'Testimonials', 'pme-solar' ),
		'title'   => __( 'Trusted by Perth Homeowners and Businesses', 'pme-solar' ),
		'text'    => __( 'Real feedback from homeowners and businesses across Perth, left on our Google Business Profile.', 'pme-solar' ),
	)
);
?>

<section class="pme-brands" aria-label="<?php esc_attr_e( 'Trusted brands and accreditations', 'pme-solar' ); ?>">
	<div class="pme-container">
		<p><?php esc_html_e( 'Trusted brands and accreditations', 'pme-solar' ); ?></p>
		<ul>
			<?php foreach ( pme_biz( 'brands' ) as $brand ) : ?>
				<li><?php echo pme_img( $brand['img'], $brand['name'], array( 'size' => 'medium' ) ); // phpcs:ignore ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="pme-section">
	<div class="pme-container">
		<div class="pme-section-head pme-section-head--split pme-reveal">
			<div>
				<p class="pme-eyebrow"><?php esc_html_e( 'Our services', 'pme-solar' ); ?></p>
				<h2 class="pme-h2"><?php esc_html_e( 'Complete Energy Solutions From One Trusted Team', 'pme-solar' ); ?></h2>
			</div>
			<p class="pme-muted"><?php esc_html_e( 'From your first solar panel to a fully independent battery system, we handle every stage with the same care and eye for detail.', 'pme-solar' ); ?></p>
		</div>
		<div class="pme-services">
			<?php foreach ( $services as $i => $svc ) : ?>
				<a class="pme-service pme-reveal<?php echo 0 === $i ? ' pme-service--wide' : ''; ?>" href="<?php echo esc_url( pme_url( $svc['url'] ) ); ?>" style="--d:<?php echo (int) $i; ?>">
					<span class="pme-service__media"><?php echo pme_img( $svc['img'], '', array( 'size' => 'large', 'sizes' => '(max-width: 700px) 100vw, 40vw' ) ); // phpcs:ignore ?></span>
					<span class="pme-service__body">
						<span class="pme-service__icon"><?php echo pme_icon( $svc['icon'] ); // phpcs:ignore ?></span>
						<span class="pme-service__title"><?php echo esc_html( $svc['title'] ); ?></span>
						<span class="pme-service__text"><?php echo esc_html( $svc['text'] ); ?></span>
						<span class="pme-service__more"><?php esc_html_e( 'Learn more', 'pme-solar' ); ?><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?></span>
					</span>
				</a>
			<?php endforeach; ?>
			<div class="pme-service pme-service--cta pme-reveal">
				<span class="pme-service__body">
					<span class="pme-service__title"><?php esc_html_e( 'Not sure which system is right for you?', 'pme-solar' ); ?></span>
					<span class="pme-service__text"><?php esc_html_e( 'Tell us about your property and energy use, and we’ll recommend the right mix of solar, storage and electrical upgrades.', 'pme-solar' ); ?></span>
					<?php echo pme_button( __( 'Book a Free Consultation', 'pme-solar' ), '#quote', 'primary' ); // phpcs:ignore ?>
				</span>
			</div>
		</div>
	</div>
</section>

<section class="pme-section pme-section--tint pme-split">
	<div class="pme-container pme-split__layout">
		<figure class="pme-split__media pme-split__media--stack pme-reveal">
			<?php echo pme_img( '2025/09/Home-Square.png', __( 'PME Solar electrician at a battery installation', 'pme-solar' ), array( 'size' => 'large', 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<div class="pme-statcard"><strong><?php pme_e( 'experience' ); ?></strong><span><?php esc_html_e( 'Years of local experience', 'pme-solar' ); ?></span></div>
		</figure>
		<div class="pme-split__text pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'About PME Solar', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php esc_html_e( 'Local Experts Who Take Pride in Every Job', 'pme-solar' ); ?></h2>
			<p><?php esc_html_e( 'Here at Power Motive Electrical Pty Ltd we take pride in everything we do. With 15 years of experience, our workmanship is quality assured with a real eye for detail.', 'pme-solar' ); ?></p>
			<p><?php esc_html_e( 'We are fully insured and handle commercial, domestic and solar work of every size, from maintenance and repairs to new builds and renovations.', 'pme-solar' ); ?></p>
			<ul class="pme-points">
				<li><span><?php echo pme_icon( 'bill' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Transparent and Competitive Quotes', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'Clear, upfront pricing with no hidden surprises.', 'pme-solar' ); ?></p></div></li>
				<li><span><?php echo pme_icon( 'check' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'No Compromise on Quality', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'Premium components and meticulous workmanship. Each time, every time.', 'pme-solar' ); ?></p></div></li>
				<li><span><?php echo pme_icon( 'users' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Reliable, Experienced Technicians', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'Licensed, insured professionals who arrive on time and leave your site tidy.', 'pme-solar' ); ?></p></div></li>
			</ul>
			<div class="pme-split__actions">
				<?php echo pme_button( __( 'More About Us', 'pme-solar' ), '/about-us/', 'dark' ); // phpcs:ignore ?>
				<?php echo pme_button( pme_biz( 'phone' ), pme_biz( 'phone_href' ), 'link' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
</section>

<section class="pme-section pme-stats">
	<div class="pme-container pme-stats__layout">
		<div class="pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'Proven results', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php esc_html_e( 'Numbers That Speak for Our Workmanship', 'pme-solar' ); ?></h2>
			<p><?php esc_html_e( 'Perth property owners trust PME Solar for honest advice, quality installations and service that continues long after the job is done.', 'pme-solar' ); ?></p>
			<?php echo pme_button( __( 'Start Your Project', 'pme-solar' ), '#quote', 'primary' ); // phpcs:ignore ?>
		</div>
		<ul class="pme-stats__grid">
			<?php foreach ( pme_biz( 'stats' ) as $stat ) : ?>
				<?php $value = 'Five-star Google reviews' === $stat['label'] ? (int) pme_biz( 'google.count' ) : (int) $stat['value']; ?>
				<li class="pme-reveal"><strong data-count="<?php echo (int) $value; ?>"><?php echo esc_html( number_format_i18n( $value ) ); ?></strong><?php echo esc_html( $stat['suffix'] ); ?><span><?php echo esc_html( $stat['label'] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
pme_part(
	'process',
	array(
		'eyebrow' => __( 'How it works', 'pme-solar' ),
		'heading' => __( 'Going Solar Is Simple With Us', 'pme-solar' ),
		'text'    => __( 'A clear four-step process that takes you from first enquiry to lower energy bills, without the stress.', 'pme-solar' ),
		'steps'   => array(
			array( 'title' => 'Free Consultation', 'text' => 'Tell us about your property, energy usage and goals by phone or through our quick quote form.' ),
			array( 'title' => 'Custom System Design', 'text' => 'We design a system sized to your needs and provide a transparent, itemised quote.' ),
			array( 'title' => 'Expert Installation', 'text' => 'Our accredited electricians install your system safely, cleanly and on schedule.' ),
			array( 'title' => 'Ongoing Support', 'text' => 'We stay on hand for maintenance, monitoring and repairs long after installation day.' ),
		),
	)
);
?>

<section class="pme-section">
	<div class="pme-container">
		<div class="pme-section-head pme-section-head--split pme-reveal">
			<div>
				<p class="pme-eyebrow"><?php esc_html_e( 'Our projects', 'pme-solar' ); ?></p>
				<h2 class="pme-h2"><?php esc_html_e( 'Recent Work Across Perth and Surrounds', 'pme-solar' ); ?></h2>
			</div>
			<?php echo pme_button( __( 'View Our Projects', 'pme-solar' ), '/our-work/', 'ghost' ); // phpcs:ignore ?>
		</div>
		<?php pme_part( 'gallery', array( 'items' => array_slice( pme_projects(), 0, 5 ), 'layout' => 'grid', 'id' => 'home-work' ) ); ?>
	</div>
</section>

<?php
pme_part(
	'cta-band',
	array(
		'heading' => __( 'Call the PME Solar Team Today for a Free Quote', 'pme-solar' ),
		'text'    => __( 'Your electrical needs do not stop at 5pm. Speak with a friendly expert for fast, honest advice.', 'pme-solar' ),
	)
);

pme_part( 'faq', array( 'faqs' => $faqs, 'text' => __( 'Everything you need to know before making the switch. Can’t find your answer? Our team is happy to help.', 'pme-solar' ) ) );

pme_part(
	'quote-section',
	array(
		'id'      => 'contact',
		'form'    => 'contact',
		'heading' => __( 'Let’s Talk About Your Project', 'pme-solar' ),
		'text'    => __( 'Get in touch for a free quote or expert advice. Our friendly team will get back to you as soon as possible.', 'pme-solar' ),
	)
);

get_footer();
