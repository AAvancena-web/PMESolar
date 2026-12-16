<?php
/**
 * About page: /about-us/
 *
 * Copy consolidates the four overlapping sections on the old About page
 * ("What makes us the trusted name", "Who We Are", "Fully Licenced, Qualified!",
 * "Trust The Professionals") into one story.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

pmi_shell_open();

pmi_part(
	'page-hero',
	array(
		'title'  => __( 'Powering Perth With Quality Electrical &amp; Solar Solutions', 'pme-inner' ),
		'lead'   => __( 'A family-owned electrical and solar business that has been looking after Perth homes and businesses for more than 15 years.', 'pme-inner' ),
		'img'    => '2024/02/solar-system-installl2.jpg',
		'alt'    => __( 'The PME Solar team installing panels on a tiled roof', 'pme-inner' ),
		'chips'  => array( __( 'Family owned and operated', 'pme-inner' ), pmi_biz( 'licence_label' ), pmi_biz( 'accreditation' ) ),
		'crumbs' => array( array( 'label' => __( 'About', 'pme-inner' ) ) ),
	)
);

pmi_part( 'trust-strip' );
?>

<section class="pmi-section pmi-split">
	<div class="pmi-container pmi-split__layout">
		<div class="pmi-split__text pmi-reveal">
			<p class="pmi-eyebrow"><?php esc_html_e( 'Who we are', 'pme-inner' ); ?></p>
			<h2 class="pmi-h2"><?php esc_html_e( 'A local team that takes pride in every job', 'pme-inner' ); ?></h2>
			<p><?php esc_html_e( 'Power Motive Electrical Pty Ltd, trading as PME Solar, specialises in electrical, communications and renewable energy work for homes and businesses across Perth metro and surrounding areas, including new builds and renovations.', 'pme-inner' ); ?></p>
			<p><?php esc_html_e( 'With more than 15 years in the industry, we handle everything from planning and design through to installing solar, batteries, lighting and switchboards. No job is too big or too small, whether it’s a single power point, a full solar and battery system or programmed maintenance for a business.', 'pme-inner' ); ?></p>
			<p><?php esc_html_e( 'We are fully licensed and insured, and our workmanship is backed by a full warranty, with materials covered by their manufacturers’ warranties.', 'pme-inner' ); ?></p>
			<div class="pmi-split__actions">
				<?php echo pmi_button( __( 'View Our Projects', 'pme-inner' ), '/our-work/', 'primary' ); // phpcs:ignore ?>
				<?php echo pmi_button( __( 'Read Customer Reviews', 'pme-inner' ), '/reviews/', 'link' ); // phpcs:ignore ?>
			</div>
		</div>
		<figure class="pmi-split__media pmi-split__media--stack pmi-reveal">
			<?php echo pmi_img( '2025/09/Home-Square.png', __( 'A PME battery and inverter installation in a residential garage', 'pme-inner' ), array( 'size' => 'large', 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<div class="pmi-statcard">
				<strong><?php pmi_e( 'experience' ); ?></strong>
				<span><?php esc_html_e( 'Years in the electrical industry', 'pme-inner' ); ?></span>
			</div>
		</figure>
	</div>
</section>

<section class="pmi-section pmi-founder">
	<div class="pmi-container pmi-founder__layout">
		<figure class="pmi-founder__portrait pmi-reveal">
			<?php echo pmi_img( '2024/01/family_owned.png', __( 'Marvin Wiley, founder of Power Motive Electrical', 'pme-inner' ), array( 'size' => 'large' ) ); // phpcs:ignore ?>
			<figcaption><strong>Marvin Wiley</strong><span><?php esc_html_e( 'Founder, Power Motive Electrical', 'pme-inner' ); ?></span></figcaption>
		</figure>
		<div class="pmi-founder__text pmi-reveal">
			<p class="pmi-eyebrow pmi-eyebrow--light"><?php esc_html_e( 'Family owned and operated', 'pme-inner' ); ?></p>
			<h2 class="pmi-h2"><?php esc_html_e( 'Meet Marvin, our founder', 'pme-inner' ); ?></h2>
			<p><?php esc_html_e( 'Marvin Wiley founded Power Motive Electrical and has been working in the trade for around 20 years. He takes a values-driven approach to his work and still loves what he does.', 'pme-inner' ); ?></p>
			<p><?php esc_html_e( 'Born in the UK, Marvin has lived in Western Australia with his family for more than a decade. He’s a family man with three children and enjoys time on the open water.', 'pme-inner' ); ?></p>
			<p><?php esc_html_e( 'You’ll usually deal with Marvin directly, from the first conversation about your property through to the handover, where he walks you through your system and monitoring app.', 'pme-inner' ); ?></p>
			<blockquote class="pmi-founder__quote">
				<?php echo pmi_icon( 'quote' ); // phpcs:ignore ?>
				<p>Marvin was very professional with his approach from quoting right through to handover. Natalie kept us informed and updated along the way.</p>
				<cite>Steve A. · <?php esc_html_e( 'Google review', 'pme-inner' ); ?></cite>
			</blockquote>
		</div>
	</div>
</section>

<section class="pmi-section">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-reveal">
			<p class="pmi-eyebrow"><?php esc_html_e( 'Our approach', 'pme-inner' ); ?></p>
			<h2 class="pmi-h2"><?php esc_html_e( 'How we work', 'pme-inner' ); ?></h2>
			<p class="pmi-muted"><?php esc_html_e( 'The same things customers mention again and again in their reviews.', 'pme-inner' ); ?></p>
		</div>
		<ul class="pmi-features">
			<li class="pmi-feature pmi-reveal" style="--d:0"><span class="pmi-feature__icon"><?php echo pmi_icon( 'bill' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Honest, transparent quotes', 'pme-inner' ); ?></h3><p><?php esc_html_e( 'Clear, itemised pricing with eligible rebates built in. We recommend what you need, not the biggest system we can sell.', 'pme-inner' ); ?></p></li>
			<li class="pmi-feature pmi-reveal" style="--d:1"><span class="pmi-feature__icon"><?php echo pmi_icon( 'check' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'No compromise on quality', 'pme-inner' ); ?></h3><p><?php esc_html_e( 'Quality components and careful workmanship with a real eye for detail, every time.', 'pme-inner' ); ?></p></li>
			<li class="pmi-feature pmi-reveal" style="--d:2"><span class="pmi-feature__icon"><?php echo pmi_icon( 'clock' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'On time and tidy', 'pme-inner' ); ?></h3><p><?php esc_html_e( 'We arrive when we say we will, keep you updated and leave your property clean.', 'pme-inner' ); ?></p></li>
			<li class="pmi-feature pmi-reveal" style="--d:3"><span class="pmi-feature__icon"><?php echo pmi_icon( 'users' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Personal service', 'pme-inner' ); ?></h3><p><?php esc_html_e( 'A small, family-run team. You know who you are dealing with from quote to handover.', 'pme-inner' ); ?></p></li>
		</ul>
	</div>
</section>

<section class="pmi-section pmi-section--tint">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-reveal">
			<p class="pmi-eyebrow"><?php esc_html_e( 'Licences and accreditations', 'pme-inner' ); ?></p>
			<h2 class="pmi-h2"><?php esc_html_e( 'Qualified, licensed and insured', 'pme-inner' ); ?></h2>
		</div>
		<ul class="pmi-creds">
			<li class="pmi-cred pmi-reveal"><span class="pmi-cred__icon"><?php echo pmi_icon( 'shield' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Licensed Electrical Contractor', 'pme-inner' ); ?></h3><p><?php echo esc_html( sprintf( /* translators: 1 legal name 2 licence */ __( '%1$s holds electrical contractor licence %2$s.', 'pme-inner' ), pmi_biz( 'legal_name' ), pmi_biz( 'licence' ) ) ); ?></p></div></li>
			<li class="pmi-cred pmi-reveal"><span class="pmi-cred__icon"><?php echo pmi_icon( 'badge' ); // phpcs:ignore ?></span><div><h3><?php pmi_e( 'accreditation' ); ?></h3><p><?php esc_html_e( 'Our solar and battery installers are accredited with Solar Accreditation Australia.', 'pme-inner' ); ?></p></div></li>
			<li class="pmi-cred pmi-reveal"><span class="pmi-cred__icon"><?php echo pmi_icon( 'check' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Fully insured', 'pme-inner' ); ?></h3><p><?php esc_html_e( 'We carry full insurance for residential and commercial work of every size.', 'pme-inner' ); ?></p></div></li>
			<li class="pmi-cred pmi-reveal"><span class="pmi-cred__icon"><?php echo pmi_icon( 'tool' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Workmanship warranty', 'pme-inner' ); ?></h3><p><?php esc_html_e( 'Our workmanship carries a full warranty, and products are covered by their manufacturers’ warranties.', 'pme-inner' ); ?></p></div></li>
		</ul>
	</div>
</section>

<section class="pmi-section">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-section-head--split pmi-reveal">
			<div>
				<p class="pmi-eyebrow"><?php esc_html_e( 'On the job', 'pme-inner' ); ?></p>
				<h2 class="pmi-h2"><?php esc_html_e( 'Our team and our work', 'pme-inner' ); ?></h2>
			</div>
			<?php echo pmi_button( __( 'View Our Projects', 'pme-inner' ), '/our-work/', 'ghost' ); // phpcs:ignore ?>
		</div>
		<?php
		pmi_part(
			'gallery',
			array(
				'items'  => array_slice( pmi_projects(), 0, 5 ),
				'layout' => 'grid',
				'id'     => 'about-gallery',
			)
		);
		?>
	</div>
</section>

<?php
pmi_part( 'reviews-showcase', array( 'tone' => 'tint' ) );
pmi_part( 'quote-section', array( 'heading' => __( 'Let’s talk about your project', 'pme-inner' ) ) );

pmi_shell_close();
