<?php
/**
 * One review card.
 *
 * Args: review (array), clamp (bool), class.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$r      = $args['review'];
$clamp  = ! empty( $args['clamp'] );
$labels = pme_category_labels();
$tags   = array_slice( $r['services'], 0, 2 );
$cats   = implode( ' ', $r['services'] );
?>
<article class="pme-review <?php echo esc_attr( isset( $args['class'] ) ? $args['class'] : '' ); ?>" data-cat="<?php echo esc_attr( $cats ); ?>">
	<header class="pme-review__head">
		<span class="pme-review__avatar" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $r['name'], 0, 1 ) ) ); ?></span>
		<span class="pme-review__who">
			<strong><?php echo esc_html( $r['name'] ); ?></strong>
			<small><?php echo esc_html( pme_review_date( $r['date'] ) ); ?></small>
		</span>
		<span class="pme-review__src" title="<?php esc_attr_e( 'Google review', 'pme-solar' ); ?>"><?php echo pme_icon( 'google' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Google review', 'pme-solar' ); ?></span></span>
	</header>
	<?php echo pme_stars(); // phpcs:ignore ?>
	<blockquote class="pme-review__text<?php echo $clamp ? ' is-clamped' : ''; ?>">
		<p><?php echo esc_html( $r['text'] ); ?></p>
	</blockquote>
	<?php if ( ! empty( $r['photo'] ) ) : ?>
		<button type="button" class="pme-review__photo" data-lb-src="<?php echo esc_url( pme_upload_url( $r['photo'] ) ); ?>" data-lb-caption="<?php echo esc_attr( sprintf( /* translators: %s name */ __( 'Photo shared by %s', 'pme-solar' ), $r['name'] ) ); ?>">
			<?php echo pme_img( $r['photo'], sprintf( /* translators: %s name */ __( 'Installation photo shared by %s', 'pme-solar' ), $r['name'] ), array( 'size' => 'pme-card' ) ); // phpcs:ignore ?>
		</button>
	<?php endif; ?>
	<?php if ( $tags ) : ?>
		<footer class="pme-review__tags">
			<?php foreach ( $tags as $tag ) : ?>
				<span><?php echo esc_html( isset( $labels[ $tag ] ) ? $labels[ $tag ] : $tag ); ?></span>
			<?php endforeach; ?>
		</footer>
	<?php endif; ?>
</article>
