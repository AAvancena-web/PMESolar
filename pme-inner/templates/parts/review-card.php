<?php
/**
 * One review card.
 *
 * Args: review (array), clamp (bool), class, with_photo (bool).
 * With with_photo, the card leads with the review's 'card_photo'
 * (see pmi_reviews_with_photos()).
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$r      = $args['review'];
$clamp  = ! empty( $args['clamp'] );
$labels = pmi_category_labels();
$tags   = array_slice( $r['services'], 0, 2 );
$cats   = implode( ' ', $r['services'] );
$photo  = ! empty( $args['with_photo'] ) && ! empty( $r['card_photo'] ) ? $r['card_photo'] : null;

$own   = pmi_review_photos( $r );
$extra = $photo && ! empty( $photo['customer'] ) ? array_slice( $own, 1 ) : array();

// Customer photo shown inside the card when the card isn't photo-led.
if ( ! $photo && $own ) {
	$extra  = array_slice( $own, 1 );
	$inline = array(
		'img'   => $own[0],
		'alt'   => sprintf( /* translators: %s name */ __( 'Installation photo shared by %s', 'pme-inner' ), $r['name'] ),
		'label' => __( 'Customer photo', 'pme-inner' ),
	);
}
?>
<article class="pmi-review<?php echo $photo ? ' pmi-review--photo' : ''; ?> <?php echo esc_attr( isset( $args['class'] ) ? $args['class'] : '' ); ?>" data-cat="<?php echo esc_attr( $cats ); ?>">
	<?php if ( $photo ) : ?>
		<button type="button" class="pmi-review__media" data-lb-src="<?php echo esc_url( pmi_upload_url( $photo['img'] ) ); ?>" data-lb-caption="<?php echo esc_attr( $photo['label'] . ' · ' . $r['name'] ); ?>">
			<?php echo pmi_img( $photo['img'], $photo['alt'], array( 'size' => 'pmi-card', 'sizes' => '(max-width: 700px) 85vw, 420px' ) ); // phpcs:ignore ?>
			<span class="pmi-review__media-label<?php echo ! empty( $photo['customer'] ) ? ' is-customer' : ''; ?>"><?php echo pmi_icon( ! empty( $photo['customer'] ) ? 'camera' : 'check' ); // phpcs:ignore ?><?php echo esc_html( $photo['label'] ); ?></span>
			<?php if ( $extra ) : ?><span class="pmi-review__media-count"><?php echo esc_html( '+' . count( $extra ) ); ?></span><?php endif; ?>
		</button>
	<?php endif; ?>
	<?php foreach ( $extra as $i => $img ) : ?>
		<button type="button" hidden data-lb-src="<?php echo esc_url( pmi_upload_url( $img ) ); ?>" data-lb-caption="<?php echo esc_attr( __( 'Customer photo', 'pme-inner' ) . ' · ' . $r['name'] ); ?>"><span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: 1 number 2 name */ __( 'Photo %1$d from %2$s', 'pme-inner' ), $i + 2, $r['name'] ) ); ?></span></button>
	<?php endforeach; ?>

	<div class="pmi-review__body">
		<header class="pmi-review__head">
			<span class="pmi-review__avatar" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $r['name'], 0, 1 ) ) ); ?></span>
			<span class="pmi-review__who">
				<strong><?php echo esc_html( $r['name'] ); ?></strong>
				<small><?php echo esc_html( pmi_review_date( $r['date'] ) ); ?></small>
			</span>
			<span class="pmi-review__src" title="<?php esc_attr_e( 'Google review', 'pme-inner' ); ?>"><?php echo pmi_icon( 'google' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Google review', 'pme-inner' ); ?></span></span>
		</header>
		<?php echo pmi_stars(); // phpcs:ignore ?>
		<blockquote class="pmi-review__text<?php echo $clamp ? ' is-clamped' : ''; ?>">
			<p><?php echo esc_html( $r['text'] ); ?></p>
		</blockquote>
		<?php if ( ! empty( $inline ) ) : ?>
			<button type="button" class="pmi-review__photo" data-lb-src="<?php echo esc_url( pmi_upload_url( $inline['img'] ) ); ?>" data-lb-caption="<?php echo esc_attr( $inline['label'] . ' · ' . $r['name'] ); ?>">
				<?php echo pmi_img( $inline['img'], $inline['alt'], array( 'size' => 'pmi-card' ) ); // phpcs:ignore ?>
				<span class="pmi-review__media-label is-customer"><?php echo pmi_icon( 'camera' ); // phpcs:ignore ?><?php echo esc_html( $inline['label'] ); ?></span>
			</button>
		<?php endif; ?>
		<?php if ( $tags ) : ?>
			<footer class="pmi-review__tags">
				<?php foreach ( $tags as $tag ) : ?>
					<span><?php echo esc_html( isset( $labels[ $tag ] ) ? $labels[ $tag ] : $tag ); ?></span>
				<?php endforeach; ?>
			</footer>
		<?php endif; ?>
	</div>
</article>
