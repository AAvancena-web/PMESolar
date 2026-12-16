<?php
/**
 * Theme set-up, assets and housekeeping.
 *
 * @package PME_Solar
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'pme-solar', PME_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 300, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );

		register_nav_menus(
			array(
				'footer' => __( 'Footer links (optional)', 'pme-solar' ),
			)
		);

		add_image_size( 'pme-card', 800, 600, true );
		add_image_size( 'pme-hero', 1920, 1080, false );
	}
);

/**
 * Styles and scripts.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'pme-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'pme-main', PME_URI . '/assets/css/main.css', array(), PME_VERSION );
		wp_enqueue_script( 'pme-main', PME_URI . '/assets/js/main.js', array(), PME_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

/** Preconnect for Google Fonts. */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

/** Body classes for page types. */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'pme';
		if ( is_page() ) {
			$slug = get_post_field( 'post_name', get_queried_object_id() );
			if ( isset( pme_data( 'services' )[ $slug ] ) ) {
				$classes[] = 'pme-service-page';
			}
		}
		return $classes;
	}
);

/**
 * Google Tag Manager. Kept from the live site.
 * If a plugin already adds GTM, clear the ID in the Customizer to avoid double tracking.
 */
add_action(
	'wp_head',
	function () {
		$id = pme_biz( 'gtm' );
		if ( ! $id || ! preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ) {
			return;
		}
		printf(
			"<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');</script>\n",
			esc_js( $id )
		);
	},
	1
);
add_action(
	'wp_body_open',
	function () {
		$id = pme_biz( 'gtm' );
		if ( ! $id || ! preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ) {
			return;
		}
		printf( '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>', esc_attr( $id ) );
	}
);

/**
 * Create the new pages (Reviews, Our Work) when the theme is switched on,
 * so their URLs work without any admin set-up. Existing pages are never changed.
 */
function pme_create_pages() {
	$pages = array(
		'reviews'  => array( 'Customer Reviews', 'Read what Perth homeowners and businesses say about PME Solar.' ),
		'our-work' => array( 'Our Work', 'Solar, battery, EV charger and electrical projects completed by PME Solar.' ),
	);
	foreach ( $pages as $slug => $page ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $page[0],
				'post_excerpt' => $page[1],
				'post_content' => '',
			)
		);
	}
}
add_action( 'after_switch_theme', 'pme_create_pages' );

/** Send /projects/ to /our-work/. */
add_action(
	'template_redirect',
	function () {
		if ( is_404() ) {
			$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
			if ( 'projects' === $path ) {
				wp_safe_redirect( home_url( '/our-work/' ), 301 );
				exit;
			}
		}
	}
);

/**
 * Meta descriptions for the theme's own pages when Yoast (or another SEO
 * plugin) hasn't got one. Yoast stays in charge whenever it's active.
 */
add_action(
	'wp_head',
	function () {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( 'AIOSEO\\Plugin\\AIOSEO' ) ) {
			return;
		}
		$desc = '';
		if ( is_front_page() ) {
			$desc = 'Solar panels, battery storage, EV chargers and electrical services for Perth homes and businesses. Licensed electrical contractor EC 12233 with 15+ years of experience.';
		} elseif ( is_page() ) {
			$slug     = get_post_field( 'post_name', get_queried_object_id() );
			$services = pme_data( 'services' );
			$map      = array(
				'about-us' => 'Family-owned Perth solar and electrical company led by founder Marvin Wiley. Licensed EC 12233, Solar Accreditation Australia installers, 15+ years of experience.',
				'contact'  => 'Contact PME Solar for a free quote on solar, batteries, EV chargers and electrical work across Perth and surrounds. Call 0428 146 868.',
				'reviews'  => 'Read genuine Google reviews from PME Solar customers across Perth and the Peel region.',
				'our-work' => 'See solar, battery, EV charger and electrical projects completed by the PME Solar team.',
			);
			if ( isset( $services[ $slug ] ) ) {
				$desc = $services[ $slug ]['lead'];
			} elseif ( isset( $map[ $slug ] ) ) {
				$desc = $map[ $slug ];
			} elseif ( has_excerpt() ) {
				$desc = get_the_excerpt();
			}
		}
		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
		}
	},
	2
);

/** Keep the editor's content width sensible for default pages. */
if ( ! isset( $content_width ) ) {
	$content_width = 820;
}
