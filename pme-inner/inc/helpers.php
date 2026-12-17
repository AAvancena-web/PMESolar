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
function pmi_data( $name ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = PMI_DIR . '/inc/data/' . $name . '.php';
		$data           = file_exists( $file ) ? require $file : array();
		$cache[ $name ] = apply_filters( 'pmi_data_' . $name, $data );
	}
	return $cache[ $name ];
}

/**
 * Business setting with Customizer override.
 *
 * @param string $key Dot path, e.g. "google.count".
 * @return mixed
 */
function pmi_biz( $key ) {
	$overrides = array(
		'google.rating' => 'pmi_google_rating',
		'google.count'  => 'pmi_google_count',
		'google.checked'=> 'pmi_google_checked',
		'forms.quote'   => 'pmi_form_quote',
		'forms.contact' => 'pmi_form_contact',
	);
	if ( isset( $overrides[ $key ] ) ) {
		$mod = get_theme_mod( $overrides[ $key ], null );
		if ( null !== $mod && '' !== $mod ) {
			return $mod;
		}
	}
	$value = pmi_data( 'business' );
	foreach ( explode( '.', $key ) as $part ) {
		if ( ! is_array( $value ) || ! array_key_exists( $part, $value ) ) {
			return '';
		}
		$value = $value[ $part ];
	}
	return $value;
}

/** Echo an escaped business value. */
function pmi_e( $key ) {
	echo esc_html( pmi_biz( $key ) );
}

/**
 * URL of a file in wp-content/uploads.
 *
 * @param string $path Path relative to the uploads folder, e.g. 2025/09/Solar.png.
 */
function pmi_upload_url( $path ) {
	if ( 0 === strpos( $path, 'reviews/' ) ) {
		return PMI_URI . '/assets/' . $path; // Drop-in review photos inside this folder.
	}
	$uploads = wp_get_upload_dir();
	return trailingslashit( $uploads['baseurl'] ) . ltrim( $path, '/' );
}

