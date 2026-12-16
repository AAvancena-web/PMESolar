<?php
/**
 * Customizer: values the owner may want to change without editing code.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'pme_settings',
			array(
				'title'       => __( 'PME Solar Settings', 'pme-solar' ),
				'priority'    => 30,
				'description' => __( 'Leave a field blank to use the default from inc/data/business.php.', 'pme-solar' ),
			)
		);

		$fields = array(
			'pme_google_rating'  => array( __( 'Google rating (e.g. 5.0)', 'pme-solar' ), 'sanitize_text_field', 'text' ),
			'pme_google_count'   => array( __( 'Google review count', 'pme-solar' ), 'absint', 'number' ),
			'pme_google_checked' => array( __( 'Date the rating was last checked', 'pme-solar' ), 'sanitize_text_field', 'text' ),
			'pme_form_quote'     => array( __( 'Quote form ID (Contact Form 7)', 'pme-solar' ), 'absint', 'number' ),
			'pme_form_contact'   => array( __( 'Contact form ID (Contact Form 7)', 'pme-solar' ), 'absint', 'number' ),
			'pme_gtm_id'         => array( __( 'Google Tag Manager ID. Enter "off" to disable.', 'pme-solar' ), 'sanitize_text_field', 'text' ),
		);

		foreach ( $fields as $id => $field ) {
			$wp_customize->add_setting( $id, array( 'sanitize_callback' => $field[1], 'default' => '' ) );
			$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'pme_settings', 'type' => $field[2] ) );
		}
	}
);
