<?php
/**
 * Appearance → PME Inner Pages
 *
 * Lists the pages the redesign is meant for, shows which template each uses,
 * and switches them to (or back from) the new design. The previous template is
 * remembered, so "Revert" always restores exactly what was there before.
 *
 * @package PME_Inner
 */

defined( 'ABSPATH' ) || exit;

/** Pages the redesign is meant for: slug => [template, title used if the page must be created]. */
function pmi_recommended_pages() {
	$map = array(
		'about-us' => array( 'pmi-about.php', 'About Us' ),
		'contact'  => array( 'pmi-contact.php', 'Contact' ),
	);
	foreach ( array_keys( pmi_data( 'services' ) ) as $slug ) {
		$map[ $slug ] = array( 'pmi-service.php', '' );
	}
	$map['reviews']  = array( 'pmi-reviews.php', 'Customer Reviews' );
	$map['our-work'] = array( 'pmi-work.php', 'Our Work' );
	foreach ( pmi_data( 'nav' )['services'] as $group ) {
		foreach ( $group['children'] as $child ) {
			$slug = trim( $child['url'], '/' );
			if ( ! isset( $map[ $slug ] ) ) {
				$map[ $slug ] = array( 'pmi-standard.php', '' );
			}
		}
	}
	return $map;
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'PME Inner Pages', 'pme-inner' ), __( 'PME Inner Pages', 'pme-inner' ), 'edit_pages', 'pmi-pages', 'pmi_admin_screen' );
		// Hidden from the Appearance menu. The screen still opens at
		// wp-admin/themes.php?page=pmi-pages (to switch or revert pages).
		remove_submenu_page( 'themes.php', 'pmi-pages' );
	},
	99
);

/** Switch one page to a template, remembering the old one. */
function pmi_apply_template( $page_id, $template ) {
	$current = get_page_template_slug( $page_id );
	if ( $current === $template ) {
		return;
	}
	if ( '' === (string) get_post_meta( $page_id, '_pmi_prev_template', true ) ) {
		update_post_meta( $page_id, '_pmi_prev_template', $current ? $current : 'default' );
	}
	update_post_meta( $page_id, '_wp_page_template', $template );
}

/** Restore a page's previous template. */
function pmi_revert_template( $page_id ) {
	$prev = (string) get_post_meta( $page_id, '_pmi_prev_template', true );
	update_post_meta( $page_id, '_wp_page_template', $prev ? $prev : 'default' );
	delete_post_meta( $page_id, '_pmi_prev_template' );
}

add_action(
	'admin_post_pmi_pages',
	function () {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( esc_html__( 'You are not allowed to do that.', 'pme-inner' ) );
		}
		check_admin_referer( 'pmi_pages' );

		$do   = isset( $_POST['pmi_do'] ) ? sanitize_key( wp_unslash( $_POST['pmi_do'] ) ) : '';
		$slug = isset( $_POST['pmi_slug'] ) ? sanitize_title( wp_unslash( $_POST['pmi_slug'] ) ) : '';
		$map  = pmi_recommended_pages();
		$done = 0;

		$targets = 'apply_all' === $do || 'revert_all' === $do ? array_keys( $map ) : array( $slug );
		foreach ( $targets as $s ) {
			if ( ! isset( $map[ $s ] ) ) {
				continue;
			}
			$page = get_page_by_path( $s );
			if ( in_array( $do, array( 'apply', 'apply_all' ), true ) ) {
				if ( ! $page && $map[ $s ][1] ) {
					// New pages (Reviews, Our Work) are created as drafts so you can check them before publishing.
					$id = wp_insert_post(
						array(
							'post_type'   => 'page',
							'post_status' => 'draft',
							'post_name'   => $s,
							'post_title'  => $map[ $s ][1],
						)
					);
					$page = $id ? get_post( $id ) : null;
				}
				if ( $page ) {
					pmi_apply_template( $page->ID, $map[ $s ][0] );
					$done++;
				}
			} elseif ( in_array( $do, array( 'revert', 'revert_all' ), true ) && $page ) {
				if ( get_post_meta( $page->ID, '_pmi_prev_template', true ) || isset( pmi_templates()[ get_page_template_slug( $page->ID ) ] ) ) {
					pmi_revert_template( $page->ID );
					$done++;
				}
			}
		}

		// Clear LiteSpeed's page cache so the change shows straight away.
		do_action( 'litespeed_purge_all' );

		wp_safe_redirect( add_query_arg( array( 'page' => 'pmi-pages', 'pmi_done' => $done ), admin_url( 'themes.php' ) ) );
		exit;
	}
);

