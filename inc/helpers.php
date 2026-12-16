<?php
/**
 * Small helpers shared by the templates.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load a data file once and cache it.
 *
 * @param string $name File name in inc/data without extension.
 * @return array
 */
function pme_data( $name ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = PME_DIR . '/inc/data/' . $name . '.php';
		$data           = file_exists( $file ) ? require $file : array();
		$cache[ $name ] = apply_filters( 'pme_data_' . $name, $data );
	}
	return $cache[ $name ];
}

/**
 * Business setting with Customizer override.
 *
 * @param string $key Dot path, e.g. "google.count".
 * @return mixed
 */
function pme_biz( $key ) {
	$overrides = array(
		'google.rating' => 'pme_google_rating',
		'google.count'  => 'pme_google_count',
		'google.checked'=> 'pme_google_checked',
		'forms.quote'   => 'pme_form_quote',
		'forms.contact' => 'pme_form_contact',
		'gtm'           => 'pme_gtm_id',
	);
	if ( isset( $overrides[ $key ] ) ) {
		$mod = get_theme_mod( $overrides[ $key ], null );
		if ( null !== $mod && '' !== $mod ) {
			return $mod;
		}
	}
	$value = pme_data( 'business' );
	foreach ( explode( '.', $key ) as $part ) {
		if ( ! is_array( $value ) || ! array_key_exists( $part, $value ) ) {
			return '';
		}
		$value = $value[ $part ];
	}
	return $value;
}

/** Echo an escaped business value. */
function pme_e( $key ) {
	echo esc_html( pme_biz( $key ) );
}

/**
 * URL of a file in wp-content/uploads.
 *
 * @param string $path Path relative to the uploads folder, e.g. 2025/09/Solar.png.
 */
function pme_upload_url( $path ) {
	$uploads = wp_get_upload_dir();
	return trailingslashit( $uploads['baseurl'] ) . ltrim( $path, '/' );
}

/** Site-relative link that respects the WordPress home URL. */
function pme_url( $path ) {
	if ( preg_match( '#^(https?:|mailto:|tel:|\#)#', $path ) ) {
		return $path;
	}
	return home_url( $path );
}

/**
 * Responsive image from an uploads path.
 * Uses the Media Library attachment (srcset, width/height) when it can find one.
 *
 * @param string $path  Uploads-relative path.
 * @param string $alt   Alt text.
 * @param array  $args  size, class, eager, sizes.
 * @return string HTML.
 */
function pme_img( $path, $alt = '', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'size'  => 'large',
			'class' => '',
			'eager' => false,
			'sizes' => '',
		)
	);

	static $ids = array();
	$url = pme_upload_url( $path );
	if ( ! isset( $ids[ $url ] ) ) {
		$cached      = wp_cache_get( 'pme_att_' . md5( $url ), 'pme' );
		$ids[ $url ] = false !== $cached ? (int) $cached : attachment_url_to_postid( $url );
		wp_cache_set( 'pme_att_' . md5( $url ), $ids[ $url ], 'pme', DAY_IN_SECONDS );
	}
	$id = $ids[ $url ];

	$attr = array(
		'class'    => $args['class'],
		'alt'      => $alt,
		'decoding' => 'async',
		'loading'  => $args['eager'] ? 'eager' : 'lazy',
	);
	if ( $args['eager'] ) {
		$attr['fetchpriority'] = 'high';
	}
	if ( $args['sizes'] ) {
		$attr['sizes'] = $args['sizes'];
	}

	if ( $id ) {
		return wp_get_attachment_image( $id, $args['size'], false, $attr );
	}

	$html = '<img src="' . esc_url( $url ) . '"';
	foreach ( $attr as $k => $v ) {
		if ( '' !== $v || 'alt' === $k ) {
			$html .= ' ' . $k . '="' . esc_attr( $v ) . '"';
		}
	}
	return $html . '>';
}

/**
 * Button markup. Variants: primary, ghost, light, dark, link.
 */
function pme_button( $label, $url, $variant = 'primary', $icon = 'arrow', $extra = '' ) {
	$is_tel = 0 === strpos( $url, 'tel:' );
	$icon   = $is_tel && 'arrow' === $icon ? 'phone' : $icon;
	return sprintf(
		'<a class="pme-btn pme-btn--%1$s %5$s" href="%2$s"><span>%3$s</span>%4$s</a>',
		esc_attr( $variant ),
		esc_url( pme_url( $url ) ),
		esc_html( $label ),
		$icon ? '<span class="pme-btn__icon" aria-hidden="true">' . pme_icon( $icon ) . '</span>' : '',
		esc_attr( $extra )
	);
}

