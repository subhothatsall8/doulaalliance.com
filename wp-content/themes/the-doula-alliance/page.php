<?php
/**
 * The Doula Alliance - Single Post / Page Template
 *
 * @package Doula_Alliance
 */

get_header(); ?>

<main id="primary" class="site-main section section-cream">
  <div class="container" style="max-width: 900px;">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <header class="entry-header" style="margin-bottom: 2.5rem; text-align: center;">
            <h1 class="entry-title font-serif"><?php the_title(); ?></h1>
          </header>

          <div class="entry-content" style="background: var(--color-white); padding: 3rem; border-radius: var(--radius-lg); border: 1.5px solid var(--color-sand); box-shadow: var(--shadow-sm); line-height: 1.8;">
            <?php the_content(); ?>
          </div>
        </article>
        <?php
    endwhile;
    ?>
  </div>
</main>

<?php get_footer(); ?>
