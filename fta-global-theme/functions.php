<?php
/**
 * FTA Global Theme functions and definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'FTA_THEME_VERSION', '1.0.0' );

/**
 * Theme setup
 */
function fta_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'fta-global' ),
		'footer-industries' => __( 'Footer - Industries', 'fta-global' ),
		'footer-solutions'  => __( 'Footer - Solutions', 'fta-global' ),
		'footer-resources'  => __( 'Footer - Resources', 'fta-global' ),
		'footer-company'    => __( 'Footer - Company', 'fta-global' ),
	) );
}
add_action( 'after_setup_theme', 'fta_theme_setup' );

/**
 * Enqueue styles and scripts
 * (Matches the exact asset stack used in the original static layout.)
 */
function fta_enqueue_assets() {
	// Google Fonts (Inter)
	wp_enqueue_style( 'fta-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap', array(), null );

	// Swiper (testimonials & case-study slider)
	wp_enqueue_style( 'fta-swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11' );
	wp_enqueue_script( 'fta-swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11', true );

	// Infinite marquee (logo strip)
	wp_enqueue_style( 'fta-marquee', 'https://cdn.jsdelivr.net/gh/francesco-castronuovo/infinite-marquee@1.4.0/style.min.css', array(), '1.4.0' );

	// Theme's own stylesheet (all layout/visual CSS from the approved static build)
	wp_enqueue_style( 'fta-main', get_template_directory_uri() . '/assets/css/main.css', array( 'fta-swiper', 'fta-marquee' ), FTA_THEME_VERSION );

	// WordPress theme identity stylesheet (kept minimal, loaded last so it never overrides main.css)
	wp_enqueue_style( 'fta-style', get_stylesheet_uri(), array( 'fta-main' ), FTA_THEME_VERSION );

	// Theme's own JS (nav toggle, swiper init, smooth scroll)
	wp_enqueue_script( 'fta-main-js', get_template_directory_uri() . '/assets/js/main.js', array( 'fta-swiper-js' ), FTA_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'fta_enqueue_assets' );

/**
 * Performance: defer non-critical third-party scripts
 */
function fta_defer_scripts( $tag, $handle ) {
	$defer_handles = array( 'fta-swiper-js', 'fta-main-js' );
	if ( in_array( $handle, $defer_handles, true ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'fta_defer_scripts', 10, 2 );

/**
 * Preconnect to font/CDN origins (matches original <link rel="preconnect"> tags)
 */
function fta_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => '' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fta_resource_hints', 10, 2 );

/* -----------------------------------------------------------------------
 * TECHNICAL SEO
 * Meta description, canonical, Open Graph, Breadcrumb schema, FAQ schema.
 * Hooked into wp_head so it works for the Home page without editing core files.
 * --------------------------------------------------------------------- */
function fta_seo_meta_tags() {
	$is_home = is_front_page();

	$description = $is_home
		? 'FTA Global is a Search Engineering™ company for the AI era, helping brands win visibility across SEO, AI search, and demand generation.'
		: get_bloginfo( 'description' );

	$canonical = $is_home ? home_url( '/' ) : get_permalink();
	$og_title  = $is_home ? get_bloginfo( 'name' ) . ' | Search Engineering™ Company for AI Era' : wp_get_document_title();
	$og_image  = get_template_directory_uri() . '/assets/images/og-image.jpg';

	echo "\n<!-- Technical SEO: FTA Global Theme -->\n";
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );

	// Open Graph
	printf( '<meta property="og:type" content="website">' . "\n" );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $og_title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $og_image ) );
	printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );

	if ( $is_home ) {
		fta_breadcrumb_schema();
		fta_faq_schema();
	}
}
add_action( 'wp_head', 'fta_seo_meta_tags', 1 );

/**
 * Breadcrumb Schema (JSON-LD)
 */
function fta_breadcrumb_schema() {
	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => home_url( '/' ),
			),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}

/**
 * FAQ Schema (JSON-LD) — content grounded in the Home page's own sections
 * (Marketing OS / Six Hubs / FTA.visibility / Tools & Frameworks) rather than
 * generic filler, since the reference Home page has no dedicated FAQ block
 * to source questions from verbatim. Note: for full best-practice compliance
 * (and Google rich-result eligibility), this schema should ideally be paired
 * with a matching *visible* FAQ accordion on the page — see README > Assumptions.
 */
function fta_faq_schema() {
	$faqs = array(
		array(
			'question' => 'What is Search Engineering™?',
			'answer'   => 'Search Engineering™ is FTA Global\'s framework for engineering visibility across traditional search, AI platforms like ChatGPT and Gemini, and social discovery — combining SEO, AI search optimisation, and demand generation into one measurable growth system, the Marketing OS.',
		),
		array(
			'question' => 'What is the Marketing OS and its Six Hubs?',
			'answer'   => 'The Marketing OS is FTA Global\'s connected operating model built around six hubs — Search Labs, Demand Labs, Performance Labs, Tech Labs, Creative Labs, and FTA Prime — that work together as an extension of a client\'s team to drive measurable outcomes.',
		),
		array(
			'question' => 'What is FTA.visibility?',
			'answer'   => 'FTA.visibility is FTA Global\'s AI visibility tool that gives brands a single view of how AI platforms describe them, which sources they cite, how competitors rank, and which prompts drive traffic and results.',
		),
		array(
			'question' => 'Does FTA Global work with enterprise brands?',
			'answer'   => 'Yes, FTA Global partners with enterprise and high-growth brands across BFSI, healthcare, lifesciences, SaaS, education, and aviation.',
		),
		array(
			'question' => 'What free tools does FTA Global offer?',
			'answer'   => 'FTA Global\'s Tech Hub includes free tools such as a GSC Backlink Insights Dashboard, an HTTP Status Code Checker, a GSC Visualizer, and a Google Search Builder for technical SEO diagnostics.',
		),
	);

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(),
	);

	foreach ( $faqs as $faq ) {
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $faq['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['answer'],
			),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}

/**
 * Register footer widget areas (optional CMS-editable alternative to the
 * hardcoded footer columns kept in footer.php for pixel-parity with the
 * approved static design).
 */
function fta_register_widget_areas() {
	$columns = array(
		'footer-industries' => 'Footer: Industries',
		'footer-solutions'  => 'Footer: Solutions',
		'footer-resources'  => 'Footer: Resources',
		'footer-company'    => 'Footer: Company',
	);
	foreach ( $columns as $id => $name ) {
		register_sidebar( array(
			'name'          => $name,
			'id'            => $id,
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<div class="text-color-gray font-weight-bold">',
			'after_title'   => '</div>',
		) );
	}
}
add_action( 'widgets_init', 'fta_register_widget_areas' );