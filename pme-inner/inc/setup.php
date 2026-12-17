<?php
/**
 * Page templates, page shell, assets.
 *
 * @package PME_Inner
 */

defined( 'ABSPATH' ) || exit;

/**
 * Templates offered in the page editor's "Template" dropdown.
 * Key = value stored in _wp_page_template; file = in templates/.
 */
function pmi_templates() {
	return array(
		'pmi-about.php'    => array( 'label' => __( 'PME Inner: About', 'pme-inner' ), 'file' => 'about.php' ),
		'pmi-contact.php'  => array( 'label' => __( 'PME Inner: Contact', 'pme-inner' ), 'file' => 'contact.php' ),
		'pmi-service.php'  => array( 'label' => __( 'PME Inner: Service landing page', 'pme-inner' ), 'file' => 'service.php' ),
		'pmi-reviews.php'  => array( 'label' => __( 'PME Inner: Customer reviews', 'pme-inner' ), 'file' => 'reviews.php' ),
		'pmi-work.php'     => array( 'label' => __( 'PME Inner: Our work (portfolio)', 'pme-inner' ), 'file' => 'work.php' ),
		'pmi-standard.php' => array( 'label' => __( 'PME Inner: Standard page (keeps existing content)', 'pme-inner' ), 'file' => 'standard.php' ),
	);
}

add_filter(
	'theme_page_templates',
	function ( $templates ) {
		foreach ( pmi_templates() as $key => $t ) {
			$templates[ $key ] = $t['label'];
		}
		return $templates;
	}
);

/** Template key of the current request, or ''. */
function pmi_current_template() {
	static $key = null;
	if ( null !== $key ) {
		return $key;
	}
	$key = '';
	if ( is_singular( 'page' ) ) {
		$slug = get_page_template_slug( get_queried_object_id() );
		if ( isset( pmi_templates()[ $slug ] ) ) {
			$key = $slug;
		}
	}
	return $key;
}

/** Service template on a page without its own service content falls back to Standard. */
function pmi_uses_standard_fallback() {
	if ( 'pmi-service.php' !== pmi_current_template() ) {
		return false;
	}
	return ! isset( pmi_data( 'services' )[ get_post_field( 'post_name', get_queried_object_id() ) ] );
}

/** Is this request one of our templates? */
function pmi_is_inner() {
	return '' !== pmi_current_template();
}

add_filter(
	'template_include',
	function ( $template ) {
		$key = pmi_current_template();
		if ( $key ) {
			$file = PMI_DIR . '/templates/' . pmi_templates()[ $key ]['file'];
			if ( file_exists( $file ) ) {
				return $file;
			}
		}
		return $template;
	},
	100 // After the homepage plugin (99).
);

/**
 * Page shell. The PME homepage plugin prints its global header on
 * wp_body_open and its footer on wp_footer, so the templates only need a
 * clean document around their content.
 *
 * Note: the main element is deliberately NOT #content: the plugin restyles
 * everything inside #content for the old WPBakery pages. An empty #content
 * anchor is kept so the plugin's "Skip to content" link still works.
 */
function pmi_shell_open() {
	?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'pmi-page' ); ?>>
<?php wp_body_open(); ?>
<?php
	if ( ! function_exists( 'pme_use_global_layout' ) || ! pme_use_global_layout() ) {
		// Plugin missing or its global layout switched off: show a simple bar so the page is still usable.
		pmi_part( 'fallback-header' );
	}
	?>
<?php if ( 'pmi-standard.php' !== pmi_current_template() && ! pmi_uses_standard_fallback() ) : ?><div id="content" class="pmi-skip-target" tabindex="-1"></div><?php endif; ?>
<main id="pmi-main" class="pmi">
	<?php
}

/** Close the page shell. */
function pmi_shell_close() {
	echo '</main>';
	pmi_lightbox();
	wp_footer();
	echo "\n</body>\n</html>\n";
}