/** Site-relative link that respects the WordPress home URL. */
function pmi_url( $path ) {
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
function pmi_img( $path, $alt = '', $args = array() ) {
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
	$url = pmi_upload_url( $path );
	if ( ! isset( $ids[ $url ] ) ) {
		$cached      = wp_cache_get( 'pmi_att_' . md5( $url ), 'pme' );
		$ids[ $url ] = false !== $cached ? (int) $cached : attachment_url_to_postid( $url );
		wp_cache_set( 'pmi_att_' . md5( $url ), $ids[ $url ], 'pme', DAY_IN_SECONDS );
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
function pmi_button( $label, $url, $variant = 'primary', $icon = 'arrow', $extra = '' ) {
	$is_tel = 0 === strpos( $url, 'tel:' );
	$icon   = $is_tel && 'arrow' === $icon ? 'phone' : $icon;

	// Use the homepage plugin's own button so every CTA on the site looks the same:
	// orange primary, navy dark (on light backgrounds), white light (on dark backgrounds).
	$map = array(
		'primary'       => 'primary',
		'dark'          => 'dark',
		'ghost'         => 'dark',
		'link'          => 'dark',
		'outline'       => 'dark',
		'light'         => 'light',
		'outline-light' => 'light',
	);
	if ( function_exists( 'pme_button' ) && ! $extra ) {
		ob_start();
		pme_button( $label, pmi_url( $url ), isset( $map[ $variant ] ) ? $map[ $variant ] : 'primary', in_array( $icon, array( 'arrow', 'phone' ), true ) ? $icon : 'arrow' );
		$html = trim( ob_get_clean() );
		if ( $html ) {
			if ( preg_match( '#^https?://#', $url ) && false === strpos( $url, wp_parse_url( home_url(), PHP_URL_HOST ) ) ) {
				$html = preg_replace( '/^<a /', '<a target="_blank" rel="noopener" ', $html );
			}
			return $html;
		}
	}

	return sprintf(
		'<a class="pmi-btn pmi-btn--%1$s %5$s" href="%2$s"><span>%3$s</span>%4$s</a>',
		esc_attr( $variant ),
		esc_url( pmi_url( $url ) ),
		esc_html( $label ),
		$icon ? '<span class="pmi-btn__icon" aria-hidden="true">' . pmi_icon( $icon ) . '</span>' : '',
		esc_attr( $extra )
	);
}

/** Title Case, keeping short joining words lower case (matches the homepage headings). */
function pmi_title_case( $text ) {
	$small = array( 'a', 'an', 'and', 'as', 'at', 'but', 'by', 'for', 'from', 'in', 'into', 'of', 'on', 'or', 'the', 'to', 'with', 'your', 'our' );
	$words = explode( ' ', $text );
	foreach ( $words as $i => $w ) {
		$lower = strtolower( $w );
		if ( $i > 0 && in_array( $lower, $small, true ) ) {
			continue;
		}
		$words[ $i ] = preg_replace_callback( '/^([^\p{L}]*)(\p{Ll})/u', function ( $m ) { return $m[1] . mb_strtoupper( $m[2] ); }, $w );
	}
	return implode( ' ', $words );
}

/**
 * Heading in the homepage style: Title Case with the last words in the orange gradient.
 * Pass a title that already contains <em> to choose the highlighted words yourself.
 */
function pmi_highlight( $title ) {
	if ( false !== strpos( $title, '<em>' ) ) {
		return $title;
	}
	$words = explode( ' ', pmi_title_case( trim( $title ) ) );
	$n     = count( $words ) >= 4 ? 2 : 1;
	if ( count( $words ) < 2 ) {
		return esc_html( $title );
	}
	$tail = array_splice( $words, -$n );
	return esc_html( implode( ' ', $words ) ) . ' <em>' . esc_html( implode( ' ', $tail ) ) . '</em>';
}

/**
 * Section heading using the homepage plugin's classes.
 * Full-width sections: centred, one full row. Content beside an image: align left.
 *
 * Args: eyebrow, title, lead, align (center|left), tag (h2|h3).
 */
function pmi_head( $args ) {
	$a = wp_parse_args( $args, array( 'eyebrow' => '', 'title' => '', 'lead' => '', 'align' => 'center', 'tag' => 'h2', 'class' => '' ) );
	$out  = '<div class="pme-head' . ( 'center' === $a['align'] ? ' pme-head--center' : '' ) . ' pmi-head pmi-head--' . esc_attr( $a['align'] ) . ' pmi-reveal ' . esc_attr( $a['class'] ) . '">';
	if ( $a['eyebrow'] ) {
		$out .= '<span class="pme-eyebrow"><span class="pme-eyebrow__icon">' . pmi_icon( 'bolt' ) . '</span>' . esc_html( $a['eyebrow'] ) . '</span>';
	}
	$out .= '<' . $a['tag'] . ' class="pme-title">' . wp_kses( pmi_highlight( $a['title'] ), array( 'em' => array(), 'br' => array() ) ) . '</' . $a['tag'] . '>';
	if ( $a['lead'] ) {
		$out .= '<p class="pme-lead">' . esc_html( $a['lead'] ) . '</p>';
	}
	return $out . '</div>';
}

/** CTA row placed after a full-width section's content. Each button: array( label, url, variant, icon ). */
function pmi_section_cta( $buttons ) {
	$out = '<div class="pme-btn-row pmi-section-cta pmi-reveal">';
	foreach ( $buttons as $b ) {
		$out .= pmi_button( $b[0], $b[1], isset( $b[2] ) ? $b[2] : 'primary', isset( $b[3] ) ? $b[3] : 'arrow' );
	}
	return $out . '</div>';
}

/** The homepage hero's trust row (Google rating plus licence and accreditation). */
function pmi_hero_trust() {
	$shield = '<svg class="pme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>';
	ob_start();
	?>
	<div class="pme-hero__trust pmi-hero__trust">
		<a class="pme-rating" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">
			<span class="pme-rating__g"><?php echo pmi_icon( 'google' ); // phpcs:ignore ?></span>
			<span class="pme-rating__text">
				<span><strong><?php esc_html_e( 'Excellent', 'pme-inner' ); ?></strong> <?php echo function_exists( 'pme_stars' ) ? pme_stars() : pmi_stars(); // phpcs:ignore ?></span>
				<?php echo esc_html( sprintf( /* translators: %s count */ __( 'Based on %s Google reviews', 'pme-inner' ), pmi_biz( 'google.count' ) ) ); ?>
			</span>
		</a>
		<div class="pme-hero__badge">
			<span class="pme-hero__badge-icon"><?php echo $shield; // phpcs:ignore ?></span>
			<span><strong><?php esc_html_e( 'Licensed and Insured', 'pme-inner' ); ?></strong><?php echo esc_html( sprintf( /* translators: %s licence */ __( 'Electrical Contractor %s', 'pme-inner' ), pmi_biz( 'licence' ) ) ); ?></span>
		</div>
		<div class="pme-hero__badge">
			<span class="pme-hero__badge-icon"><?php echo pmi_icon( 'badge' ); // phpcs:ignore ?></span>
			<span><strong><?php esc_html_e( 'Accredited Installers', 'pme-inner' ); ?></strong><?php pmi_e( 'accreditation' ); ?></span>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/** Five filled stars. */
function pmi_stars( $label = true ) {
	$out = '<span class="pmi-stars"' . ( $label ? ' role="img" aria-label="' . esc_attr__( '5 out of 5 stars', 'pme-inner' ) . '"' : ' aria-hidden="true"' ) . '>';
	for ( $i = 0; $i < 5; $i++ ) {
		$out .= pmi_icon( 'star' );
	}
	return $out . '</span>';
}

/** Human date from YYYY-MM or YYYY. */
function pmi_review_date( $date ) {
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
function pmi_reviews( $args = array() ) {
	$args    = wp_parse_args( $args, array( 'tags' => array(), 'featured' => null, 'limit' => 0 ) );
	$reviews = pmi_data( 'reviews' );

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
function pmi_projects( $category = '', $limit = 0 ) {
	$items = pmi_data( 'projects' );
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

/**
 * Give each review a photo for the review carousel.
 *
 * A customer-approved photo (the review's own 'photo') is always used first.
 * Otherwise the review is paired with a genuine PME job photo of the same kind
 * of work, rotating so photos don't repeat side by side. Cards label which is which.
 *
 * @param array $reviews Reviews.
 * @return array Reviews with a 'card_photo' key: [img, alt, label, customer].
 */
function pmi_reviews_with_photos( $reviews ) {
	$labels = pmi_category_labels();
	$used   = array();
	$map    = array(
		'ev'         => 'ev',
		'battery'    => 'battery',
		'hotwater'   => 'solar',
		'inverter'   => 'solar',
		'repair'     => 'electrical',
		'electrical' => 'electrical',
		'solar'      => 'solar',
	);
	$order  = array( 'ev', 'battery', 'hotwater', 'inverter', 'electrical', 'repair', 'solar' );

	foreach ( $reviews as &$r ) {
		$own = pmi_review_photos( $r );
		if ( $own ) {
			$r['card_photo'] = array(
				'img'      => $own[0],
				'alt'      => sprintf( /* translators: %s customer */ __( 'Installation photo shared by %s', 'pme-inner' ), $r['name'] ),
				'label'    => __( 'Customer photo', 'pme-inner' ),
				'customer' => true,
			);
			continue;
		}
		// Most specific service first (an EV or battery job before generic solar).
		$cat = 'solar';
		foreach ( $order as $key ) {
			if ( in_array( $key, $r['services'], true ) ) {
				$cat = $map[ $key ];
				break;
			}
		}
		$pool = pmi_projects( $cat );
		$fresh = array_filter(
			$pool,
			function ( $p ) use ( $used ) {
				return empty( $used[ $p['img'] ] );
			}
		);
		if ( ! $fresh ) {
			// Every photo of this type is already on show: use another genuine job photo instead of repeating.
			$pool = pmi_projects();
		}
		// Least-used photo in the pool.
		usort(
			$pool,
			function ( $a, $b ) use ( $used ) {
				return ( isset( $used[ $a['img'] ] ) ? $used[ $a['img'] ] : 0 ) - ( isset( $used[ $b['img'] ] ) ? $used[ $b['img'] ] : 0 );
			}
		);
		$pick                  = $pool[0];
		$used[ $pick['img'] ]  = ( isset( $used[ $pick['img'] ] ) ? $used[ $pick['img'] ] : 0 ) + 1;
		$r['card_photo']       = array(
			'img'      => $pick['img'],
			'alt'      => $pick['title'],
			'label'    => sprintf( /* translators: %s category */ __( 'PME installation · %s', 'pme-inner' ), isset( $labels[ $pick['category'] ] ) ? $labels[ $pick['category'] ] : '' ),
			'customer' => false,
		);
	}
	unset( $r );
	return $reviews;
}

/**
 * File-name prefix for a reviewer's drop-in photos, e.g. "Alesha M." → "alesha-m".
 */
function pmi_review_photo_slug( $name ) {
	return sanitize_title( $name );
}

/**
 * A review's customer photos.
 *
 * 1. Drop-in files in pme-inner/assets/reviews/ named after the reviewer:
 *    alesha-m-1.jpg, alesha-m-2.jpg … (jpg, jpeg, png or webp). No code changes needed.
 * 2. Media Library paths listed in the review's 'photos' (or the older 'photo').
 */
function pmi_review_photos( $r ) {
	static $folder = null;
	if ( null === $folder ) {
		$folder = array();
		foreach ( (array) glob( PMI_DIR . '/assets/reviews/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE ) as $file ) {
			$folder[] = basename( $file );
		}
		natsort( $folder );
	}

	$photos = array();
	$prefix = pmi_review_photo_slug( $r['name'] ) . '-';
	foreach ( $folder as $file ) {
		if ( 0 === strpos( strtolower( $file ), $prefix ) && preg_match( '/^\d+\./', substr( $file, strlen( $prefix ) ) ) ) {
			$photos[] = 'reviews/' . $file;
		}
	}
	if ( ! empty( $r['photo'] ) ) {
		$photos[] = $r['photo'];
	}
	if ( ! empty( $r['photos'] ) ) {
		$photos = array_merge( $photos, (array) $r['photos'] );
	}
	return array_values( array_unique( array_filter( $photos ) ) );
}

/** Category labels for galleries and reviews. */
function pmi_category_labels() {
	return array(
		'solar'      => __( 'Solar', 'pme-inner' ),
		'battery'    => __( 'Battery storage', 'pme-inner' ),
		'electrical' => __( 'Electrical', 'pme-inner' ),
		'ev'         => __( 'EV chargers', 'pme-inner' ),
		'commercial' => __( 'Commercial', 'pme-inner' ),
		'hotwater'   => __( 'Hot water', 'pme-inner' ),
		'inverter'   => __( 'Inverters', 'pme-inner' ),
		'repair'     => __( 'Repairs', 'pme-inner' ),
	);
}

/** Render a template part with arguments. */
function pmi_part( $slug, $args = array() ) {
	$file = PMI_DIR . '/templates/parts/' . $slug . '.php';
	if ( file_exists( $file ) ) {
		load_template( $file, false, $args );
	}
}

/**
 * Contact Form 7 form, or a fallback if the plugin is missing.
 *
 * @param string $which quote|contact.
 */
function pmi_form( $which = 'quote' ) {
	$id = (int) pmi_biz( 'forms.' . $which );
	if ( $id && shortcode_exists( 'contact-form-7' ) ) {
		echo do_shortcode( '[contact-form-7 id="' . $id . '"]' );
		return;
	}
	printf(
		'<p class="pmi-form-fallback">%s <a href="%s">%s</a> %s <a href="%s">%s</a>.</p>',
		esc_html__( 'Call us on', 'pme-inner' ),
		esc_url( pmi_biz( 'phone_href' ) ),
		esc_html( pmi_biz( 'phone' ) ),
		esc_html__( 'or email', 'pme-inner' ),
		esc_url( 'mailto:' . pmi_biz( 'email' ) ),
		esc_html( pmi_biz( 'email' ) )
	);
}

/** Is the current request for this exact path? */
function pmi_is_current( $url ) {
	$request = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$current = trailingslashit( (string) wp_parse_url( $request, PHP_URL_PATH ) );
	$target  = trailingslashit( wp_parse_url( pmi_url( $url ), PHP_URL_PATH ) ?: '/' );
	return $current === $target;
}
