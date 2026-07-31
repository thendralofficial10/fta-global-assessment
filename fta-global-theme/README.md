# FTA Global — Home Page (Custom WordPress Theme)

Custom WordPress theme built for the CMS Web Developer technical assessment.
Converted from an approved static HTML/CSS/JS layout (`fta-global.php`) into a
proper WordPress template structure, with technical SEO, performance, and
accessibility improvements layered on top — output is visually identical to
the source layout.

## 1. Project Setup Instructions

1. Copy the `fta-global` folder into `wp-content/themes/`.
2. In WordPress Admin → **Appearance → Themes**, activate **FTA Global**.
3. In **Settings → Reading**, set "Your homepage displays" to **A static page**
   and choose (or create) a page titled "Home" — `front-page.php` will render
   it automatically regardless of page content, so any page works.
4. (Optional) Install and activate the **Elementor** plugin if you want the
   ability to edit content sections visually going forward — the theme does
   not require it; the Home page renders correctly with it inactive.
5. Go to **Appearance → Menus** and assign a menu to the "Primary Menu",
   "Footer: Industries", "Footer: Solutions", "Footer: Resources", and
   "Footer: Company" locations if you want the nav/footer to become
   CMS-editable (see Assumptions below — they currently render as static
   markup for pixel parity with the approved design).
6. Upload the site's images to **Media Library** and swap them into
   `front-page.php` / `header.php` / `footer.php` in place of the CDN URLs
   (see Assumptions).

## 2. Technologies Used

- WordPress (custom theme, no page builder dependency)
- PHP (template hierarchy: `header.php`, `front-page.php`, `footer.php`,
  `index.php`, `functions.php`)
- HTML5 semantic markup
- CSS3 (enqueued via `wp_enqueue_style`, no inline `<style>` blocks)
- Vanilla JavaScript (enqueued via `wp_enqueue_script`, deferred loading)
- Swiper.js 11 (testimonial / case-study slider)
- Infinite Marquee (logo strip)
- Google Fonts — Inter (preconnected)
- JSON-LD structured data (Breadcrumb + FAQ schema)

## 3. What Changed From the Static File

- All CSS moved out of an inline `<style>` block into
  `assets/css/main.css`, enqueued with proper handles/dependencies.
- All JS moved out of an inline `<script>` block into `assets/js/main.js`,
  enqueued and deferred.
- `<head>` is now generated through `wp_head()` — dynamic `<title>`, meta
  description, canonical URL, Open Graph tags, and JSON-LD schema are
  injected by `functions.php` instead of being hardcoded.
- All content images set to `loading="lazy"` for the performance requirement.
- The mobile hamburger button (`.navbar23_menu-button`) had markup in the
  original static file but no click behavior — added a working toggle,
  keyboard support, and `aria-expanded` state in `main.js` (see Challenges).
- Footer columns are still rendered as static markup (matching the approved
  design exactly), but matching widget areas are registered in
  `functions.php` (`footer-industries`, `footer-solutions`,
  `footer-resources`, `footer-company`) if the client wants them
  CMS-editable later.

## 4. Assumptions

- Image URLs still point to the original CDN
  (`cdn.prod.website-files.com`) rather than the WordPress Media Library,
  since re-hosting every image requires a live server with internet access.
  In a live environment, each `<img>` src should be replaced with a Media
  Library URL (or `wp_get_attachment_image()`), per the assessment's
  "media file upload" expectation.
- No CMS/database was available in this build environment to generate a
  live `.sql` export or a real Lighthouse run — see Deliverables Not
  Included below.
- FAQ schema content is placeholder (2 sample Q&As) since the reference
  page has no visible FAQ section to source real questions from — swap in
  real FAQ content once supplied.
- The Home page is treated as `front-page.php`, which WordPress will use
  automatically once "A static page" is selected under Settings → Reading,
  regardless of which page is assigned.

## 5. Challenges Faced

- The original static file's hamburger button had CSS to appear on mobile
  but no JavaScript to actually open the menu — this was a functional gap
  against the "Responsive navigation" requirement, so a toggle handler,
  keyboard accessibility, and `aria-expanded` state were added.
- Splitting a 1,750-line single-file static page into the WordPress
  template hierarchy without breaking any markup required verifying tag
  balance (div open/close counts) across the resulting `header.php`,
  `front-page.php`, and `footer.php` to confirm zero content loss during
  the split.

## 6. Deliverables Not Included in This Package

The following require a live WordPress + MySQL server and a browser with
Chrome DevTools, which were not available in the build environment used to
produce this theme:

- **Database export (.sql)** — generate via phpMyAdmin/WP-CLI
  (`wp db export`) after activating the theme and adding real content.
- **Lighthouse report screenshots (Desktop + Mobile)** — run via Chrome
  DevTools → Lighthouse tab, or `npx lighthouse <url> --view`, once the
  site is live.
- **GitHub repository** — push this `fta-global` folder to a new repo with
  incremental, meaningful commits (e.g. "Add header template", "Enqueue
  assets", "Add SEO meta + schema", "Add lazy loading + mobile nav fix").