/** Image viewer used by galleries and review photos. */
function pmi_lightbox() {
	?>
<div class="pmi-lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image viewer', 'pme-inner' ); ?>">
	<button class="pmi-lightbox__close" type="button" data-lb-close><?php echo pmi_icon( 'close' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Close', 'pme-inner' ); ?></span></button>
	<button class="pmi-lightbox__nav pmi-lightbox__nav--prev" type="button" data-lb-prev><?php echo pmi_icon( 'arrow-left' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Previous image', 'pme-inner' ); ?></span></button>
	<figure class="pmi-lightbox__figure">
		<img src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="" data-lb-img>
		<figcaption data-lb-caption></figcaption>
	</figure>
	<button class="pmi-lightbox__nav pmi-lightbox__nav--next" type="button" data-lb-next><?php echo pmi_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Next image', 'pme-inner' ); ?></span></button>
</div>
	<?php
}

/**
 * Assets on our templates. The old theme and WPBakery stylesheets are switched
 * off here (as the homepage plugin does on the homepage), because these pages
 * don't use them. All other pages are untouched.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! pmi_is_inner() ) {
			return;
		}
		wp_enqueue_style( 'pmi-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'pmi-inner', PMI_URI . '/assets/css/pmi.css', array(), PMI_VERSION );
		wp_enqueue_script( 'pmi-inner', PMI_URI . '/assets/js/pmi.js', array(), PMI_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	},
	20
);

// The homepage plugin removes other stylesheets from the homepage, so print ours directly.
add_action(
	'wp_head',
	function () {
		if ( pmi_is_home_reviews() ) {
			printf( "<link rel='stylesheet' id='pmi-inner-css' href='%s' media='all' />\n", esc_url( PMI_URI . '/assets/css/pmi.css?ver=' . PMI_VERSION ) );
		}
	},
	99
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! pmi_is_inner() || ! apply_filters( 'pmi_dequeue_theme_styles', true ) ) {
			return;
		}
		$styles    = wp_styles();
		$theme_dir = content_url( 'themes/' );
		$blocked   = array( 'js_composer_front', 'js_composer_custom_css', 'wp-block-library-theme', 'chld_thm_cfg_child' );
		// Standard pages show existing WPBakery content, so keep its grid styles there.
		if ( 'pmi-standard.php' === pmi_current_template() || pmi_uses_standard_fallback() ) {
			$blocked = array_diff( $blocked, array( 'js_composer_front', 'js_composer_custom_css' ) );
		}
		foreach ( (array) $styles->queue as $handle ) {
			if ( 0 === strpos( $handle, 'pmi-' ) || 0 === strpos( $handle, 'pme-' ) ) {
				continue;
			}
			$src = isset( $styles->registered[ $handle ] ) ? (string) $styles->registered[ $handle ]->src : '';
			if ( in_array( $handle, $blocked, true ) || ( $src && false !== strpos( $src, $theme_dir ) ) ) {
				wp_dequeue_style( $handle );
			}
		}
	},
	1000
);

/** Our pages end with their own quote form and FAQs, so skip the plugin's pre-footer blocks there. */
add_filter(
	'pme_prefooter_sections',
	function ( $sections ) {
		return pmi_is_inner() ? array() : $sections;
	},
	20
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( pmi_is_inner() ) {
			$classes[] = 'pmi-template-' . sanitize_html_class( str_replace( array( 'pmi-', '.php' ), '', pmi_current_template() ) );
			$classes   = array_diff( $classes, array( 'pme-has-banner-form' ) );
		}
		return $classes;
	},
	20
);

/**
 * Site-wide CSS tweaks to the plugin's header, top bar and containers (every page, homepage included).
 */
function pmi_site_css() {
	return <<<'CSS'
/* Containers: 1880px on large screens (1440px on desktops and laptops). */
@media (min-width: 1920px) { .pme-container { max-width: 1880px; } }

/* Header menu: centred between the logo and the buttons, with larger text where there is room.
   Between 1600px and 1699px the menu already fills the space, so the original layout is kept there. */
@media (min-width: 1366px) and (max-width: 1599px), (min-width: 1700px) {
	.pme-header__inner .pme-nav { flex: 1 1 auto; min-width: 0; margin-left: 0; display: flex; justify-content: center; }
	.pme-header__inner .pme-nav > ul { gap: 2px; }
}
@media (min-width: 1366px) and (max-width: 1599px) { .pme-nav > ul > li > a { font-size: 15px; padding-left: 9px; padding-right: 9px; } }
@media (min-width: 1700px) and (max-width: 1919px) { .pme-nav > ul > li > a { font-size: 16px; padding-left: 12px; padding-right: 12px; } }
@media (min-width: 1920px) { .pme-nav > ul > li > a { font-size: 16.5px; padding-left: 14px; padding-right: 14px; } }

/* Top bar text in white. */
.pme-topbar, .pme-topbar__item, a.pme-topbar__item, .pme-topbar__social a { color: #fff; }
/* Brand logos: label on its own row above the moving logos, logos in full colour. */
.pme-brands__inner { flex-direction: column; align-items: stretch; gap: 28px; }
.pme-brands__label { max-width: none; margin: 0; text-align: center; }
.pme-marquee { width: 100%; }
.pme-marquee__group img, .pme-marquee__group img:hover { filter: none; opacity: 1; }

/* Homepage "Recent Work" section: heading centred on one full row, then the projects, then the button. */
.pme-projects > .pme-container { display: flex; flex-direction: column; }
.pme-projects .pme-head--split, .pme-projects .pme-head--split > div:not(.pme-head) { display: contents; }
.pme-projects .pme-head--split > .pme-head { order: 1; margin: 0; text-align: center; }
.pme-projects .pme-head--split .pme-lead { order: 2; max-width: 900px; margin: 0 auto clamp(40px, 5vw, 64px); text-align: center; }
.pme-projects__grid { order: 3; }
.pme-projects__cta { order: 4; display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; margin-top: clamp(36px, 4vw, 56px); }
/* Homepage banner: fits on screen at first load (desktop), photo more visible.
   Tested at 1920x950, 1680x920, 1536x730, 1440x780, 1366x650 and 1280x650. */
.pme-hero::before { background: linear-gradient(95deg, rgba(6,14,27,.9) 0%, rgba(6,14,27,.74) 38%, rgba(10,22,40,.38) 68%, rgba(10,22,40,.22) 100%), linear-gradient(0deg, rgba(6,14,27,.55) 0%, rgba(6,14,27,0) 35%); }
@media (max-width: 1099px) { .pme-hero::before { background: linear-gradient(0deg, rgba(6,14,27,.92) 0%, rgba(6,14,27,.72) 55%, rgba(6,14,27,.5) 100%); } }
@media (min-width: 1100px) {
	.pme-hero { padding-block: 28px 40px; }
	.pme-hero__inner { align-items: center; }
	.pme-hero .pme-eyebrow { margin-bottom: 16px; }
	.pme-hero__title { font-size: clamp(2.3rem, 3.1vw, 3.6rem); line-height: 1.08; margin-bottom: 16px; }
	.pme-hero__text { font-size: clamp(15px, 1.05vw, 18px); margin-bottom: 24px; }
	.pme-hero .pme-btn-row { margin-bottom: 26px; }
	.pme-hero .pme-form-card { padding: 28px 30px 24px; }
	.pme-hero .pme-form-card__title { font-size: 1.6rem; margin-bottom: 6px; }
	.pme-hero .pme-form-card__sub { margin-bottom: 16px; }
	.pme-hero .pme-field-grid { gap: 10px; }
	.pme-hero .pme-form input[type="text"], .pme-hero .pme-form input[type="email"], .pme-hero .pme-form input[type="tel"] { height: 48px; padding-top: 0; padding-bottom: 0; }
	.pme-hero .pme-form textarea { height: 76px; min-height: 76px; }
	.pme-hero .pme-form input[type="submit"] { height: 52px; padding-top: 0; padding-bottom: 0; }
}
@media (min-width: 1100px) and (max-height: 760px) {
	.pme-hero__title { font-size: clamp(2.1rem, 2.7vw, 2.9rem); }
	.pme-hero__text { margin-bottom: 20px; }
	.pme-hero .pme-btn-row { margin-bottom: 20px; }
	.pme-hero .pme-form-card__sub { display: none; }
	.pme-hero .pme-form textarea { height: 60px; min-height: 60px; }
}
CSS;
}

/**
 * Site-wide: add the CSS above after the plugin's stylesheet. Widens the plugin's containers to 1880px on large screens
 * (they are already 1440px on desktops and laptops).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		foreach ( array( 'pme-home', 'pmi-inner' ) as $handle ) {
			if ( wp_style_is( $handle, 'enqueued' ) ) {
				wp_add_inline_style( $handle, pmi_site_css() );
				return;
			}
		}
	},
	1001
);

/** /projects/ → /our-work/ (only when /projects/ doesn't exist). */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
		if ( 'projects' === $path && get_page_by_path( 'our-work' ) ) {
			wp_safe_redirect( home_url( '/our-work/' ), 301 );
			exit;
		}
	}
);

