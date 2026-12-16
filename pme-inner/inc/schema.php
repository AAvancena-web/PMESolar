<?php
/**
 * Structured data that Yoast doesn't already provide:
 * - Electrician (LocalBusiness) details on the redesigned pages.
 * - FAQPage on pages that show FAQs.
 *
 * Review/AggregateRating markup is deliberately left out: Google does not show
 * star snippets for reviews a business publishes about itself, and the reviews
 * live on Google already.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

/** FAQs collected while the page renders. */
function pmi_register_faqs( $faqs ) {
	$GLOBALS['pmi_faqs'] = array_merge( isset( $GLOBALS['pmi_faqs'] ) ? $GLOBALS['pmi_faqs'] : array(), $faqs );
}

add_action(
	'wp_footer',
	function () {
		if ( ! pmi_is_inner() ) {
			return;
		}
		$graph = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Electrician',
			'@id'         => home_url( '/#business' ),
			'name'        => pmi_biz( 'trading_name' ),
			'legalName'   => pmi_biz( 'legal_name' ),
			'url'         => home_url( '/' ),
			'telephone'   => pmi_biz( 'phone_intl' ),
			'email'       => pmi_biz( 'email' ),
			'image'       => pmi_upload_url( pmi_biz( 'logo' ) ),
			'logo'        => pmi_upload_url( pmi_biz( 'logo' ) ),
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => pmi_biz( 'street' ),
				'addressLocality' => pmi_biz( 'locality' ),
				'addressRegion'   => pmi_biz( 'region' ),
				'postalCode'      => pmi_biz( 'postcode' ),
				'addressCountry'  => 'AU',
			),
			'areaServed'  => pmi_biz( 'service_area' ),
			'openingHours'=> pmi_biz( 'hours_schema' ),
			'sameAs'      => array_values( array_filter( array( pmi_biz( 'social.facebook' ), pmi_biz( 'google.profile_url' ) ) ) ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";

		if ( ! empty( $GLOBALS['pmi_faqs'] ) ) {
			$faq = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					function ( $f ) {
						return array(
							'@type'          => 'Question',
							'name'           => $f['q'],
							'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f['a'] ),
						);
					},
					$GLOBALS['pmi_faqs']
				),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}
	},
	20
);
