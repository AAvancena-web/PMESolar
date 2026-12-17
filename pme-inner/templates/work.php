<?php
/**
 * Project portfolio: /our-work/ (created automatically when the theme is activated).
 * /projects/ redirects here. Add projects in inc/data/projects.php.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

pmi_shell_open();

$projects = pmi_projects();
$counts   = array( 'solar' => 0, 'battery' => 0, 'electrical' => 0, 'ev' => 0 );
foreach ( $projects as $p ) {
	foreach ( array_merge( array( $p['category'] ), $p['tags'] ) as $c ) {
		if ( isset( $counts[ $c ] ) ) {
			$counts[ $c ]++;
		}
	}
}
$labels = pmi_category_labels();

pmi_part(
	'page-hero',
	array(
		'title'     => __( 'Our Work Across Perth and Surrounds', 'pme-inner' ),
		'lead'      => __( 'Solar, battery, EV charger and electrical installations completed by the PME team. Genuine job photos, no stock images.', 'pme-inner' ),
		'img'       => '2025/09/Solar-Banner.png',
		'alt'       => __( 'Large solar array installed by PME Solar', 'pme-inner' ),
		'crumbs'    => array( array( 'label' => __( 'Our Work', 'pme-inner' ) ) ),
		'secondary' => array( 'label' => __( 'Read Customer Reviews', 'pme-inner' ), 'url' => '/reviews/' ),
	)
);
?>

<section class="pmi-section pmi-work-intro">
	<div class="pmi-container">
		<?php echo pmi_head( array( 'eyebrow' => __( 'Project portfolio', 'pme-inner' ), 'title' => __( 'Workmanship you can see', 'pme-inner' ), 'lead' => __( 'Neat panel layouts, tidy cable runs and clearly labelled switchgear. Browse by service, then tap a photo to see it full size.', 'pme-inner' ) ) ); // phpcs:ignore ?>
		<div class="pmi-work-intro__grid">
			<ul class="pmi-work-intro__counts pmi-reveal">
				<?php foreach ( $counts as $key => $n ) : ?>
					<?php if ( $n ) : ?>
						<li><a href="#projects" data-jump-filter="<?php echo esc_attr( $key ); ?>"><strong><?php echo (int) $n; ?></strong><span><?php echo esc_html( $labels[ $key ] ); ?></span></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php pmi_part( 'gallery', array( 'items' => $projects, 'filter' => true, 'layout' => 'masonry', 'id' => 'projects' ) ); ?>
		<?php echo pmi_section_cta( array( array( __( 'Start Your Project', 'pme-inner' ), '#pme-quote', 'primary' ), array( __( 'Read Customer Reviews', 'pme-inner' ), '/reviews/', 'dark' ) ) ); // phpcs:ignore ?>
	</div>
</section>

<?php
pmi_part( 'reviews-showcase', array( 'tone' => 'tint', 'title' => __( 'What our customers say', 'pme-inner' ) ) );
pmi_part( 'quote-section', array( 'heading' => __( 'Start your project with PME Solar', 'pme-inner' ) ) );

pmi_shell_close();