/**
 * Meta descriptions for our templates when no SEO plugin provides one.
 * (Yoast is active on the live site, so this normally does nothing.)
 */
add_action(
	'wp_head',
	function () {
		if ( ! pmi_is_inner() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
			return;
		}
		$slug     = get_post_field( 'post_name', get_queried_object_id() );
		$services = pmi_data( 'services' );
		$desc     = isset( $services[ $slug ] ) ? $services[ $slug ]['lead'] : ( has_excerpt() ? get_the_excerpt() : '' );
		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
		}
	},
	2
);


/*
 * Homepage reviews section: keep the plugin's heading, but replace its summary card and
 * text-only slider with the photo review carousel used on the inner pages.
 * If the plugin's markup ever changes so the section can't be found, the homepage is left as it is.
 */
function pmi_is_home_reviews() {
	return is_front_page() && ! is_admin() && apply_filters( 'pmi_home_reviews', true );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! pmi_is_home_reviews() ) {
			return;
		}
		wp_enqueue_script( 'pmi-inner', PMI_URI . '/assets/js/pmi.js', array(), PMI_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	},
	20
);

// The homepage plugin removes other stylesheets from the homepage, so print ours directly.
add_action(
	'wp_head',
	function () {
		if ( pmi_is_home_reviews() ) {
			printf( "<link rel='stylesheet' id='pmi-inner-css' href='%s' media='all' />\n", esc_url( PMI_URI . '/assets/css/pmi.css?ver=' . PMI_VERSION ) );
		}
	},
	99
);

