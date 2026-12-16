<?php
/**
 * Template: PME Inner — Service landing page.
 * Content comes from inc/data/services.php, keyed by the page slug
 * (e.g. solar-systems-installer-perth). Pages without an entry there
 * fall back to the Standard page layout with their existing content.
 *
 * @package PME_Inner
 */

defined( 'ABSPATH' ) || exit;

$pmi_slug = get_post_field( 'post_name', get_queried_object_id() );

if ( ! isset( pmi_data( 'services' )[ $pmi_slug ] ) ) {
	require PMI_DIR . '/templates/standard.php';
	return;
}

pmi_shell_open();
pmi_part( 'service-landing', array( 'slug' => $pmi_slug ) );
pmi_shell_close();
