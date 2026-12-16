<?php
/**
 * Service landing page: /electrical-maintenance-perth/
 * Content lives in inc/data/services.php.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

get_header();
pme_part( 'service-landing', array( 'slug' => 'electrical-maintenance-perth' ) );
get_footer();