/** Five filled stars. */
function pme_stars( $label = true ) {
	$out = '<span class="pme-stars"' . ( $label ? ' role="img" aria-label="' . esc_attr__( '5 out of 5 stars', 'pme-solar' ) . '"' : ' aria-hidden="true"' ) . '>';
	for ( $i = 0; $i < 5; $i++ ) {
		$out .= pme_icon( 'star' );
	}
	return $out . '</span>';
}

/** Human date from YYYY-MM or YYYY. */
function pme_review_date( $date ) {
	if ( preg_match( '/^(\d{4})-(\d{2})$/', $date, $m ) ) {
		return date_i18n( 'F Y', mktime( 0, 0, 0, (int) $m[2], 1, (int) $m[1] ) );
	}
	return $date;
}

/**
 * Filter reviews.
 *
 * @param array $args tags, featured, limit, photos.
 */
function pme_reviews( $args = array() ) {
	$args    = wp_parse_args( $args, array( 'tags' => array(), 'featured' => null, 'limit' => 0 ) );
	$reviews = pme_data( 'reviews' );

	if ( $args['tags'] ) {
		$reviews = array_filter(
			$reviews,
			function ( $r ) use ( $args ) {
				return (bool) array_intersect( $args['tags'], $r['services'] );
			}
		);
	}
	if ( null !== $args['featured'] ) {
		$reviews = array_filter(
			$reviews,
			function ( $r ) use ( $args ) {
				return ! empty( $r['featured'] ) === $args['featured'];
			}
		);
	}
	$reviews = array_values( $reviews );
	return $args['limit'] ? array_slice( $reviews, 0, $args['limit'] ) : $reviews;
}

/**
 * Projects filtered by category (main or tag).
 */
function pme_projects( $category = '', $limit = 0 ) {
	$items = pme_data( 'projects' );
	if ( $category ) {
		$items = array_values(
			array_filter(
				$items,
				function ( $p ) use ( $category ) {
					return $p['category'] === $category || in_array( $category, $p['tags'], true );
				}
			)
		);
	}
	return $limit ? array_slice( $items, 0, $limit ) : $items;
}

/** Category labels for galleries and reviews. */
function pme_category_labels() {
	return array(
		'solar'      => __( 'Solar', 'pme-solar' ),
		'battery'    => __( 'Battery storage', 'pme-solar' ),
		'electrical' => __( 'Electrical', 'pme-solar' ),
		'ev'         => __( 'EV chargers', 'pme-solar' ),
		'commercial' => __( 'Commercial', 'pme-solar' ),
		'hotwater'   => __( 'Hot water', 'pme-solar' ),
		'inverter'   => __( 'Inverters', 'pme-solar' ),
		'repair'     => __( 'Repairs', 'pme-solar' ),
	);
}

/** Render a template part with arguments. */
function pme_part( $slug, $args = array() ) {
	get_template_part( 'template-parts/' . $slug, null, $args );
}

/**
 * Contact Form 7 form, or a fallback if the plugin is missing.
 *
 * @param string $which quote|contact.
 */
function pme_form( $which = 'quote' ) {
	$id = (int) pme_biz( 'forms.' . $which );
	if ( $id && shortcode_exists( 'contact-form-7' ) ) {
		echo do_shortcode( '[contact-form-7 id="' . $id . '"]' );
		return;
	}
	printf(
		'<p class="pme-form-fallback">%s <a href="%s">%s</a> %s <a href="%s">%s</a>.</p>',
		esc_html__( 'Call us on', 'pme-solar' ),
		esc_url( pme_biz( 'phone_href' ) ),
		esc_html( pme_biz( 'phone' ) ),
		esc_html__( 'or email', 'pme-solar' ),
		esc_url( 'mailto:' . pme_biz( 'email' ) ),
		esc_html( pme_biz( 'email' ) )
	);
}

/** Is the current request for this exact path? */
function pme_is_current( $url ) {
	$request = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$current = trailingslashit( (string) wp_parse_url( $request, PHP_URL_PATH ) );
	$target  = trailingslashit( wp_parse_url( pme_url( $url ), PHP_URL_PATH ) ?: '/' );
	return $current === $target;
}
