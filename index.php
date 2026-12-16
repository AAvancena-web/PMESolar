<?php
/**
 * Fallback template for posts, archives and search.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_singular() ) {
	$title = get_the_title();
} elseif ( is_search() ) {
	/* translators: %s search term */
	$title = sprintf( __( 'Search results for “%s”', 'pme-solar' ), get_search_query() );
} elseif ( is_home() ) {
	$title = get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'News', 'pme-solar' );
} else {
	$title = wp_strip_all_tags( get_the_archive_title() );
}

pme_part(
	'page-hero',
	array(
		'title'     => esc_html( $title ),
		'img'       => '2024/07/1-10.jpg',
		'size'      => 'md',
		'rating'    => false,
		'primary'   => null,
		'secondary' => null,
		'crumbs'    => array( array( 'label' => $title ) ),
	)
);
?>
<section class="pme-section pme-page">
	<div class="pme-container">
		<?php if ( is_singular() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'pme-prose' ); ?>>
					<?php if ( 'post' === get_post_type() ) : ?>
						<p class="pme-muted"><?php echo esc_html( get_the_date() ); ?></p>
					<?php endif; ?>
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</article>
			<?php endwhile; ?>
		<?php elseif ( have_posts() ) : ?>
			<div class="pme-postlist">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'pme-postcard' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>" class="pme-postcard__img"><?php the_post_thumbnail( 'pme-card' ); ?></a><?php endif; ?>
						<div>
							<p class="pme-muted"><?php echo esc_html( get_the_date() ); ?></p>
							<h2 class="pme-h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'pme-solar' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
