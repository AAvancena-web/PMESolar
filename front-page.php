<?php
/**
 * Front page. Always uses the homepage layout, even if the page template
 * assignment is lost when switching themes.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

if ( 'posts' === get_option( 'show_on_front' ) ) {
	require get_index_template();
	return;
}

require PME_DIR . '/pme-homepage-template.php';
