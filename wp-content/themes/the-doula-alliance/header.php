<?php
/**
 * The Doula Alliance - Header Template
 *
 * @package Doula_Alliance
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$phone    = get_theme_mod( 'doula_phone', '(800) 555-DOULA' );
$email    = get_theme_mod( 'doula_email', 'info@doulaalliance.com' );
$whatsapp = get_theme_mod( 'doula_whatsapp', '18005553685' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Top Announcement Bar -->
  <div class="top-bar">
    <div class="container">
      <div style="display: flex; align-items: center; gap: 0.5rem;">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        <span><strong><?php esc_html_e( 'New Cohort Enrolling:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Online & In-Person Doula Dual Certification Training', 'doula-alliance' ); ?></span>
      </div>
      <div class="top-bar-links">
        <a href="tel:<?php echo esc_attr( preg_replace('/[^0-9+]/', '', $phone) ); ?>">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <?php echo esc_html( $phone ); ?>
        </a>
        <a href="mailto:<?php echo esc_attr( $email ); ?>">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          <?php echo esc_html( $email ); ?>
        </a>
        <a href="#insurance"><?php esc_html_e( 'Coverage & Medicaid', 'doula-alliance' ); ?></a>
      </div>
    </div>
  </div>

  <!-- Primary Site Header & Navigation -->
  <header class="site-header">
    <div class="container">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo" aria-label="<?php esc_attr_e( 'The Doula Alliance Home', 'doula-alliance' ); ?>">
        <?php if ( has_custom_logo() ) : ?>
            <?php the_custom_logo(); ?>
        <?php else : ?>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="310" height="44">
        <?php endif; ?>
      </a>

      <!-- Desktop & Mobile Navigation (Scope-matched tabs) -->
      <nav class="main-nav" aria-label="<?php esc_attr_e( 'Main Navigation', 'doula-alliance' ); ?>">
        <ul class="nav-menu" id="navMenu">
          <li><a href="#our-story" class="nav-link"><?php esc_html_e( 'Our Story', 'doula-alliance' ); ?></a></li>
          <li><a href="#training" class="nav-link"><?php esc_html_e( 'Doula Training', 'doula-alliance' ); ?></a></li>
          <li><a href="#insurance" class="nav-link"><?php esc_html_e( 'Insurance Coverage', 'doula-alliance' ); ?></a></li>
          <li><a href="#video-tour" class="nav-link"><?php esc_html_e( 'Video Tour', 'doula-alliance' ); ?></a></li>
          <li><a href="#faq" class="nav-link"><?php esc_html_e( 'FAQ', 'doula-alliance' ); ?></a></li>
          <li><a href="#contact" class="nav-link"><?php esc_html_e( 'Request Information', 'doula-alliance' ); ?></a></li>
          <li><a href="#booking" class="btn btn-primary" style="padding: 0.65rem 1.45rem; font-size: 0.9rem;"><?php esc_html_e( 'Book Now!', 'doula-alliance' ); ?></a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <button class="mobile-toggle" id="mobileToggle" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'doula-alliance' ); ?>" aria-expanded="false">
          <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
    </div>
  </header>
