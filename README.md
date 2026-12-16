# PME Inner Pages: redesigned inner pages for pmesolar.com.au

An add-on for the existing **PME Solar** child theme (`siteorigin-corp-child`). It redesigns the inner pages and leaves everything that already works in place:

- **Unchanged:** the homepage, the global header and footer (from the *PME Solar Homepage Redesign* plugin, still editable under *Global Sections*), the parent theme, and every page you don't switch over (including the ~360 suburb and location pages).
- **New page templates:** About, Contact, Service landing page (Solar, Battery, Electrical, EV, Hot Water), Customer Reviews, Our Work (portfolio), and a Standard page that keeps a page's existing content inside the new design.
- **Google review showcase:** photo review cards, the rating (5.0 from 129 reviews) and a dedicated `/reviews/` page.
- **Layout width:** 1440px on desktops and laptops, 1880px on screens 1920px and wider. The width also applies to the plugin's header, footer and homepage.

**Preview (static copy, forms disabled):** https://aavancena-web.github.io/PMESolar/

## Why an add-on and not a new theme

The live site's header, footer and homepage come from the Digital Movement plugin, and the old pages depend on the child theme's stylesheet. Replacing the theme would:

- cause a **fatal error**, because function names clash with the plugin;
- show **two headers and two footers**;
- **break the layout** of hundreds of WPBakery pages.

This add-on uses its own `pmi_` / `.pmi-` prefix, so nothing clashes. It only takes over on pages you switch to one of its templates.

## Installed on the live site (17 December 2026)

- `pme-inner/` was uploaded to `wp-content/themes/siteorigin-corp-child/` with WP File Manager. All 30 files were checked byte for byte against this repo.
- The server's firewall blocked uploading `bootstrap.php`, so the loader code is in the child theme's `functions.php` instead (below). It only runs if the folder is complete. WordPress's editor saved it with its fatal-error check, and every page was checked afterwards.
- No page has been switched to the new design yet. To switch them, use **Appearance → PME Inner Pages**.
- Delete **WP File Manager** when you're finished with it (Plugins → Deactivate → Delete). It's a common target for attacks.

Loader in `functions.php`:

```php
// PME Inner Pages: redesigned inner pages (pme-inner folder in this theme).
if ( ! defined( 'PMI_VERSION' ) && file_exists( get_stylesheet_directory() . '/pme-inner/inc/setup.php' ) ) {
	define( 'PMI_VERSION', '1.0.4' );
	define( 'PMI_DIR', get_stylesheet_directory() . '/pme-inner' );
	define( 'PMI_URI', get_stylesheet_directory_uri() . '/pme-inner' );
	require_once PMI_DIR . '/inc/helpers.php';
	require_once PMI_DIR . '/inc/icons.php';
	require_once PMI_DIR . '/inc/setup.php';
	require_once PMI_DIR . '/inc/schema.php';
	if ( is_admin() ) {
		require_once PMI_DIR . '/inc/admin.php';
	}
}
```

When updating `pme-inner` later, bump `PMI_VERSION` here so browsers fetch the new CSS and JS.

## Install (fresh site)

1. **Back up the site** (All-in-One WP Migration is already installed).
2. Upload the `pme-inner` folder into the child theme, so you have
   `wp-content/themes/siteorigin-corp-child/pme-inner/bootstrap.php`. Use your host's file manager or FTP; the WordPress theme editor can't upload folders.
3. Add this line at the end of the child theme's `functions.php` (*Appearance → Theme File Editor → functions.php*):

   ```php
   require_once get_stylesheet_directory() . '/pme-inner/bootstrap.php';
   ```

   Nothing on the site changes yet.
4. Go to **Appearance → PME Inner Pages**. It lists the pages the redesign is for:
   - Click **Use new design** on one page (start with About), then view it.
   - When you're happy, click **Use the new design on all pages below**.
   - **Revert** puts any page back to exactly the template it had before.
   - *Customer Reviews* and *Our Work* are created as **drafts**. Publish them in *Pages* when ready.
5. Add **Our Work** and **Reviews** to the header menu: *Appearance → Menus*, menu location "PME Header: Primary Menu".
6. Clear the LiteSpeed cache. The admin screen also does this automatically.

You can also pick a template per page in the page editor (*Page → Template → "PME Inner: …"*).

**To switch everything off:** click *Revert all*, or remove the `require_once` line.

## What each template shows

