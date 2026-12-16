<?php
/**
 * Structured data that Yoast doesn't already provide:
 * - Electrician (LocalBusiness) details on every page.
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
function pme_register_faqs( $faqs ) {
	$GLOBALS['pme_faqs'] = array_merge( isset( $GLOBALS['pme_faqs'] ) ? $GLOBALS['pme_faqs'] : array(), $faqs );
}

add_action(
	'wp_footer',
	function () {
		$graph = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Electrician',
			'@id'         => home_url( '/#business' ),
			'name'        => pme_biz( 'trading_name' ),
			'legalName'   => pme_biz( 'legal_name' ),
			'url'         => home_url( '/' ),
			'telephone'   => pme_biz( 'phone_intl' ),
			'email'       => pme_biz( 'email' ),
			'image'       => pme_upload_url( pme_biz( 'logo' ) ),
			'logo'        => pme_upload_url( pme_biz( 'logo' ) ),
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => pme_biz( 'street' ),
				'addressLocality' => pme_biz( 'locality' ),
				'addressRegion'   => pme_biz( 'region' ),
				'postalCode'      => pme_biz( 'postcode' ),
				'addressCountry'  => 'AU',
			),
			'areaServed'  => pme_biz( 'service_area' ),
			'openingHours'=> pme_biz( 'hours_schema' ),
			'sameAs'      => array_values( array_filter( array( pme_biz( 'social.facebook' ), pme_biz( 'google.profile_url' ) ) ) ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";

		if ( ! empty( $GLOBALS['pme_faqs'] ) ) {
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
					$GLOBALS['pme_faqs']
				),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}
	},
	20
);
