# PME Solar WordPress theme

A custom WordPress theme for **pmesolar.com.au** (Power Motive Electrical Pty Ltd). It replaces the current SiteOrigin Corp child theme and adds:

- redesigned inner pages: About, the five main service pages and Contact
- a **Google review showcase** on the homepage, every service page and a new **/reviews/** page
- a **project portfolio** at **/our-work/** (/projects/ redirects there), with filtering and a lightbox
- a consistent header with a Services mega menu, a trust strip, a quote form on every page and a mobile call/quote bar

The theme stands on its own and doesn't need the parent theme. It keeps every existing URL, both Contact Form 7 forms, Google Tag Manager and Yoast SEO.

---

## Installing

1. **Back up the site** (files and database) and test on a staging copy first if you can.
2. Upload this repository as `wp-content/themes/pme-solar/`. You can also zip the folder and use *Appearance → Themes → Add New → Upload*.
3. Go to *Appearance → Themes* and activate **PME Solar**. Activating it automatically creates the **Customer Reviews** (`/reviews/`) and **Our Work** (`/our-work/`) pages. Existing pages are not changed.
4. Go to *Settings → Permalinks* and click **Save** once to refresh the URLs.
5. Make sure the Home page still uses the **PME Homepage** template. It has the same file name as before, so it should carry over. `front-page.php` also forces the homepage layout either way.
6. Go to *Appearance → Customize → PME Solar Settings* and check:
   - **Quote form ID** = `2533` and **Contact form ID** = `204`. These are the current Contact Form 7 forms.
   - **Google Tag Manager ID** = `GTM-M5CH4TKJ`. After switching, view the page source. If `GTM-M5CH4TKJ` appears twice, a plugin is also adding it, so enter `off` here.
7. Send a test enquiry through the homepage form and the Contact page form.
8. Clear the LiteSpeed cache.

## Where things live

| What | File |
|---|---|
| Business details: phone, email, address, hours, licence, Google rating and count, form IDs, homepage stats | `inc/data/business.php` |
| Google reviews shown on the site | `inc/data/reviews.php` |
| Portfolio and gallery photos | `inc/data/projects.php` |
| Service page content: copy, benefits, process, FAQs | `inc/data/services.php` |
| Navigation and mega menu | `inc/data/nav.php` |
| Styles | `assets/css/main.css` |
| Scripts (menu, carousel, filters, lightbox) | `assets/js/main.js` |

Each data file explains in its header how to add or edit entries.

### Page templates

| URL | Template |
|---|---|
| `/` | `pme-homepage-template.php` (and `front-page.php`) |
| `/about-us/` | `page-about-us.php` |
| `/contact/` | `page-contact.php` |
| `/reviews/` | `page-reviews.php` |
| `/our-work/` | `page-our-work.php` |
| `/solar-systems-installer-perth/`, `/solar-battery-storage-perth/`, `/electrical-maintenance-perth/`, `/ev-car-charger-installation-perth/`, `/hot-water-system-installation-perth/` | `page-{slug}.php` → `template-parts/service-landing.php` |
| Every other page (the individual service pages such as `/rcd-installation-perth/`, the privacy policy, etc.) | `page.php`. Shows the page's **existing content** (including WPBakery layouts) inside the new design, with a sidebar of related services, real project photos, reviews and the quote form. |

## Google reviews and customer photos

The reviews are **copied manually** from the public Google Business Profile. Nothing is scraped and no Google API is used. Google's Places API only returns a handful of reviews and doesn't reliably include review photos, and its terms limit how that content can be shown.

- **Rating and count** (5.0 from 129 reviews, checked 17 December 2026) are in `inc/data/business.php`. You can also update them in the Customizer. Please update them every month or two.
- **Reviews** in `inc/data/reviews.php` are in the customers' own words. Names are shortened to first name + last initial. Long reviews are shortened with "…", and the full text is on Google. Dates are approximate (month/year) because Google only shows "2 months ago".
- **Customer photos**: Google review photos belong to the customers who took them. If a customer has posted good installation photos, ask them for permission (a quick text or email is enough), upload the photo, then either:
  - add it to `inc/data/projects.php` with `'source' => 'customer'` and a `'credit'`, or
  - add `'photo' => '2026/12/file.jpg'` to their review in `inc/data/reviews.php`. It then shows inside their review card and opens in the lightbox.

No review or rating structured data is output. Google doesn't show star snippets for reviews a business publishes about itself, so the markup would add nothing.

## Please check before going live

These are carried over from the current site or Google. I couldn't verify them:

1. **Homepage stats**: "2,156 projects completed" and "2,043 happy clients" come from the current homepage. Confirm they're still accurate, or update them in `inc/data/business.php`.
2. **Business hours**: the website says Mon–Fri 9am–5pm, but Google shows the business opening at 8:30am. Make them match.
3. **Founder portrait**: the About page uses the existing `family_owned.png` photo of Marvin. A professional portrait would look much better. Upload it and change the path in `page-about-us.php`.
4. **Hot water page**: there were no real hot water installation photos in the Media Library, so the page uses the iStore product diagram and a solar install photo. Add real heat pump installation photos when you have them.
5. **Experience**: the site uses "15+ years" for the company. Marvin's bio keeps the existing "around 20 years in the trade".
6. **Service-page prices and packages** (e.g. "battery storage from $9,000", "services start at $99", 3/5/6kW packages) were left off the new landing pages because they go out of date. Add them back in `inc/data/services.php` if you want them shown.
7. **Old WPBakery content**: the individual service pages (e.g. `/rcd-installation-perth/`) still contain their old "What people are saying" and "Call the PME team" blocks. The new design adds its own reviews and quote form, so you may want to delete those old blocks in the page editor to avoid repetition.
8. **Brand logo strip**: the homepage logos keep their current file names. Check the alt text in `inc/data/business.php` (only Trina and Jinko are named).
9. **Photos**: only genuine PME job photos are used in the galleries and portfolio. Stock images in the Media Library were deliberately left out.

## Development notes

- PHP 7.4+ and WordPress 6.3+. Tested locally on WordPress 6.9.9 with Contact Form 7 6.2, at 1440px and 390px wide.
- Images go through `pme_img()`. It uses the Media Library attachment when one exists, so you get `srcset`, sizes and lazy loading.
- Fonts: Montserrat (headings) and Inter (body) from Google Fonts, as on the current site.
- Colours: the existing orange `#F18D26` and navy `#0A1628`. Text colours meet WCAG AA contrast.
