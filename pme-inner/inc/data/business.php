<?php
/**
 * Core business facts used across the whole site.
 *
 * Everything here is taken from the current pmesolar.com.au site or the
 * public Google Business Profile. Update this one file when details change.
 * Rating, review count and form IDs can also be overridden in
 * Appearance → Customize → PME Solar Settings.
 */

defined( 'ABSPATH' ) || exit;

return array(
	'legal_name'    => 'Power Motive Electrical Pty Ltd',
	'trading_name'  => 'PME Solar',
	'licence'       => 'EC 12233',
	'licence_label' => 'Licensed Electrical Contractor EC 12233',
	'accreditation' => 'Solar Accreditation Australia',
	'experience'    => '15+',

	'phone'         => '0428 146 868',
	'phone_href'    => 'tel:0428146868',
	'phone_intl'    => '+61428146868',
	'email'         => 'info@pmesolar.com.au',

	'street'        => '109 Cowcher View',
	'locality'      => 'North Dandalup',
	'region'        => 'WA',
	'postcode'      => '6207',
	'address'       => '109 Cowcher View, North Dandalup WA 6207',
	'maps_url'      => 'https://www.google.com/maps/place/Power+Motive+Electrical%2F+PME+Solar/@-32.0390553,115.6318916,10z/data=!3m1!4b1!4m6!3m5!1s0x2a3283334cdfdbab:0xf3eabc6bbb95e1e6!8m2!3d-32.0400639!4d115.9615356!16s%2Fg%2F11dxg7b3ny',
	'map_query'     => '109 Cowcher View, North Dandalup WA 6207',

	// The website says 9am–5pm; Google currently shows opening at 8:30am. Make these match.
	'hours_label'   => 'Monday to Friday, 9am to 5pm',
	'hours_schema'  => array( 'Mo-Fr 09:00-17:00' ),

	'service_area'  => 'Perth metro, the Peel region and surrounding areas',
	// Add specific suburbs here if you want them listed on the Contact page.
	'service_area_list' => array(
		'Perth metro',
		'Peel region',
		'Surrounding areas of WA',
	),

	// Google Business Profile. Rating and count were checked on 17 December 2026.
	'google' => array(
		'rating'        => '5.0',
		'count'         => 129,
		'checked'       => '17 December 2026',
		'profile_url'   => 'https://maps.app.goo.gl/ejL9MBRqX6f2Xiq96',
		'reviews_url'   => 'https://www.google.com/maps/place/Power+Motive+Electrical%2F+PME+Solar/',
		'write_url'     => 'https://maps.app.goo.gl/ejL9MBRqX6f2Xiq96',
		// Optional: a review widget shortcode to show instead of the built-in review cards,
		// e.g. a Trustindex Business widget that displays customers' Google photos.
		// Leave empty to use the built-in cards (with photos from assets/reviews/).
		'widget_shortcode' => '',
	),

	'social' => array(
		'facebook' => 'https://www.facebook.com/pmesolar',
	),

	// Contact Form 7 IDs currently used on the live site.
	'forms' => array(
		'quote'   => 2533, // Short quote form (name, phone, email, suburb, message).
		'contact' => 204,  // Full enquiry form (service, phase, storeys, suburb, message).
	),

	// Google Tag Manager container currently on the live site.
	'gtm' => 'GTM-M5CH4TKJ',

	// Homepage figures carried over unchanged from the current homepage.
	// Please confirm they are still accurate.
	'stats' => array(
		array( 'value' => 15,   'suffix' => '+', 'label' => 'Years of experience' ),
		array( 'value' => 2156, 'suffix' => '',  'label' => 'Projects completed' ),
		array( 'value' => 2043, 'suffix' => '',  'label' => 'Happy clients' ),
		array( 'value' => 129,  'suffix' => '',  'label' => 'Five-star Google reviews' ),
	),

	'brands' => array(
		array( 'name' => 'Trina Solar', 'img' => '2024/01/brand1.jpg' ),
		array( 'name' => 'Partner brand', 'img' => '2024/01/download.png' ),
		array( 'name' => 'Partner brand', 'img' => '2024/01/brand3.jpg' ),
		array( 'name' => 'Partner brand', 'img' => '2024/01/brand4.jpg' ),
		array( 'name' => 'Partner brand', 'img' => '2024/01/download-1.png' ),
		array( 'name' => 'Jinko Solar', 'img' => '2024/01/jinlologo-1.jpg' ),
	),

	'logo' => '2024/01/site-logo.png',
);
