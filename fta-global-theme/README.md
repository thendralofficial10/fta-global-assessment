# FTA Global — Home Page (Custom WordPress Theme)

Custom WordPress theme built for the CMS Web Developer technical assessment.
Converted from an approved static HTML/CSS/JS layout into a proper WordPress
template structure, with technical SEO, performance, and accessibility
improvements layered on top — output is visually identical to the source layout.

**Live local test environment:** `http://localhost/fta-global-assesement/`
**GitHub repository:** https://github.com/thendralofficial10/fta-global-assessment

## 1. Project Setup Instructions

1. Copy the `fta-global-theme` folder into `wp-content/themes/`.
2. In WordPress Admin → **Appearance → Themes**, activate **FTA Global**.
3. `front-page.php` renders automatically at the site root regardless of the
   "Settings → Reading" configuration, since WordPress treats `front-page.php`
   as the highest-priority template for the home URL.
4. In **Settings → General**, set the Site Title to
   `FTA Global | Search Engineering™ Company for AI Era` so the SEO title tag
   (via `add_theme_support('title-tag')`) renders correctly.
5. Go to **Appearance → Menus** and assign a menu to the "Primary Menu",
   "Footer: Industries", "Footer: Solutions", "Footer: Resources", and
   "Footer: Company" locations if you want the nav/footer to become
   CMS-editable (see Assumptions below — they currently render as static
   markup for pixel parity with the approved design).
6. To import the included database (`ftaglobal.sql`) into a fresh install,
   use phpMyAdmin → Import, or `wp db import ftaglobal.sql` via WP-CLI.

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
- XAMPP (local Apache/MySQL/PHP environment used for testing, DB export,
  and Lighthouse audits)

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
- FAQ schema (JSON-LD) expanded from a 2-question placeholder to 5 questions
  grounded in the Home page's actual content (Search Engineering™, the
  Marketing OS / Six Hubs, FTA.visibility, enterprise client scope, and the
  free Tools & Frameworks).

## 4. Lighthouse Audit Results

Audited locally via XAMPP (`http://localhost/fta-global-assesement/`) using
Chrome DevTools → Lighthouse. Screenshots included in `/lighthouse-reports/`.

| Category        | Mobile | Desktop |
|------------------|--------|---------|
| Performance      | 66     | 97      |
| Accessibility    | 100    | 100     |
| Best Practices   | 96     | 73      |
| SEO              | 100    | 100     |

**Notes on the scores:**
- **SEO (100/100 both)** and **Accessibility (100/100 both)** reflect the
  semantic markup, heading hierarchy, image alt text, ARIA states on
  interactive nav/tab elements, and structured data implemented in this build.
- **Mobile Performance (66)** is primarily impacted by LCP (4.6s) and FCP
  (4.2s), driven by images and video still being served from the reference
  site's CDN (`cdn.prod.website-files.com`) rather than the local WordPress
  Media Library — see Assumptions.
- **Desktop Best Practices (73)** is likely related to third-party origin
  usage (CDN-hosted media/scripts) flagged by Lighthouse; not fully
  root-caused within the assessment time window.
- Localhost scores are typically better than production would be (no real
  network latency/DNS lookup for same-origin assets), though CDN-hosted
  assets still incur real network cost even when tested locally.

## 5. Assumptions

- Image and video URLs still point to the original reference-site CDN
  (`cdn.prod.website-files.com`) rather than the WordPress Media Library,
  due to time constraints within the assessment window. In a production
  build, each `<img>`/`<video>` src should be replaced with a Media Library
  URL (or `wp_get_attachment_image()`) — the downloadable asset list and
  local folder structure for this migration is documented separately.
- A small subset of images (footer graphic, six-hubs animation, testimonial
  photos, tools icons) were already migrated to local `assets/images/` as a
  starting point for this migration.
- The Home page is treated as `front-page.php`, which WordPress renders
  automatically at the site root independent of the "Settings → Reading"
  configuration.
- FAQ schema content is written to match the Home page's own sections
  (Marketing OS, Six Hubs, FTA.visibility, Tools & Frameworks) since the
  reference page has no dedicated, visible FAQ block to source questions
  from verbatim. For full best-practice alignment (and Google rich-result
  eligibility), this schema should ideally be paired with a matching
  *visible* FAQ accordion on the page in a future iteration.

## 6. Challenges Faced

- The original static file's hamburger button had CSS to appear on mobile
  but no JavaScript to actually open the menu — this was a functional gap
  against the "Responsive navigation" requirement, so a toggle handler,
  keyboard accessibility, and `aria-expanded` state were added.
- Splitting a single-file static page into the WordPress template hierarchy
  without breaking any markup required verifying tag balance (div open/close
  counts) across the resulting `header.php`, `front-page.php`, and
  `footer.php` to confirm zero content loss during the split.
- Balancing full CDN-to-local image migration (93 references, 36 unique
  files) against the assessment's time limit — prioritised functional
  completeness, SEO, and accessibility over full asset rehosting, and
  documented the trade-off transparently rather than leaving it unstated.

## 7. Deliverables Included

- ✅ GitHub repository (this repo)
- ✅ WordPress theme files (`fta-global-theme/`)
- ✅ Database export — `ftaglobal.sql`
- ✅ Lighthouse report screenshots (Desktop + Mobile) — `lighthouse-reports/`
- ✅ This README
