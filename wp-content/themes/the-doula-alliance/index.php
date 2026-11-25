<?php
/**
 * The Doula Alliance - Blog Index / Archive Template
 *
 * @package Doula_Alliance
 */

get_header(); ?>

<main id="primary" class="site-main section section-cream">
  <div class="container" style="max-width: 960px;">
    <header class="page-header" style="text-align: center; margin-bottom: 3.5rem;">
      <span class="badge-pill"><?php esc_html_e( 'Resources & Updates', 'doula-alliance' ); ?></span>
      <h1 class="page-title font-serif"><?php esc_html_e( 'The Doula Alliance Journal', 'doula-alliance' ); ?></h1>
      <p style="color: var(--color-body-muted); font-size: 1.1rem; max-width: 600px; margin: 0.5rem auto 0 auto;">
        <?php esc_html_e( 'Evidence-based maternity guidance, doula career insights, and sisterhood news.', 'doula-alliance' ); ?>
      </p>
    </header>

    <?php if ( have_posts() ) : ?>
      <div style="display: grid; gap: 2rem;">
        <?php while ( have_posts() ) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background: var(--color-white); padding: 2.5rem; border-radius: var(--radius-lg); border: 1.5px solid var(--color-sand); box-shadow: var(--shadow-sm); transition: transform var(--transition);">
            <header class="entry-header">
              <span style="font-size: 0.85rem; color: var(--color-sage); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                <?php echo get_the_date(); ?>
              </span>
              <h2 class="entry-title" style="margin: 0.5rem 0 1rem 0; font-size: 1.85rem;">
                <a href="<?php the_permalink(); ?>" style="color: var(--color-primary);"><?php the_title(); ?></a>
              </h2>
            </header>

            <div class="entry-summary" style="color: var(--color-body); line-height: 1.7; margin-bottom: 1.5rem;">
              <?php the_excerpt(); ?>
            </div>

            <a href="<?php the_permalink(); ?>" class="btn btn-secondary" style="min-height: 40px; padding: 0.5rem 1.25rem; font-size: 0.875rem;">
              <?php esc_html_e( 'Read Article', 'doula-alliance' ); ?> &rarr;
            </a>
          </article>
        <?php endwhile; ?>
      </div>

      <div style="margin-top: 3rem; text-align: center;">
        <?php the_posts_pagination(); ?>
      </div>
    <?php else : ?>
      <div style="background: var(--color-white); padding: 3rem; border-radius: var(--radius-lg); text-align: center; border: 1.5px solid var(--color-sand);">
        <h2><?php esc_html_e( 'No posts found', 'doula-alliance' ); ?></h2>
        <p><?php esc_html_e( 'Check back soon for news and educational updates from our trainers.', 'doula-alliance' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary" style="margin-top: 1rem;">
          <?php esc_html_e( 'Return to Homepage', 'doula-alliance' ); ?>
        </a>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