/** The admin screen. */
function pmi_admin_screen() {
	$map       = pmi_recommended_pages();
	$templates = pmi_templates();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'PME Inner Pages', 'pme-inner' ); ?></h1>
		<p style="max-width:760px"><?php esc_html_e( 'Switch pages to the redesigned layouts. Each page remembers its previous template, so "Revert" puts it back exactly as it was. The homepage, header and footer are not affected.', 'pme-inner' ); ?></p>
		<?php if ( isset( $_GET['pmi_done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p><?php echo esc_html( sprintf( /* translators: %d count */ __( 'Updated %d page(s). The page cache was cleared.', 'pme-inner' ), (int) $_GET['pmi_done'] ) ); // phpcs:ignore ?></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:16px 0;display:flex;gap:8px">
			<?php wp_nonce_field( 'pmi_pages' ); ?>
			<input type="hidden" name="action" value="pmi_pages">
			<button class="button button-primary" name="pmi_do" value="apply_all"><?php esc_html_e( 'Use the new design on all pages below', 'pme-inner' ); ?></button>
			<button class="button" name="pmi_do" value="revert_all" onclick="return confirm('<?php echo esc_js( __( 'Put every page below back to its previous template?', 'pme-inner' ) ); ?>')"><?php esc_html_e( 'Revert all', 'pme-inner' ); ?></button>
		</form>

		<table class="widefat striped" style="max-width:1100px">
			<thead><tr>
				<th><?php esc_html_e( 'Page', 'pme-inner' ); ?></th>
				<th><?php esc_html_e( 'Status', 'pme-inner' ); ?></th>
				<th><?php esc_html_e( 'Current template', 'pme-inner' ); ?></th>
				<th><?php esc_html_e( 'New design', 'pme-inner' ); ?></th>
				<th></th>
			</tr></thead>
			<tbody>
			<?php foreach ( $map as $slug => $row ) : ?>
				<?php
				$page    = get_page_by_path( $slug );
				$current = $page ? get_page_template_slug( $page->ID ) : '';
				$is_new  = isset( $templates[ $current ] );
				?>
				<tr>
					<td>
						<?php if ( $page ) : ?>
							<strong><a href="<?php echo esc_url( get_edit_post_link( $page->ID ) ); ?>"><?php echo esc_html( get_the_title( $page ) ); ?></a></strong><br>
							<a href="<?php echo esc_url( get_permalink( $page ) ); ?>" target="_blank">/<?php echo esc_html( $slug ); ?>/</a>
						<?php else : ?>
							<strong><?php echo esc_html( $row[1] ? $row[1] : $slug ); ?></strong><br><em><?php esc_html_e( 'Not created yet. Applying creates it as a draft.', 'pme-inner' ); ?></em>
						<?php endif; ?>
					</td>
					<td><?php echo $page ? esc_html( get_post_status_object( $page->post_status )->label ) : '–'; ?></td>
					<td><?php echo esc_html( $is_new ? $templates[ $current ]['label'] : ( $current && 'default' !== $current ? $current : __( 'Default (old design)', 'pme-inner' ) ) ); ?></td>
					<td><?php echo esc_html( $templates[ $row[0] ]['label'] ); ?></td>
					<td>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( 'pmi_pages' ); ?>
							<input type="hidden" name="action" value="pmi_pages">
							<input type="hidden" name="pmi_slug" value="<?php echo esc_attr( $slug ); ?>">
							<?php if ( $is_new ) : ?>
								<button class="button" name="pmi_do" value="revert"><?php esc_html_e( 'Revert', 'pme-inner' ); ?></button>
							<?php else : ?>
								<button class="button button-primary" name="pmi_do" value="apply"><?php esc_html_e( 'Use new design', 'pme-inner' ); ?></button>
							<?php endif; ?>
						</form>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p style="max-width:760px;margin-top:20px"><?php esc_html_e( 'Tip: add "Our Work" and "Reviews" to the header menu in Appearance → Menus (menu location "PME Header: Primary Menu").', 'pme-inner' ); ?></p>
	</div>
	<?php
}
