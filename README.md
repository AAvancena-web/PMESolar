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

## Install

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

The customers have agreed to their photos being used. Save the original files (ask the customer, or save them by hand from the Google listing; don't hot-link Google's copies). Upload them in *Media → Add New*, then add the paths to the review's `photos`:

```php
'photos' => array( '2026/12/alesha-m-1.jpg', '2026/12/alesha-m-2.jpg' ),
```

The first photo leads the review card (labelled "Customer photo"); the rest open in the lightbox. Until then, cards show a genuine PME job photo of the same type of work, labelled "PME installation". `google_photos` on each review records how many photos that customer posted on Google (28 reviews, 46 photos, checked 17 December 2026).

The *Widgets for Google Reviews* plugin (Trustindex), which is already installed, now advertises review photos in its widgets. That could pull the photos automatically. Check which plan includes them.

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
