<?php
/**
 * PME Inner Pages: redesigned inner pages for the PME Solar child theme.
 *
 * Loaded from the child theme's functions.php with:
 *     require_once get_stylesheet_directory() . '/pme-inner/bootstrap.php';
 *
 * What it does
 * - Adds page templates (About, Contact, Service landing, Reviews, Our Work,
 *   Standard page) that you choose per page in the page editor, or apply from
 *   Appearance → PME Inner Pages. Pages keep their current look until you do.
 * - Uses the global header and footer from the "PME Solar Homepage Redesign"
 *   plugin, so the menu, phone number and footer stay editable in Global Sections.
 * - Everything is prefixed pmi_ / .pmi- so it never clashes with the plugin.
 *
 * Remove the require line (or this folder) to switch it all off; pages fall
 * back to the normal theme layout.
 *
 * @package PME_Inner
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'PMI_VERSION' ) ) {
	return;
}

define( 'PMI_VERSION', '1.0.5' );
define( 'PMI_DIR', __DIR__ );
define( 'PMI_URI', get_stylesheet_directory_uri() . '/' . basename( __DIR__ ) );

require PMI_DIR . '/inc/helpers.php';
require PMI_DIR . '/inc/icons.php';
require PMI_DIR . '/inc/setup.php';
require PMI_DIR . '/inc/schema.php';
if ( is_admin() ) {
	require PMI_DIR . '/inc/admin.php';
}
