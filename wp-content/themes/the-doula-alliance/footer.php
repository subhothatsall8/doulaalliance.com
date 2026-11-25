<?php
/**
 * The Doula Alliance - Footer Template
 *
 * @package Doula_Alliance
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$phone    = get_theme_mod( 'doula_phone', '(800) 555-DOULA' );
$fax      = get_theme_mod( 'doula_fax', '(800) 555-3686' );
$email    = get_theme_mod( 'doula_email', 'info@doulaalliance.com' );
$whatsapp = get_theme_mod( 'doula_whatsapp', '18005553685' );
$fb       = get_theme_mod( 'doula_facebook', 'https://facebook.com/thedoulaalliance' );
$ig       = get_theme_mod( 'doula_instagram', 'https://instagram.com/thedoulaalliance' );
$tiktok   = get_theme_mod( 'doula_tiktok', 'https://tiktok.com/@thedoulaalliance' );
$youtube  = get_theme_mod( 'doula_youtube', 'https://youtube.com/@thedoulaalliance' );
?>

  <!-- Sticky Floating WhatsApp Direct Contact Button -->
  <a href="https://wa.me/<?php echo esc_attr( preg_replace('/[^0-9]/', '', $whatsapp) ); ?>?text=<?php echo rawurlencode('Hi The Doula Alliance! I would like to connect with your team.'); ?>" class="whatsapp-float" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat directly on WhatsApp', 'doula-alliance' ); ?>">
    <span class="whatsapp-tooltip"><?php esc_html_e( 'Chat with us on WhatsApp', 'doula-alliance' ); ?></span>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 2C6.511 2 2.024 6.486 2.024 12.008c0 1.944.557 3.763 1.526 5.31L2 22l4.832-1.507c1.479.873 3.208 1.373 5.061 1.373 5.522 0 10.012-4.486 10.012-10.008C21.905 6.486 17.553 2 12.031 2z"/></svg>
  </a>

  <!-- Site Footer (Standardized with Phone, Fax, Email, FB, IG, TikTok, YouTube) -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <!-- Brand Info -->
        <div>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-light.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="260" height="42">
          </a>
          <p class="footer-desc">
            <?php esc_html_e( 'The Doula Alliance provides comprehensive birth and postpartum certification, professional business coaching, and empowering maternal support nationwide.', 'doula-alliance' ); ?>
          </p>
          <!-- Social Profiles -->
          <div class="social-links">
            <a href="<?php echo esc_url( $fb ); ?>" class="social-icon-btn" aria-label="Facebook Profile" target="_blank" rel="noopener">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="<?php echo esc_url( $ig ); ?>" class="social-icon-btn" aria-label="Instagram Profile" target="_blank" rel="noopener">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            <a href="<?php echo esc_url( $tiktok ); ?>" class="social-icon-btn" aria-label="TikTok Profile" target="_blank" rel="noopener">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
            </a>
            <a href="<?php echo esc_url( $youtube ); ?>" class="social-icon-btn" aria-label="YouTube Channel" target="_blank" rel="noopener">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
          </div>
        </div>

        <!-- Quick Navigation -->
        <div>
          <h4 class="footer-title"><?php esc_html_e( 'Navigation', 'doula-alliance' ); ?></h4>
          <ul class="footer-links">
            <li><a href="#our-story"><?php esc_html_e( 'Our Story & Founders', 'doula-alliance' ); ?></a></li>
            <li><a href="#training"><?php esc_html_e( 'Doula Training Programs', 'doula-alliance' ); ?></a></li>
            <li><a href="#insurance"><?php esc_html_e( 'Insurance & Medicaid', 'doula-alliance' ); ?></a></li>
            <li><a href="#video-tour"><?php esc_html_e( 'Video Overview', 'doula-alliance' ); ?></a></li>
            <li><a href="#faq"><?php esc_html_e( 'Frequently Asked Questions', 'doula-alliance' ); ?></a></li>
          </ul>
        </div>

        <!-- Admissions & Programs -->
        <div>
          <h4 class="footer-title"><?php esc_html_e( 'Certifications', 'doula-alliance' ); ?></h4>
          <ul class="footer-links">
            <li><a href="#training"><?php esc_html_e( 'Online Dual Certification', 'doula-alliance' ); ?></a></li>
            <li><a href="#training"><?php esc_html_e( 'Group In-Person Workshops', 'doula-alliance' ); ?></a></li>
            <li><a href="#booking"><?php esc_html_e( 'Book Now!', 'doula-alliance' ); ?></a></li>
            <li><a href="#contact"><?php esc_html_e( 'Request Information', 'doula-alliance' ); ?></a></li>
            <li><a href="#eligibility"><?php esc_html_e( 'Coverage Eligibility', 'doula-alliance' ); ?></a></li>
          </ul>
        </div>

        <!-- Contact & Direct Details (Phone, Fax, Email, WhatsApp) -->
        <div>
          <h4 class="footer-title"><?php esc_html_e( 'Direct Contact', 'doula-alliance' ); ?></h4>
          <p style="font-size: 0.95rem; margin-bottom: 0.65rem; color: #FAF7F2; line-height: 1.8;">
            <strong><?php esc_html_e( 'Phone:', 'doula-alliance' ); ?></strong> <?php echo esc_html( $phone ); ?><br>
            <strong><?php esc_html_e( 'Fax:', 'doula-alliance' ); ?></strong> <?php echo esc_html( $fax ); ?><br>
            <strong><?php esc_html_e( 'Email:', 'doula-alliance' ); ?></strong> <?php echo esc_html( $email ); ?><br>
            <strong><?php esc_html_e( 'WhatsApp:', 'doula-alliance' ); ?></strong> +<?php echo esc_html( $whatsapp ); ?>
          </p>
          <div style="margin-top: 1.25rem;">
            <a href="#booking" class="btn btn-primary" style="min-height: 40px; padding: 0.6rem 1.45rem; font-size: 0.875rem;"><?php esc_html_e( 'Reserve Appointment', 'doula-alliance' ); ?></a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          © 2007–<?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'doula-alliance' ); ?>
        </div>
        <div style="display: flex; gap: 1.75rem;">
          <a href="#"><?php esc_html_e( 'Privacy Policy', 'doula-alliance' ); ?></a>
          <a href="#"><?php esc_html_e( 'Terms of Service', 'doula-alliance' ); ?></a>
          <a href="#"><?php esc_html_e( 'HIPAA Compliance Notice', 'doula-alliance' ); ?></a>
        </div>
      </div>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>