add_action(
	'template_redirect',
	function () {
		if ( ! pmi_is_home_reviews() || is_feed() || wp_doing_ajax() ) {
			return;
		}
		// Build the carousel now: PHP doesn't allow output buffering inside the buffer callback.
		ob_start();
		echo '<div class="pmi pmi-home-reviews">';
		pmi_part( 'reviews-showcase', array( 'bare' => true ) );
		echo '</div>';
		pmi_lightbox();
		$GLOBALS['pmi_home_reviews_html'] = ob_get_clean();
		ob_start( 'pmi_home_reviews_swap' );
	},
	1
);

function pmi_home_reviews_swap( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}
	if ( ! preg_match( '/<section[^>]*class="[^"]*\bpme-reviews\b[^"]*"[^>]*>/', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$sec_start = $m[0][1];
	$grid      = strpos( $html, '<div class="pme-reviews__grid', $sec_start );
	$sec_end   = strpos( $html, '</section>', $sec_start );
	if ( false === $grid || false === $sec_end || $grid > $sec_end ) {
		return $html;
	}
	// The grid runs up to the container's closing </div>, just before </section>.
	$inner     = rtrim( substr( $html, $grid, $sec_end - $grid ) );
	$container = strrpos( $inner, '</div>' );
	if ( false === $container ) {
		return $html;
	}
	$new = isset( $GLOBALS['pmi_home_reviews_html'] ) ? $GLOBALS['pmi_home_reviews_html'] : '';
	if ( '' === $new ) {
		return $html;
	}
	return substr( $html, 0, $grid ) . $new . substr( $inner, $container ) . substr( $html, $sec_end );
}
