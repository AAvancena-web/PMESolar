<?php
/**
 * PME Solar theme.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

define( 'PME_VERSION', '2.0.0' );
define( 'PME_DIR', get_template_directory() );
define( 'PME_URI', get_template_directory_uri() );

require PME_DIR . '/inc/helpers.php';
require PME_DIR . '/inc/icons.php';
require PME_DIR . '/inc/setup.php';
require PME_DIR . '/inc/customizer.php';
require PME_DIR . '/inc/schema.php';
