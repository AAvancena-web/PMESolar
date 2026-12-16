<?php
/**
 * Photo gallery with optional category filter and lightbox.
 *
 * Args: items[], filter (bool), layout (masonry|grid|strip), captions (bool), id.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args(
	$args,
	array(
		'items'    => pme_projects(),
		'filter'   => false,
		'layout'   => 'masonry',
		'captions' => true,
		'id'       => 'gallery',
	)
);

if ( ! $a['items'] ) {
	return;
}

$labels = pme_category_labels();
$used   = array();
foreach ( $a['items'] as $item ) {
	$used[ $item['category'] ] = true;
	foreach ( $item['tags'] as $tag ) {
		$used[ $tag ] = true;
	}
}
?>
<div class="pme-gallery-wrap" id="<?php echo esc_attr( $a['id'] ); ?>" data-gallery>
	<?php if ( $a['filter'] && count( $used ) > 1 ) : ?>
		<div class="pme-filter" role="group" aria-label="<?php esc_attr_e( 'Filter projects', 'pme-solar' ); ?>">
			<button type="button" class="is-active" aria-pressed="true" data-filter="all"><?php esc_html_e( 'All work', 'pme-solar' ); ?> <span><?php echo count( $a['items'] ); ?></span></button>
			<?php foreach ( $labels as $key => $label ) : ?>
				<?php if ( isset( $used[ $key ] ) ) : ?>
					<?php
					$n = count(
						array_filter(
							$a['items'],
							function ( $p ) use ( $key ) {
								return $p['category'] === $key || in_array( $key, $p['tags'], true );
							}
						)
					);
					?>
					<button type="button" aria-pressed="false" data-filter="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?> <span><?php echo (int) $n; ?></span></button>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<ul class="pme-gallery pme-gallery--<?php echo esc_attr( $a['layout'] ); ?>">
		<?php foreach ( $a['items'] as $item ) : ?>
			<?php
			$cats  = array_merge( array( $item['category'] ), $item['tags'] );
			$label = isset( $labels[ $item['category'] ] ) ? $labels[ $item['category'] ] : '';
			$cap   = $item['title'] . ( $item['location'] ? ' · ' . $item['location'] : '' );
			if ( ! empty( $item['credit'] ) ) {
				$cap .= ' · ' . $item['credit'];
			}
			?>
			<li class="pme-gallery__item" data-cat="<?php echo esc_attr( implode( ' ', $cats ) ); ?>">
				<button type="button" class="pme-gallery__btn" data-lb-src="<?php echo esc_url( pme_upload_url( $item['img'] ) ); ?>" data-lb-caption="<?php echo esc_attr( $cap ); ?>">
					<?php echo pme_img( $item['img'], $item['title'], array( 'size' => 'large', 'sizes' => '(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 33vw' ) ); // phpcs:ignore ?>
					<span class="pme-gallery__zoom" aria-hidden="true"><?php echo pme_icon( 'expand' ); // phpcs:ignore ?></span>
					<?php if ( $a['captions'] ) : ?>
						<span class="pme-gallery__cap">
							<?php if ( $label ) : ?><small><?php echo esc_html( $label ); ?><?php echo 'customer' === ( $item['source'] ?? '' ) ? ' · ' . esc_html__( 'Customer photo', 'pme-solar' ) : ''; ?></small><?php endif; ?>
							<strong><?php echo esc_html( $item['title'] ); ?></strong>
							<?php if ( $item['location'] ) : ?><em><?php echo pme_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( $item['location'] ); ?></em><?php endif; ?>
						</span>
					<?php endif; ?>
				</button>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
