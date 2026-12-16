<?php
/**
 * Shared layout for the five main service pages.
 * Content comes from inc/data/services.php, keyed by page slug.
 *
 * Args: slug.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$services = pmi_data( 'services' );
$s        = $services[ $args['slug'] ];
// Five photos: this service's projects first, topped up with other genuine work.
$photos = array_slice( array_values( array_unique( array_merge( pmi_projects( $s['gallery'] ), pmi_projects() ), SORT_REGULAR ) ), 0, 5 );

pmi_part(
	'page-hero',
	array(
		'title'  => $s['title'],
		'lead'   => $s['lead'],
		'img'    => $s['hero_img'],
		'alt'    => $s['hero_alt'],
		'chips'  => $s['chips'],
		'crumbs' => array( array( 'label' => $s['nav_label'] ) ),
	)
);

pmi_part( 'trust-strip' );
?>

<section class="pmi-section pmi-split">
	<div class="pmi-container pmi-split__layout">
		<div class="pmi-split__text pmi-reveal">
			<p class="pmi-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="pmi-h2"><?php echo esc_html( $s['intro']['heading'] ); ?></h2>
			<?php foreach ( $s['intro']['body'] as $para ) : ?>
				<p><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
			<?php if ( ! empty( $s['intro']['points'] ) ) : ?>
				<ul class="pmi-checklist">
					<?php foreach ( $s['intro']['points'] as $point ) : ?>
						<li><?php echo pmi_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<div class="pmi-split__actions">
				<?php echo pmi_button( __( 'Get a Free Quote', 'pme-inner' ), '#pme-quote', 'primary' ); // phpcs:ignore ?>
				<?php echo pmi_button( __( 'View Our Projects', 'pme-inner' ), '/our-work/', 'link' ); // phpcs:ignore ?>
			</div>
		</div>
		<figure class="pmi-split__media pmi-reveal">
			<?php echo pmi_img( $s['intro']['img'], $s['intro']['img_alt'], array( 'size' => 'large', 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
		</figure>
	</div>
</section>

<section class="pmi-section pmi-section--tint">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-reveal">
			<p class="pmi-eyebrow"><?php esc_html_e( 'Benefits', 'pme-inner' ); ?></p>
			<h2 class="pmi-h2"><?php echo esc_html( $s['benefits_heading'] ); ?></h2>
		</div>
		<ul class="pmi-features">
			<?php foreach ( $s['benefits'] as $i => $b ) : ?>
				<li class="pmi-feature pmi-reveal" style="--d:<?php echo (int) $i; ?>">
					<span class="pmi-feature__icon"><?php echo pmi_icon( $b['icon'] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $b['title'] ); ?></h3>
					<p><?php echo esc_html( $b['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="pmi-section">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-section-head--split pmi-reveal">
			<div>
				<p class="pmi-eyebrow"><?php esc_html_e( 'What we offer', 'pme-inner' ); ?></p>
				<h2 class="pmi-h2"><?php echo esc_html( $s['offer_heading'] ); ?></h2>
			</div>
			<?php if ( $s['offer_lead'] ) : ?><p class="pmi-muted"><?php echo esc_html( $s['offer_lead'] ); ?></p><?php endif; ?>
		</div>
		<div class="pmi-offers pmi-offers--<?php echo count( $s['offers'] ) > 4 ? 'many' : 'few'; ?>">
			<?php foreach ( $s['offers'] as $i => $o ) : ?>
				<?php $tag = ! empty( $o['url'] ) ? 'a' : 'div'; ?>
				<<?php echo $tag; // phpcs:ignore ?> class="pmi-offer pmi-reveal" style="--d:<?php echo (int) $i; ?>"<?php echo ! empty( $o['url'] ) ? ' href="' . esc_url( pmi_url( $o['url'] ) ) . '"' : ''; ?>>
					<span class="pmi-offer__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $o['title'] ); ?></h3>
					<p><?php echo esc_html( $o['text'] ); ?></p>
					<?php if ( ! empty( $o['url'] ) ) : ?><span class="pmi-offer__more"><?php esc_html_e( 'Learn more', 'pme-inner' ); ?><?php echo pmi_icon( 'arrow' ); // phpcs:ignore ?></span><?php endif; ?>
				</<?php echo $tag; // phpcs:ignore ?>>
			<?php endforeach; ?>
		</div>

		<?php if ( $s['subpages'] ) : ?>
			<div class="pmi-subpages pmi-reveal">
				<span><?php esc_html_e( 'Related services', 'pme-inner' ); ?></span>
				<ul>
					<?php foreach ( $s['subpages'] as $sp ) : ?>
						<li><a href="<?php echo esc_url( pmi_url( $sp['url'] ) ); ?>"><?php echo esc_html( $sp['label'] ); ?><?php echo pmi_icon( 'arrow' ); // phpcs:ignore ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
pmi_part(
	'process',
	array(
		'heading' => $s['process_heading'],
		'steps'   => $s['process'],
		'text'    => __( 'You deal with the same small team from first call to handover, so nothing gets lost along the way.', 'pme-inner' ),
	)
);
?>

<section class="pmi-section">
	<div class="pmi-container">
		<div class="pmi-section-head pmi-section-head--split pmi-reveal">
			<div>
				<p class="pmi-eyebrow"><?php esc_html_e( 'Our work', 'pme-inner' ); ?></p>
				<h2 class="pmi-h2"><?php esc_html_e( 'Real jobs by the PME team', 'pme-inner' ); ?></h2>
			</div>
			<?php echo pmi_button( __( 'View Our Projects', 'pme-inner' ), '/our-work/', 'ghost' ); // phpcs:ignore ?>
		</div>
		<?php pmi_part( 'gallery', array( 'items' => $photos, 'layout' => 'grid', 'id' => 'work' ) ); ?>
	</div>
</section>

<?php
pmi_part(
	'reviews-showcase',
	array(
		'eyebrow' => __( 'Customer reviews', 'pme-inner' ),
		'title'   => __( 'What our customers say', 'pme-inner' ),
		'tags'    => $s['review_tags'],
		'tone'    => 'tint',
	)
);

pmi_part( 'faq', array( 'faqs' => $s['faqs'] ) );

pmi_part( 'quote-section', array( 'heading' => $s['cta_heading'] ) );
