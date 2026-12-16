<?php
/**
 * One review card.
 *
 * Args: review (array), clamp (bool), class, with_photo (bool).
 * With with_photo, the card leads with the review's 'card_photo'
 * (see pme_reviews_with_photos()).
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$r      = $args['review'];
$clamp  = ! empty( $args['clamp'] );
$labels = pme_category_labels();
$tags   = array_slice( $r['services'], 0, 2 );
$cats   = implode( ' ', $r['services'] );
$photo  = ! empty( $args['with_photo'] ) && ! empty( $r['card_photo'] ) ? $r['card_photo'] : null;

$own   = pme_review_photos( $r );
$extra = $photo && ! empty( $photo['customer'] ) ? array_slice( $own, 1 ) : array();

// Customer photo shown inside the card when the card isn't photo-led.
if ( ! $photo && $own ) {
	$extra  = array_slice( $own, 1 );
	$inline = array(
		'img'   => $own[0],
		'alt'   => sprintf( /* translators: %s name */ __( 'Installation photo shared by %s', 'pme-solar' ), $r['name'] ),
		'label' => __( 'Customer photo', 'pme-solar' ),
	);
}
?>
<article class="pme-review<?php echo $photo ? ' pme-review--photo' : ''; ?> <?php echo esc_attr( isset( $args['class'] ) ? $args['class'] : '' ); ?>" data-cat="<?php echo esc_attr( $cats ); ?>">
	<?php if ( $photo ) : ?>
		<button type="button" class="pme-review__media" data-lb-src="<?php echo esc_url( pme_upload_url( $photo['img'] ) ); ?>" data-lb-caption="<?php echo esc_attr( $photo['label'] . ' · ' . $r['name'] ); ?>">
			<?php echo pme_img( $photo['img'], $photo['alt'], array( 'size' => 'pme-card', 'sizes' => '(max-width: 700px) 85vw, 420px' ) ); // phpcs:ignore ?>
			<span class="pme-review__media-label<?php echo ! empty( $photo['customer'] ) ? ' is-customer' : ''; ?>"><?php echo pme_icon( ! empty( $photo['customer'] ) ? 'camera' : 'check' ); // phpcs:ignore ?><?php echo esc_html( $photo['label'] ); ?></span>
			<?php if ( $extra ) : ?><span class="pme-review__media-count"><?php echo esc_html( '+' . count( $extra ) ); ?></span><?php endif; ?>
		</button>
	<?php endif; ?>
	<?php foreach ( $extra as $i => $img ) : ?>
		<button type="button" hidden data-lb-src="<?php echo esc_url( pme_upload_url( $img ) ); ?>" data-lb-caption="<?php echo esc_attr( __( 'Customer photo', 'pme-solar' ) . ' · ' . $r['name'] ); ?>"><span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: 1 number 2 name */ __( 'Photo %1$d from %2$s', 'pme-solar' ), $i + 2, $r['name'] ) ); ?></span></button>
	<?php endforeach; ?>

	<div class="pme-review__body">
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
		<?php if ( ! empty( $inline ) ) : ?>
			<button type="button" class="pme-review__photo" data-lb-src="<?php echo esc_url( pme_upload_url( $inline['img'] ) ); ?>" data-lb-caption="<?php echo esc_attr( $inline['label'] . ' · ' . $r['name'] ); ?>">
				<?php echo pme_img( $inline['img'], $inline['alt'], array( 'size' => 'pme-card' ) ); // phpcs:ignore ?>
				<span class="pme-review__media-label is-customer"><?php echo pme_icon( 'camera' ); // phpcs:ignore ?><?php echo esc_html( $inline['label'] ); ?></span>
			</button>
		<?php endif; ?>
		<?php if ( $tags ) : ?>
			<footer class="pme-review__tags">
				<?php foreach ( $tags as $tag ) : ?>
					<span><?php echo esc_html( isset( $labels[ $tag ] ) ? $labels[ $tag ] : $tag ); ?></span>
				<?php endforeach; ?>
			</footer>
		<?php endif; ?>
	</div>
</article>
