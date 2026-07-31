<?php
/**
 * Fallback template (required by the WP template hierarchy).
 * The Home page itself always uses front-page.php — this file only
 * renders for any URL that doesn't match a more specific template.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main class="main-wraper overflow-clip">
  <div class="padding-global">
    <div class="container-large">
      <div class="padding-section-default">
        <?php if ( have_posts() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
              <h1 class="heading-style-h1"><?php the_title(); ?></h1>
              <div><?php the_content(); ?></div>
            </article>
          <?php endwhile; ?>
        <?php else : ?>
          <p>Nothing found.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>
<?php get_footer(); ?>
