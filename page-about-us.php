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

get_header();

pme_part(
	'page-hero',
	array(
		'title'  => __( 'Powering Perth With Quality Electrical &amp; Solar Solutions', 'pme-solar' ),
		'lead'   => __( 'A family-owned electrical and solar business that has been looking after Perth homes and businesses for more than 15 years.', 'pme-solar' ),
		'img'    => '2024/02/solar-system-installl2.jpg',
		'alt'    => __( 'The PME Solar team installing panels on a tiled roof', 'pme-solar' ),
		'chips'  => array( __( 'Family owned and operated', 'pme-solar' ), pme_biz( 'licence_label' ), pme_biz( 'accreditation' ) ),
		'crumbs' => array( array( 'label' => __( 'About', 'pme-solar' ) ) ),
	)
);

pme_part( 'trust-strip' );
?>

<section class="pme-section pme-split">
	<div class="pme-container pme-split__layout">
		<div class="pme-split__text pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'Who we are', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php esc_html_e( 'A local team that takes pride in every job', 'pme-solar' ); ?></h2>
			<p><?php esc_html_e( 'Power Motive Electrical Pty Ltd, trading as PME Solar, specialises in electrical, communications and renewable energy work for homes and businesses across Perth metro and surrounding areas, including new builds and renovations.', 'pme-solar' ); ?></p>
			<p><?php esc_html_e( 'With more than 15 years in the industry, we handle everything from planning and design through to installing solar, batteries, lighting and switchboards. No job is too big or too small, whether it’s a single power point, a full solar and battery system or programmed maintenance for a business.', 'pme-solar' ); ?></p>
			<p><?php esc_html_e( 'We are fully licensed and insured, and our workmanship is backed by a full warranty, with materials covered by their manufacturers’ warranties.', 'pme-solar' ); ?></p>
			<div class="pme-split__actions">
				<?php echo pme_button( __( 'View Our Projects', 'pme-solar' ), '/our-work/', 'primary' ); // phpcs:ignore ?>
				<?php echo pme_button( __( 'Read Customer Reviews', 'pme-solar' ), '/reviews/', 'link' ); // phpcs:ignore ?>
			</div>
		</div>
		<figure class="pme-split__media pme-split__media--stack pme-reveal">
			<?php echo pme_img( '2025/09/Home-Square.png', __( 'A PME battery and inverter installation in a residential garage', 'pme-solar' ), array( 'size' => 'large', 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<div class="pme-statcard">
				<strong><?php pme_e( 'experience' ); ?></strong>
				<span><?php esc_html_e( 'Years in the electrical industry', 'pme-solar' ); ?></span>
			</div>
		</figure>
	</div>
</section>

<section class="pme-section pme-founder">
	<div class="pme-container pme-founder__layout">
		<figure class="pme-founder__portrait pme-reveal">
			<?php echo pme_img( '2024/01/family_owned.png', __( 'Marvin Wiley, founder of Power Motive Electrical', 'pme-solar' ), array( 'size' => 'large' ) ); // phpcs:ignore ?>
			<figcaption><strong>Marvin Wiley</strong><span><?php esc_html_e( 'Founder, Power Motive Electrical', 'pme-solar' ); ?></span></figcaption>
		</figure>
		<div class="pme-founder__text pme-reveal">
			<p class="pme-eyebrow pme-eyebrow--light"><?php esc_html_e( 'Family owned and operated', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php esc_html_e( 'Meet Marvin, our founder', 'pme-solar' ); ?></h2>
			<p><?php esc_html_e( 'Marvin Wiley founded Power Motive Electrical and has been working in the trade for around 20 years. He takes a values-driven approach to his work and still loves what he does.', 'pme-solar' ); ?></p>
			<p><?php esc_html_e( 'Born in the UK, Marvin has lived in Western Australia with his family for more than a decade. He’s a family man with three children and enjoys time on the open water.', 'pme-solar' ); ?></p>
			<p><?php esc_html_e( 'You’ll usually deal with Marvin directly, from the first conversation about your property through to the handover, where he walks you through your system and monitoring app.', 'pme-solar' ); ?></p>
			<blockquote class="pme-founder__quote">
				<?php echo pme_icon( 'quote' ); // phpcs:ignore ?>
				<p>Marvin was very professional with his approach from quoting right through to handover. Natalie kept us informed and updated along the way.</p>
				<cite>Steve A. · <?php esc_html_e( 'Google review', 'pme-solar' ); ?></cite>
			</blockquote>
		</div>
	</div>
</section>

<section class="pme-section">
	<div class="pme-container">
		<div class="pme-section-head pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'Our approach', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php esc_html_e( 'How we work', 'pme-solar' ); ?></h2>
			<p class="pme-muted"><?php esc_html_e( 'The same things customers mention again and again in their reviews.', 'pme-solar' ); ?></p>
		</div>
		<ul class="pme-features">
			<li class="pme-feature pme-reveal" style="--d:0"><span class="pme-feature__icon"><?php echo pme_icon( 'bill' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Honest, transparent quotes', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'Clear, itemised pricing with eligible rebates built in. We recommend what you need, not the biggest system we can sell.', 'pme-solar' ); ?></p></li>
			<li class="pme-feature pme-reveal" style="--d:1"><span class="pme-feature__icon"><?php echo pme_icon( 'check' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'No compromise on quality', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'Quality components and careful workmanship with a real eye for detail, every time.', 'pme-solar' ); ?></p></li>
			<li class="pme-feature pme-reveal" style="--d:2"><span class="pme-feature__icon"><?php echo pme_icon( 'clock' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'On time and tidy', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'We arrive when we say we will, keep you updated and leave your property clean.', 'pme-solar' ); ?></p></li>
			<li class="pme-feature pme-reveal" style="--d:3"><span class="pme-feature__icon"><?php echo pme_icon( 'users' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Personal service', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'A small, family-run team. You know who you are dealing with from quote to handover.', 'pme-solar' ); ?></p></li>
		</ul>
	</div>
</section>

<section class="pme-section pme-section--tint">
	<div class="pme-container">
		<div class="pme-section-head pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'Licences and accreditations', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php esc_html_e( 'Qualified, licensed and insured', 'pme-solar' ); ?></h2>
		</div>
		<ul class="pme-creds">
			<li class="pme-cred pme-reveal"><span class="pme-cred__icon"><?php echo pme_icon( 'shield' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Licensed Electrical Contractor', 'pme-solar' ); ?></h3><p><?php echo esc_html( sprintf( /* translators: 1 legal name 2 licence */ __( '%1$s holds electrical contractor licence %2$s.', 'pme-solar' ), pme_biz( 'legal_name' ), pme_biz( 'licence' ) ) ); ?></p></div></li>
			<li class="pme-cred pme-reveal"><span class="pme-cred__icon"><?php echo pme_icon( 'badge' ); // phpcs:ignore ?></span><div><h3><?php pme_e( 'accreditation' ); ?></h3><p><?php esc_html_e( 'Our solar and battery installers are accredited with Solar Accreditation Australia.', 'pme-solar' ); ?></p></div></li>
			<li class="pme-cred pme-reveal"><span class="pme-cred__icon"><?php echo pme_icon( 'check' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Fully insured', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'We carry full insurance for residential and commercial work of every size.', 'pme-solar' ); ?></p></div></li>
			<li class="pme-cred pme-reveal"><span class="pme-cred__icon"><?php echo pme_icon( 'tool' ); // phpcs:ignore ?></span><div><h3><?php esc_html_e( 'Workmanship warranty', 'pme-solar' ); ?></h3><p><?php esc_html_e( 'Our workmanship carries a full warranty, and products are covered by their manufacturers’ warranties.', 'pme-solar' ); ?></p></div></li>
		</ul>
	</div>
</section>

<section class="pme-section">
	<div class="pme-container">
		<div class="pme-section-head pme-section-head--split pme-reveal">
			<div>
				<p class="pme-eyebrow"><?php esc_html_e( 'On the job', 'pme-solar' ); ?></p>
				<h2 class="pme-h2"><?php esc_html_e( 'Our team and our work', 'pme-solar' ); ?></h2>
			</div>
			<?php echo pme_button( __( 'View Our Projects', 'pme-solar' ), '/our-work/', 'ghost' ); // phpcs:ignore ?>
		</div>
		<?php
		pme_part(
			'gallery',
			array(
				'items'  => array_slice( pme_projects(), 0, 5 ),
				'layout' => 'grid',
				'id'     => 'about-gallery',
			)
		);
		?>
	</div>
</section>

<?php
pme_part( 'reviews-showcase', array( 'tone' => 'tint' ) );
pme_part( 'quote-section', array( 'heading' => __( 'Let’s talk about your project', 'pme-solar' ) ) );

get_footer();