| Template | Used for | Sections |
|---|---|---|
| PME Inner: About | `/about-us/` | Photo hero, trust strip, company story, Marvin (founder), how we work, licences and accreditations, real job photos, Google reviews, quote form |
| PME Inner: Service landing page | the 5 main service pages | Photo hero, trust strip, intro, benefits, products and services, process, real job photos, matching reviews, FAQs (with FAQ schema), quote form |
| PME Inner: Contact | `/contact/` | Contact cards, the existing full enquiry form (CF7 #204), service area, map, reviews, FAQs |
| PME Inner: Customer reviews | `/reviews/` | Rating band, featured stories, customer photo gallery, all reviews with service filters |
| PME Inner: Our work | `/our-work/` (`/projects/` redirects there) | Filterable portfolio with lightbox |
| PME Inner: Standard page | individual service pages, e.g. `/rcd-installation-perth/` | New hero and sidebar around the page's **existing** WPBakery content, plus photos, reviews and quote form |

Each page ends with its own quote form (anchor `#pme-quote`), so the header's "Get a Free Quote" button scrolls to it. The plugin's pre-footer blocks are skipped on these pages to avoid repeating them.

## Editing content

| What | File |
|---|---|
| Business details, Google rating and count, form IDs | `pme-inner/inc/data/business.php` |
| Reviews (57, including 28 with photo slots) | `pme-inner/inc/data/reviews.php` |
| Portfolio and gallery photos | `pme-inner/inc/data/projects.php` |
| Service page copy, benefits, process, FAQs | `pme-inner/inc/data/services.php` |
| Service groups used for sidebars and related links | `pme-inner/inc/data/nav.php` |

### Customer review photos

Every review card leads with a photo. There are two ways to show the customers' own Google review photos:

**1. Drop-in folder (no code).** The customers have agreed, so save each original photo (from the customer, or by hand from your Google listing; don't hot-link Google's copies). Then put it in `pme-inner/assets/reviews/`, named after the reviewer:

```
alesha-m-1.jpg   alesha-m-2.jpg   corey-1.jpg ... corey-4.jpg
```

- `assets/reviews/README.txt` lists the exact file names for all 28 Google reviews that have photos (46 photos).
- Each photo appears straight away on that customer's card, labelled "Customer photo". Those cards move to the front of the carousel, and the photos join the gallery on `/reviews/`.
- Extra photos open in the lightbox.
- Media Library paths in a review's `photos` field also work.

Until a review has its own photo, its card shows a genuine PME job photo of the same type of work, labelled "PME installation".

**2. Trustindex widget (automatic, paid).** The *Widgets for Google Reviews* plugin is installed, but it's on the free plan: 10 reviews and no photos. Its Business plan shows Google review photos and adds new reviews automatically. If you upgrade, put the widget's shortcode in `pme-inner/inc/data/business.php`:

```php
'widget_shortcode' => '[trustindex data-widget-id="YOUR-ID"]',
```

The review section then shows that widget under the same heading and Google rating. Leave it empty to keep the built-in cards.

## Please check before going live

1. **Homepage stats** ("2,156 projects", "2,043 happy clients") come from the current homepage. Confirm they're accurate.
2. **Hours:** the site says 9am–5pm, but Google says the business opens at 8:30am.
3. **Founder portrait:** a professional photo of Marvin would improve the About page. The path is in `templates/about.php`.
4. **Hot water page:** there are no real heat-pump installation photos yet.
5. **WordPress 7.2** and three plugin updates are waiting. Update them separately, after a backup.

## Technical notes

- **Templates** are registered with `theme_page_templates` / `template_include` (priority 100, after the homepage plugin's 99) and stored as `pmi-*.php` in `_wp_page_template`. The previous template is kept in `_pmi_prev_template`.
- **Page shell:** the templates print their own minimal document. The plugin injects its header on `wp_body_open` and its footer on `wp_footer`. If the plugin is deactivated, a simple fallback header is shown.
- **Stylesheets:** on these templates only, the theme and WPBakery stylesheets are dequeued, as the plugin does on the homepage. The `pmi_dequeue_theme_styles` filter turns this off.
- **Structured data:** Electrician (LocalBusiness) and FAQPage schema on these pages only. Yoast still handles titles, meta and the main schema graph. Google Tag Manager stays with the *Header and Footer Scripts* plugin; this add-on adds no tracking.
- **Tested with:** WordPress 6.9.9, SiteOrigin Corp + a copy of this child theme, Contact Form 7 6.2, and a stand-in for the homepage plugin that defines the same function names (no conflicts), at 390px, 1440px and 1920px wide.
