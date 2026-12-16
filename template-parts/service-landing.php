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

$services = pme_data( 'services' );
$s        = $services[ $args['slug'] ];
// Five photos: this service's projects first, topped up with other genuine work.
$photos = array_slice( array_values( array_unique( array_merge( pme_projects( $s['gallery'] ), pme_projects() ), SORT_REGULAR ) ), 0, 5 );

pme_part(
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

pme_part( 'trust-strip' );
?>

<section class="pme-section pme-split">
	<div class="pme-container pme-split__layout">
		<div class="pme-split__text pme-reveal">
			<p class="pme-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="pme-h2"><?php echo esc_html( $s['intro']['heading'] ); ?></h2>
			<?php foreach ( $s['intro']['body'] as $para ) : ?>
				<p><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
			<?php if ( ! empty( $s['intro']['points'] ) ) : ?>
				<ul class="pme-checklist">
					<?php foreach ( $s['intro']['points'] as $point ) : ?>
						<li><?php echo pme_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<div class="pme-split__actions">
				<?php echo pme_button( __( 'Get a Free Quote', 'pme-solar' ), '#quote', 'primary' ); // phpcs:ignore ?>
				<?php echo pme_button( __( 'View Our Projects', 'pme-solar' ), '/our-work/', 'link' ); // phpcs:ignore ?>
			</div>
		</div>
		<figure class="pme-split__media pme-reveal">
			<?php echo pme_img( $s['intro']['img'], $s['intro']['img_alt'], array( 'size' => 'large', 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
		</figure>
	</div>
</section>

<section class="pme-section pme-section--tint">
	<div class="pme-container">
		<div class="pme-section-head pme-reveal">
			<p class="pme-eyebrow"><?php esc_html_e( 'Benefits', 'pme-solar' ); ?></p>
			<h2 class="pme-h2"><?php echo esc_html( $s['benefits_heading'] ); ?></h2>
		</div>
		<ul class="pme-features">
			<?php foreach ( $s['benefits'] as $i => $b ) : ?>
				<li class="pme-feature pme-reveal" style="--d:<?php echo (int) $i; ?>">
					<span class="pme-feature__icon"><?php echo pme_icon( $b['icon'] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $b['title'] ); ?></h3>
					<p><?php echo esc_html( $b['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="pme-section">
	<div class="pme-container">
		<div class="pme-section-head pme-section-head--split pme-reveal">
			<div>
				<p class="pme-eyebrow"><?php esc_html_e( 'What we offer', 'pme-solar' ); ?></p>
				<h2 class="pme-h2"><?php echo esc_html( $s['offer_heading'] ); ?></h2>
			</div>
			<?php if ( $s['offer_lead'] ) : ?><p class="pme-muted"><?php echo esc_html( $s['offer_lead'] ); ?></p><?php endif; ?>
		</div>
		<div class="pme-offers pme-offers--<?php echo count( $s['offers'] ) > 4 ? 'many' : 'few'; ?>">
			<?php foreach ( $s['offers'] as $i => $o ) : ?>
				<?php $tag = ! empty( $o['url'] ) ? 'a' : 'div'; ?>
				<<?php echo $tag; // phpcs:ignore ?> class="pme-offer pme-reveal" style="--d:<?php echo (int) $i; ?>"<?php echo ! empty( $o['url'] ) ? ' href="' . esc_url( pme_url( $o['url'] ) ) . '"' : ''; ?>>
					<span class="pme-offer__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $o['title'] ); ?></h3>
					<p><?php echo esc_html( $o['text'] ); ?></p>
					<?php if ( ! empty( $o['url'] ) ) : ?><span class="pme-offer__more"><?php esc_html_e( 'Learn more', 'pme-solar' ); ?><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?></span><?php endif; ?>
				</<?php echo $tag; // phpcs:ignore ?>>
			<?php endforeach; ?>
		</div>

		<?php if ( $s['subpages'] ) : ?>
			<div class="pme-subpages pme-reveal">
				<span><?php esc_html_e( 'Related services', 'pme-solar' ); ?></span>
				<ul>
					<?php foreach ( $s['subpages'] as $sp ) : ?>
						<li><a href="<?php echo esc_url( pme_url( $sp['url'] ) ); ?>"><?php echo esc_html( $sp['label'] ); ?><?php echo pme_icon( 'arrow' ); // phpcs:ignore ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
pme_part(
	'process',
	array(
		'heading' => $s['process_heading'],
		'steps'   => $s['process'],
		'text'    => __( 'You deal with the same small team from first call to handover, so nothing gets lost along the way.', 'pme-solar' ),
	)
);
?>

<section class="pme-section">
	<div class="pme-container">
		<div class="pme-section-head pme-section-head--split pme-reveal">
			<div>
				<p class="pme-eyebrow"><?php esc_html_e( 'Our work', 'pme-solar' ); ?></p>
				<h2 class="pme-h2"><?php esc_html_e( 'Real jobs by the PME team', 'pme-solar' ); ?></h2>
			</div>
			<?php echo pme_button( __( 'View Our Projects', 'pme-solar' ), '/our-work/', 'ghost' ); // phpcs:ignore ?>
		</div>
		<?php pme_part( 'gallery', array( 'items' => $photos, 'layout' => 'grid', 'id' => 'work' ) ); ?>
	</div>
</section>

<?php
pme_part(
	'reviews-showcase',
	array(
		'eyebrow' => __( 'Customer reviews', 'pme-solar' ),
		'title'   => __( 'What our customers say', 'pme-solar' ),
		'tags'    => $s['review_tags'],
		'tone'    => 'tint',
	)
);

pme_part( 'faq', array( 'faqs' => $s['faqs'] ) );

pme_part( 'quote-section', array( 'heading' => $s['cta_heading'] ) );
