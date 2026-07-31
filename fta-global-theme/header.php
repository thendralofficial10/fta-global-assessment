<?php
/**
 * The theme header — outputs <head>, opening <body>, page wrapper, and the site nav.
 * All fonts/CSS are enqueued in functions.php (fta_enqueue_assets); this file no
 * longer hardcodes <link> tags directly, per WordPress best practice.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="page-wrapper">

  <!-- ========== HEADER ========== -->
  <div class="navbar-section">
    <header class="header">
      <div class="navbar23_component">
        <div class="navbar23_container">
          <a href="/" class="navbar23_logo-link">
            <img src="https://cdn.prod.website-files.com/68c04edf494a06a2d8bdab34/68c07d3166828189ab631b86_FTA%20logo%20white.svg" alt="FTA logo" class="navbar23_logo">
          </a>
          <!-- mobile back arrows (hidden by default) -->
          <div class="nav-service-drop"><img src="https://cdn.prod.website-files.com/68c04edf494a06a2d8bdab34/68c0826fba938765bb971db2_btn-arrow.svg" alt="" class="left-arrow-dropdown-icon"><span>Service</span></div>
          <div class="nav-technology-drop"><img src="https://cdn.prod.website-files.com/68c04edf494a06a2d8bdab34/68c0826fba938765bb971db2_btn-arrow.svg" alt="" class="left-arrow-dropdown-icon"><span>Technology</span></div>
          <div class="nav-resource-drop"><img src="https://cdn.prod.website-files.com/68c04edf494a06a2d8bdab34/68c0826fba938765bb971db2_btn-arrow.svg" alt="" class="left-arrow-dropdown-icon"><span>Resources</span></div>
          <!-- Desktop menu -->
          <nav class="navbar23_menu">
            <div class="nav-dropdown">
              <div class="nav-dropdown-toggle">Services <span class="nav-dropdown-icon">▾</span></div>
              <div class="nav-dropdown-list shadow-three">
                <a href="/search-engineering" class="nav-dropdown-link">Search Engineering</a>
                <a href="/demand-labs" class="nav-dropdown-link">Demand Labs</a>
                <a href="/performance-labs" class="nav-dropdown-link">Performance Labs</a>
                <a href="/creative-labs" class="nav-dropdown-link">Creative Labs</a>
                <a href="/tech-labs" class="nav-dropdown-link">Tech Labs</a>
                <a href="/fta-prime" class="nav-dropdown-link">FTA Prime</a>
              </div>
            </div>
            <a href="/work" class="navbar23_link">Case Studies</a>
            <div class="nav-dropdown">
              <div class="nav-dropdown-toggle">Technology <span class="nav-dropdown-icon">▾</span></div>
              <div class="nav-dropdown-list shadow-three is-tech">
                <a href="/visibility-ai-tool" class="nav-dropdown-link">FTA.visibility</a>
                <a href="/dynamic-landing-page-optimizer" class="nav-dropdown-link">DLO Tool</a>
              </div>
            </div>
            <div class="nav-dropdown">
              <div class="nav-dropdown-toggle">Resources <span class="nav-dropdown-icon">▾</span></div>
              <div class="nav-dropdown-list shadow-three is-tech">
                <a href="/founder-hub" class="nav-dropdown-link">Founder's Hub</a>
                <a href="/blogs" class="nav-dropdown-link">Blogs</a>
                <a href="/reports" class="nav-dropdown-link">Search Trend Reports</a>
                <a href="/simulations" class="nav-dropdown-link">Simulations</a>
                <a href="/marketing-funnel" class="nav-dropdown-link">Marketing Funnel</a>
                <a href="/whitepaper" class="nav-dropdown-link">Whitepapers</a>
                <a href="/playbook" class="nav-dropdown-link">Playbooks & Videos</a>
                <a href="/events" class="nav-dropdown-link">Events</a>
              </div>
            </div>
            <a href="/about-us" class="navbar23_link">About Us</a>
            <a href="/press-coverage" class="navbar23_link">News</a>
            <a href="/contact-us" class="navbar23_link">Contact Us</a>
          </nav>
          <div class="navbar23_menu-button">
            <span style="color:#fff; font-size:1.5rem;">☰</span>
          </div>
        </div>
      </div>
    </header>
  </div>
<!-- ========== MAIN ========== -->
