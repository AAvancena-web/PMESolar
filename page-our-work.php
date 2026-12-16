<?php
/**
 * Project portfolio: /our-work/ (created automatically when the theme is activated).
 * /projects/ redirects here. Add projects in inc/data/projects.php.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

get_header();

$projects = pme_projects();
$counts   = array( 'solar' => 0, 'battery' => 0, 'electrical' => 0, 'ev' => 0 );
foreach ( $projects as $p ) {
	foreach ( array_merge( array( $p['category'] ), $p['tags'] ) as $c ) {
		if ( isset( $counts[ $c ] ) ) {
			$counts[ $c ]++;
		}
	}
}
$labels = pme_category_labels();

pme_part(
	'page-hero',
	array(
		'title'     => __( 'Our Work Across Perth and Surrounds', 'pme-solar' ),
		'lead'      => __( 'Solar, battery, EV charger and electrical installations completed by the PME team. Genuine job photos, no stock images.', 'pme-solar' ),
		'img'       => '2025/09/Solar-Banner.png',
		'alt'       => __( 'Large solar array installed by PME Solar', 'pme-solar' ),
		'crumbs'    => array( array( 'label' => __( 'Our Work', 'pme-solar' ) ) ),
		'secondary' => array( 'label' => __( 'Read Customer Reviews', 'pme-solar' ), 'url' => '/reviews/' ),
	)
);
?>

<section class="pme-section pme-work-intro">
	<div class="pme-container">
		<div class="pme-work-intro__grid">
			<div class="pme-reveal">
				<p class="pme-eyebrow"><?php esc_html_e( 'Project portfolio', 'pme-solar' ); ?></p>
				<h2 class="pme-h2"><?php esc_html_e( 'Workmanship you can see', 'pme-solar' ); ?></h2>
				<p class="pme-muted"><?php esc_html_e( 'Neat panel layouts, tidy cable runs and clearly labelled switchgear. Browse by service, then tap a photo to see it full size.', 'pme-solar' ); ?></p>
			</div>
			<ul class="pme-work-intro__counts pme-reveal">
				<?php foreach ( $counts as $key => $n ) : ?>
					<?php if ( $n ) : ?>
						<li><a href="#projects" data-jump-filter="<?php echo esc_attr( $key ); ?>"><strong><?php echo (int) $n; ?></strong><span><?php echo esc_html( $labels[ $key ] ); ?></span></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php pme_part( 'gallery', array( 'items' => $projects, 'filter' => true, 'layout' => 'masonry', 'id' => 'projects' ) ); ?>
	</div>
</section>

<?php
pme_part( 'reviews-showcase', array( 'tone' => 'tint', 'title' => __( 'What our customers say', 'pme-solar' ) ) );
pme_part( 'quote-section', array( 'heading' => __( 'Start your project with PME Solar', 'pme-solar' ) ) );

get_footer();
