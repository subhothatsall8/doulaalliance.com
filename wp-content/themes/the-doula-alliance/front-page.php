<?php
/**
 * The Doula Alliance - Main Homepage Template
 *
 * @package Doula_Alliance
 */

get_header();

$youtube_id        = get_theme_mod( 'doula_youtube_id', 'dQw4w9WgXcQ' );
$booking_shortcode = get_theme_mod( 'doula_booking_shortcode', '' );
$whatsapp          = get_theme_mod( 'doula_whatsapp', '18005553685' );
?>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-grid">
        <div class="hero-content">
          <span class="badge-pill">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            <?php esc_html_e( 'Founded in 2007 • Serving Doulas & Families Nationwide', 'doula-alliance' ); ?>
          </span>
          <h1><?php esc_html_e( 'Doulas make a difference. We bring them together.', 'doula-alliance' ); ?></h1>
          <p class="hero-subtitle">
            <?php esc_html_e( "We don't just train doulas—we foster an enduring sisterhood. Whether you are an expectant parent seeking loving, continuous support or an aspiring doula ready to master both compassionate care and a thriving business, you belong here.", 'doula-alliance' ); ?>
          </p>

          <div class="hero-cta-group">
            <a href="#booking" class="btn btn-primary">
              <span><?php esc_html_e( 'Book an Intake / Consultation', 'doula-alliance' ); ?></span>
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="https://wa.me/<?php echo esc_attr( preg_replace('/[^0-9]/', '', $whatsapp) ); ?>?text=<?php echo rawurlencode('Hello The Doula Alliance! I would like more information about your services and training.'); ?>" class="btn btn-whatsapp" target="_blank" rel="noopener">
              <svg width="19" height="19" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 2C6.511 2 2.024 6.486 2.024 12.008c0 1.944.557 3.763 1.526 5.31L2 22l4.832-1.507c1.479.873 3.208 1.373 5.061 1.373 5.522 0 10.012-4.486 10.012-10.008C21.905 6.486 17.553 2 12.031 2z"/></svg>
              <span><?php esc_html_e( 'Direct WhatsApp Chat', 'doula-alliance' ); ?></span>
            </a>
            <a href="#contact" class="btn btn-secondary"><?php esc_html_e( 'Request Information', 'doula-alliance' ); ?></a>
          </div>

          <div class="hero-social-proof">
            <div class="avatar-stack">
              <div class="avatar-circle">TD</div>
              <div class="avatar-circle">LD</div>
              <div class="avatar-circle">DF</div>
              <div class="avatar-circle">DW</div>
            </div>
            <div class="proof-text">
              <div class="proof-stars">★★★★★</div>
              <strong><?php esc_html_e( 'Over 1,200+ Certified Doulas', 'doula-alliance' ); ?></strong> &amp; <?php esc_html_e( 'Thousands of Empowered Births', 'doula-alliance' ); ?>
            </div>
          </div>
        </div>

        <div class="hero-visual">
          <div class="hero-card-main">
            <div class="hero-img-wrap">
              <img src="https://images.unsplash.com/photo-1544126592-807ade215a0b?auto=format&fit=crop&w=900&q=80" alt="Loving newborn and mother maternity care" loading="lazy">
            </div>
            <div class="floating-badge">
              <div class="floating-badge-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              </div>
              <div>
                <strong style="display:block; font-size:0.95rem; color:var(--color-primary);"><?php esc_html_e( 'Dual Certification', 'doula-alliance' ); ?></strong>
                <span style="font-size:0.825rem; color:var(--color-sage); font-weight:700;"><?php esc_html_e( 'Birth & Postpartum in One Course', 'doula-alliance' ); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- "See if I'm eligible" Header with Clean Colored Background (Scope Matched) -->
  <section class="eligibility-strip" id="eligibility">
    <div class="container">
      <div class="eligibility-box">
        <div class="eligibility-content">
          <span class="badge-pill badge-terracotta"><?php esc_html_e( 'Insurance & Community Support', 'doula-alliance' ); ?></span>
          <h3><?php esc_html_e( 'See if I’m Eligible for Fully Covered Doula Care', 'doula-alliance' ); ?></h3>
          <p>
            <?php esc_html_e( 'Many health insurance policies, state Medicaid programs, FSA/HSA accounts, and maternal health grants now cover or reimburse birth and postpartum doula services. Check your coverage options in minutes.', 'doula-alliance' ); ?>
          </p>
        </div>
        <div>
          <a href="#contact" class="btn btn-terracotta">
            <span><?php esc_html_e( 'Check My Eligibility Now', 'doula-alliance' ); ?></span>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 4 Core Foundation Paragraphs (Standardized to The Doula Alliance, inclusive language) -->
  <section class="section section-cream" id="our-story">
    <div class="container">
      <div class="section-header">
        <span class="badge-pill"><?php esc_html_e( 'Our Heritage & Purpose', 'doula-alliance' ); ?></span>
        <h2><?php esc_html_e( 'Built on Sisterhood, Mentorship & Bridge-Building', 'doula-alliance' ); ?></h2>
        <p>
          <?php esc_html_e( 'Founded in 2007 by seasoned doulas Tracey Dahlen and Donna Wallace, The Doula Alliance emerged to bridge the crucial gap between medical providers and maternity advocates.', 'doula-alliance' ); ?>
        </p>
      </div>

      <div class="pillars-grid">
        <!-- Paragraph 1 -->
        <div class="pillar-card">
          <div class="pillar-icon-box">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3>1. <?php esc_html_e( 'Longing for Sisterhood', 'doula-alliance' ); ?></h3>
          <p>
            <?php esc_html_e( 'Longing for genuine sisterhood and needing reliable peer support, The Doula Alliance started to emerge in 2007. We spent our formative years building an alliance with active doulas, spreading knowledge across our communities, and bridging the divide between doctors, midwives, nurses, and doulas—uniting everyone on the same caring team for mom and baby.', 'doula-alliance' ); ?>
          </p>
        </div>

        <!-- Paragraph 2 -->
        <div class="pillar-card">
          <div class="pillar-icon-box">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </div>
          <h3>2. <?php esc_html_e( 'Community Outreach', 'doula-alliance' ); ?></h3>
          <p>
            <?php esc_html_e( 'Through interactive doula talks and luncheons at clinics and hospitals, we familiarized medical teams with evidence-based doula practices while learning from hospital protocols. We created a respected name for doulas in our community, fostering sustainable careers and meeting the overwhelming demand for compassionate, comprehensive training.', 'doula-alliance' ); ?>
          </p>
        </div>

        <!-- Paragraph 3 -->
        <div class="pillar-card">
          <div class="pillar-icon-box">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </div>
          <h3>3. <?php esc_html_e( 'Complete Training Curriculum', 'doula-alliance' ); ?></h3>
          <p>
            <?php esc_html_e( 'We created an all-inclusive doula training curriculum synthesizing years of practical birth room experience with modern evidence-based practices. Guided by trainers Tracey and Laura Dahlen, we mentor each student personally, providing the exact business tools, intake contracts, and clinical comfort techniques required to succeed immediately upon graduation.', 'doula-alliance' ); ?>
          </p>
        </div>

        <!-- Paragraph 4 -->
        <div class="pillar-card">
          <div class="pillar-icon-box">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          </div>
          <h3>4. <?php esc_html_e( 'Non-Judgmental Support', 'doula-alliance' ); ?></h3>
          <p>
            <?php esc_html_e( 'Doulas build an empathetic bond with their clients, providing continuous emotional and practical comfort without bias or judgment. We actively listen, validate, and educate families throughout their transition to parenthood. Being invited into the sacred space of birth is a profound privilege, and our mission is to support you every step of the journey.', 'doula-alliance' ); ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Dedicated Insurance Coverage Section (Scope Matched) -->
  <section class="section section-alt" id="insurance">
    <div class="container">
      <div class="insurance-grid">
        <div>
          <span class="badge-pill badge-terracotta"><?php esc_html_e( 'Financial Accessibility', 'doula-alliance' ); ?></span>
          <h2><?php esc_html_e( 'Insurance Coverage & Reimbursement Support', 'doula-alliance' ); ?></h2>
          <p>
            <?php esc_html_e( 'Doula care is an essential maternal health service, not a luxury. We actively assist clients in securing reimbursement through insurance providers, state programs, and flexible spending benefits.', 'doula-alliance' ); ?>
          </p>

          <div class="insurance-badges">
            <span class="ins-badge">
              <svg width="18" height="18" fill="none" stroke="var(--color-sage)" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <?php esc_html_e( 'Medicaid & State Managed Care', 'doula-alliance' ); ?>
            </span>
            <span class="ins-badge">
              <svg width="18" height="18" fill="none" stroke="var(--color-sage)" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
              <?php esc_html_e( 'FSA / HSA Eligible', 'doula-alliance' ); ?>
            </span>
            <span class="ins-badge">
              <svg width="18" height="18" fill="none" stroke="var(--color-sage)" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              <?php esc_html_e( 'Superbill Provided', 'doula-alliance' ); ?>
            </span>
            <span class="ins-badge">
              <svg width="18" height="18" fill="none" stroke="var(--color-sage)" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
              <?php esc_html_e( 'Commercial Insurance', 'doula-alliance' ); ?>
            </span>
          </div>

          <ul class="check-list">
            <li>
              <span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span>
              <strong><?php esc_html_e( 'Itemized Superbills:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'We supply properly coded NPI / taxonomy invoices with standard CPT and ICD-10 diagnosis codes.', 'doula-alliance' ); ?>
            </li>
            <li>
              <span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span>
              <strong><?php esc_html_e( 'Medicaid / Community Programs:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Qualified clients in participating states can receive fully subsidized birth and postpartum care.', 'doula-alliance' ); ?>
            </li>
            <li>
              <span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span>
              <strong><?php esc_html_e( 'Flexible Payment Schedules:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Transparent deposit schedules paired with customizable interest-free milestone plans.', 'doula-alliance' ); ?>
            </li>
          </ul>

          <a href="#contact" class="btn btn-primary" style="margin-top: 1rem;"><?php esc_html_e( 'Verify Your Insurance Plan', 'doula-alliance' ); ?></a>
        </div>

        <div class="ins-card">
          <h3 style="font-size: 1.55rem; margin-bottom: 1.15rem;"><?php esc_html_e( 'How Reimbursement Works', 'doula-alliance' ); ?></h3>
          <ol style="padding-left: 1.25rem; margin-bottom: 1.75rem; color: var(--color-body); line-height: 1.85;">
            <li><strong><?php esc_html_e( 'Schedule Consultation:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Reserve your intake slot and note your current insurance provider.', 'doula-alliance' ); ?></li>
            <li><strong><?php esc_html_e( 'Care Delivery:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Receive comprehensive prenatal, labor, and postpartum doula visits.', 'doula-alliance' ); ?></li>
            <li><strong><?php esc_html_e( 'Receive Superbill:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Upon service delivery, we furnish complete claims documentation.', 'doula-alliance' ); ?></li>
            <li><strong><?php esc_html_e( 'Submit Claim:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Submit directly to your insurer or health savings plan for reimbursement.', 'doula-alliance' ); ?></li>
          </ol>
          <div style="background: var(--color-cream); padding: 1.15rem 1.25rem; border-radius: var(--radius-md); font-size: 0.9rem; color: var(--color-body); border: 1px solid var(--color-sand); display: flex; gap: 0.75rem; align-items: flex-start;">
            <svg width="20" height="20" fill="none" stroke="var(--color-sage)" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink: 0; margin-top: 0.15rem;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <div>
              <strong><?php esc_html_e( 'Benefits Assistance:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Our client advocacy team is happy to guide you through insurer pre-authorization and documentation.', 'doula-alliance' ); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Reusable Dedicated YouTube Video Embed Block (Easily managed in WP Customizer) -->
  <section class="section section-cream" id="video-tour">
    <div class="container">
      <div class="section-header">
        <span class="badge-pill"><?php esc_html_e( 'Video Walkthrough', 'doula-alliance' ); ?></span>
        <h2><?php esc_html_e( 'Inside The Doula Alliance Experience', 'doula-alliance' ); ?></h2>
        <p><?php esc_html_e( 'Watch our trainers explain our dual-certification approach, hands-on comfort tools, and business mentorship.', 'doula-alliance' ); ?></p>
      </div>

      <div class="video-block-container">
        <!-- Reusable 16:9 Aspect Ratio Embed Block -->
        <div class="video-responsive-wrap">
          <iframe 
            src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $youtube_id ); ?>?rel=0&modestbranding=1" 
            title="<?php esc_attr_e( 'The Doula Alliance Orientation & Program Guide', 'doula-alliance' ); ?>" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
          </iframe>
        </div>
        
        <div class="video-meta-bar">
          <div>
            <strong style="color:var(--color-primary); display:block; font-size:1.1rem; font-family:var(--font-serif);"><?php esc_html_e( 'The Doula Alliance Orientation & Program Guide', 'doula-alliance' ); ?></strong>
            <span style="color:var(--color-body-muted); font-size:0.875rem;"><?php esc_html_e( 'Hosted by Tracey & Laura Dahlen', 'doula-alliance' ); ?></span>
          </div>
          <div>
            <a href="<?php echo esc_url( get_theme_mod( 'doula_youtube', 'https://youtube.com/@thedoulaalliance' ) ); ?>" target="_blank" rel="noopener" class="btn btn-secondary" style="min-height: 40px; padding: 0.5rem 1.35rem; font-size: 0.875rem;">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
              <span><?php esc_html_e( 'Visit YouTube Channel', 'doula-alliance' ); ?></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Doula Training Overview -->
  <section class="section section-alt" id="training">
    <div class="container">
      <div class="section-header">
        <span class="badge-pill"><?php esc_html_e( 'Professional Certification', 'doula-alliance' ); ?></span>
        <h2><?php esc_html_e( 'Online or Hands-On Group Certification', 'doula-alliance' ); ?></h2>
        <p><?php esc_html_e( 'Comprehensive training covering birth physiology, comfort measures, herbal support, and real-world business execution.', 'doula-alliance' ); ?></p>
      </div>

      <div class="pillars-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        <!-- Online Training -->
        <div class="pillar-card" style="border-top: 4px solid var(--color-sage);">
          <div class="pillar-icon-box">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          </div>
          <h3><?php esc_html_e( 'Online Independent Training', 'doula-alliance' ); ?></h3>
          <p>
            <?php esc_html_e( 'Study flexibly from anywhere in the world. Complete 6 in-depth modular units covering anatomy, labor support, postpartum recovery, breastfeeding, hospital protocols, and Unit 6 business setup.', 'doula-alliance' ); ?>
          </p>
          <ul class="check-list" style="margin-top: 1.25rem;">
            <li><span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span><?php esc_html_e( 'Zero annual re-certification fees', 'doula-alliance' ); ?></li>
            <li><span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span><?php esc_html_e( 'Lifetime access to business document library', 'doula-alliance' ); ?></li>
            <li><span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span><?php esc_html_e( 'Direct mentor evaluation of test submissions', 'doula-alliance' ); ?></li>
          </ul>
          <div style="margin-top: 1.75rem;">
            <a href="#booking" class="btn btn-primary" style="width: 100%;"><?php esc_html_e( 'Enroll in Online Training', 'doula-alliance' ); ?></a>
          </div>
        </div>

        <!-- Group / Mentored Workshop -->
        <div class="pillar-card" style="border-top: 4px solid var(--color-terracotta);">
          <div class="pillar-icon-box" style="background: var(--color-terracotta-soft); color: var(--color-terracotta);">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3><?php esc_html_e( 'Group Workshops & Mentorship', 'doula-alliance' ); ?></h3>
          <p>
            <?php esc_html_e( 'Immersive in-person group training held at clinics, birthing centers, and conference suites. Practice hands-on acupressure, rebozo techniques, essential oil blending, and birth simulations.', 'doula-alliance' ); ?>
          </p>
          <ul class="check-list" style="margin-top: 1.25rem;">
            <li><span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span><?php esc_html_e( 'Hands-on comfort measure labs', 'doula-alliance' ); ?></li>
            <li><span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span><?php esc_html_e( 'Local sisterhood networking & co-doula pairings', 'doula-alliance' ); ?></li>
            <li><span class="check-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span><?php esc_html_e( '3 shadowed certifying births support', 'doula-alliance' ); ?></li>
          </ul>
          <div style="margin-top: 1.75rem;">
            <a href="#contact" class="btn btn-terracotta" style="width: 100%;"><?php esc_html_e( 'Inquire About Next Cohort', 'doula-alliance' ); ?></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Interactive Reservation & Deposit System (Amelia, Bookly, or Built-In) -->
  <section class="section section-cream booking-section" id="booking">
    <div class="container">
      <div class="section-header">
        <span class="badge-pill"><?php esc_html_e( 'Reserve Schedule', 'doula-alliance' ); ?></span>
        <h2><?php esc_html_e( 'Book Your Consultation & Training Deposit', 'doula-alliance' ); ?></h2>
        <p><?php esc_html_e( 'Select your preferred appointment date and time slot. Our system confirms your slot with automated calendar sync and deposit checkout.', 'doula-alliance' ); ?></p>
      </div>

      <div class="booking-wrapper">
        <!-- Sidebar Info -->
        <div class="booking-sidebar">
          <div>
            <span style="color:#A4B584; font-weight:700; text-transform:uppercase; font-size:0.8rem; letter-spacing:1px;"><?php esc_html_e( 'Booking Overview', 'doula-alliance' ); ?></span>
            <h3 style="margin-top: 0.5rem;"><?php esc_html_e( 'Initial Client Consultation & Enrollment', 'doula-alliance' ); ?></h3>
            <p>
              <?php esc_html_e( 'Meet one-on-one with a Senior Doula Coordinator to discuss birth goals, certification paths, insurance eligibility, or postpartum support.', 'doula-alliance' ); ?>
            </p>

            <div style="margin-top: 2rem;">
              <div class="booking-perk-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <div>
                  <strong><?php esc_html_e( '45-Minute Session', 'doula-alliance' ); ?></strong>
                  <div style="font-size:0.875rem; color:#D2CDC2;"><?php esc_html_e( 'Conducted via Zoom video or phone consultation', 'doula-alliance' ); ?></div>
                </div>
              </div>

              <div class="booking-perk-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                <div>
                  <strong><?php esc_html_e( 'Integrated Deposit System', 'doula-alliance' ); ?></strong>
                  <div style="font-size:0.875rem; color:#D2CDC2;"><?php esc_html_e( 'Compatible with Amelia / Bookly + Stripe & PayPal', 'doula-alliance' ); ?></div>
                </div>
              </div>

              <div class="booking-perk-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <div>
                  <strong><?php esc_html_e( 'Instant Confirmation', 'doula-alliance' ); ?></strong>
                  <div style="font-size:0.875rem; color:#D2CDC2;"><?php esc_html_e( 'Automated calendar invite delivered straight to your inbox', 'doula-alliance' ); ?></div>
                </div>
              </div>
            </div>
          </div>

          <div style="border-top: 1px solid rgba(255,255,255,0.12); padding-top: 1.75rem;">
            <span style="font-size: 0.875rem; color: #D2CDC2;"><?php esc_html_e( 'Prefer direct phone or chat?', 'doula-alliance' ); ?></span>
            <div style="margin-top: 0.4rem; font-weight: 600; color: #FFFFFF; font-size: 0.95rem;">
              Call: <?php echo esc_html( get_theme_mod( 'doula_phone', '(800) 555-DOULA' ) ); ?> | WhatsApp: +<?php echo esc_html( $whatsapp ); ?>
            </div>
          </div>
        </div>

        <!-- Main Booking Panel -->
        <div class="booking-main-panel">
          <?php if ( ! empty( $booking_shortcode ) ) : ?>
              <!-- Render WordPress Plugin Shortcode (Amelia, Bookly, WooCommerce Bookings) -->
              <div class="wp-booking-plugin-container">
                  <?php echo do_shortcode( $booking_shortcode ); ?>
              </div>
          <?php else : ?>
              <!-- Built-in Clean Booking & Slot Selector -->
              <form id="bookingForm" novalidate>
                <div class="calendar-controls">
                  <span class="month-label"><?php esc_html_e( '1. Choose Appointment Date', 'doula-alliance' ); ?></span>
                  <span style="font-size: 0.85rem; color: var(--color-sage); font-weight: 700;"><?php esc_html_e( 'Live Availability', 'doula-alliance' ); ?></span>
                </div>

                <div class="date-chips-scroller" id="dateChipsContainer" role="radiogroup" aria-label="<?php esc_attr_e( 'Available appointment dates', 'doula-alliance' ); ?>"></div>
                <input type="hidden" name="bookingDate" id="bookingDate">

                <label class="form-label" style="margin-bottom: 0.75rem;"><?php esc_html_e( '2. Select Preferred Time Slot (EST)', 'doula-alliance' ); ?></label>
                <div class="time-slots-grid" id="timeSlotsContainer" role="radiogroup" aria-label="<?php esc_attr_e( 'Available appointment times', 'doula-alliance' ); ?>">
                  <button type="button" class="slot-btn selected" data-time="09:00 AM">09:00 AM</button>
                  <button type="button" class="slot-btn" data-time="10:30 AM">10:30 AM</button>
                  <button type="button" class="slot-btn" data-time="01:00 PM">01:00 PM</button>
                  <button type="button" class="slot-btn" data-time="02:30 PM">02:30 PM</button>
                  <button type="button" class="slot-btn" data-time="04:00 PM">04:00 PM</button>
                  <button type="button" class="slot-btn" data-time="05:30 PM">05:30 PM</button>
                </div>
                <input type="hidden" name="bookingTime" id="bookingTime" value="09:00 AM">

                <div style="border-top: 1px solid var(--color-sand); padding-top: 1.75rem; margin-top: 1rem;">
                  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                    <div class="form-group">
                      <label class="form-label" for="clientName"><?php esc_html_e( 'Full Name *', 'doula-alliance' ); ?></label>
                      <input type="text" class="form-control" id="clientName" name="clientName" placeholder="e.g. Sarah Jenkins" required>
                    </div>
                    <div class="form-group">
                      <label class="form-label" for="clientEmail"><?php esc_html_e( 'Email Address *', 'doula-alliance' ); ?></label>
                      <input type="email" class="form-control" id="clientEmail" name="clientEmail" placeholder="sarah@example.com" required>
                    </div>
                  </div>

                  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                    <div class="form-group">
                      <label class="form-label" for="clientPhone"><?php esc_html_e( 'Phone / WhatsApp Number *', 'doula-alliance' ); ?></label>
                      <input type="tel" class="form-control" id="clientPhone" name="clientPhone" placeholder="+1 (555) 000-0000" required>
                    </div>
                    <div class="form-group">
                      <label class="form-label" for="serviceType"><?php esc_html_e( 'Service of Interest *', 'doula-alliance' ); ?></label>
                      <select class="form-control" id="serviceType" name="serviceType" required>
                        <option value="Birth Doula Care"><?php esc_html_e( 'Birth Doula Care & Labor Support', 'doula-alliance' ); ?></option>
                        <option value="Postpartum Doula Care"><?php esc_html_e( 'Postpartum & Infant Care', 'doula-alliance' ); ?></option>
                        <option value="Online Doula Certification"><?php esc_html_e( 'Online Doula Certification Training', 'doula-alliance' ); ?></option>
                        <option value="Group Workshop"><?php esc_html_e( 'Hands-On Group Workshop', 'doula-alliance' ); ?></option>
                        <option value="Insurance Eligibility"><?php esc_html_e( 'Insurance & Medicaid Eligibility Check', 'doula-alliance' ); ?></option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="form-label" for="bookingNotes"><?php esc_html_e( 'Notes / Due Date / Location', 'doula-alliance' ); ?></label>
                    <textarea class="form-control" id="bookingNotes" name="bookingNotes" rows="2" placeholder="<?php esc_attr_e( 'Tell us about your estimated due date, birthing center/hospital, or training goals...', 'doula-alliance' ); ?>"></textarea>
                  </div>

                  <div class="deposit-notice">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink: 0; margin-top: 0.15rem;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <div>
                      <strong><?php esc_html_e( 'Deposit & Payment System:', 'doula-alliance' ); ?></strong> <?php esc_html_e( 'Your reservation locks in your consultation slot on our live calendar. For certification enrollments, a secure deposit checkout link (Stripe / PayPal) is delivered upon intake review.', 'doula-alliance' ); ?>
                    </div>
                  </div>

                  <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.05rem; padding: 1.05rem;">
                    <span><?php esc_html_e( 'Confirm My Reservation', 'doula-alliance' ); ?></span>
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                  </button>
                </div>
              </form>

              <div id="bookingSuccess" style="display: none; margin-top: 1.75rem; background: #EEF4E8; border: 1.5px solid #617D38; padding: 1.5rem; border-radius: var(--radius-md); color: #1F241C;">
                <div style="display: flex; align-items: center; gap: 0.65rem; margin-bottom: 0.5rem;">
                  <svg width="22" height="22" fill="none" stroke="#3D5523" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <h4 style="color: #3D5523; font-size: 1.25rem;"><?php esc_html_e( 'Reservation Request Confirmed!', 'doula-alliance' ); ?></h4>
                </div>
                <p style="margin-bottom: 0.5rem; font-size: 0.975rem;">
                  <?php esc_html_e( 'Thank you for connecting with The Doula Alliance. We have reserved your requested schedule slot (', 'doula-alliance' ); ?><span id="summaryDate" style="font-weight:700;">Tomorrow</span><?php esc_html_e( ' at ', 'doula-alliance' ); ?><span id="summaryTime" style="font-weight:700;">09:00 AM</span>).
                </p>
                <p style="margin-bottom: 0; font-size: 0.875rem; color: #576152;">
                  <?php esc_html_e( 'A confirmation email has been dispatched with video meeting instructions and your preparatory intake packet.', 'doula-alliance' ); ?>
                </p>
              </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Frequently Asked Questions (Including the 2 requested additions) -->
  <section class="section section-alt" id="faq">
    <div class="container">
      <div class="section-header">
        <span class="badge-pill"><?php esc_html_e( 'Answers & Clarity', 'doula-alliance' ); ?></span>
        <h2><?php esc_html_e( 'Frequently Asked Questions', 'doula-alliance' ); ?></h2>
        <p><?php esc_html_e( 'Everything you need to know about certifying with The Doula Alliance, insurance reimbursement, and maternity care.', 'doula-alliance' ); ?></p>
      </div>

      <div class="faq-accordion">
        <!-- New FAQ 1: Added as requested -->
        <div class="faq-item active">
          <button class="faq-question" aria-expanded="true">
            <span><?php esc_html_e( 'How does the deposit and payment schedule work for doula services and training?', 'doula-alliance' ); ?></span>
            <div class="faq-icon-svg">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
          </button>
          <div class="faq-answer">
            <p>
              <?php esc_html_e( 'For doula care services, an initial deposit reserves your doula on-call window around your estimated due date, with remaining balances split into easy monthly payments completed prior to 36 weeks. For Doula Certification Training, your course fee or registration deposit provides immediate access to your downloadable units and business materials, with zero hidden recertification charges down the road.', 'doula-alliance' ); ?>
            </p>
          </div>
        </div>

        <!-- New FAQ 2: Added as requested -->
        <div class="faq-item">
          <button class="faq-question" aria-expanded="false">
            <span><?php esc_html_e( 'Can I use health insurance, Medicaid, or HSA/FSA funds to cover my doula care?', 'doula-alliance' ); ?></span>
            <div class="faq-icon-svg">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
          </button>
          <div class="faq-answer">
            <p>
              <?php esc_html_e( 'Yes! Health Savings Accounts (HSA) and Flexible Spending Accounts (FSA) cover birth and postpartum doula services nationwide. Furthermore, an increasing number of commercial health plans and state Medicaid programs reimburse doula care directly. We provide fully coded superbills (with diagnostic and CPT codes) along with intake documentation to make filing claims straightforward.', 'doula-alliance' ); ?>
            </p>
          </div>
        </div>

        <!-- Original FAQ: Age requirement -->
        <div class="faq-item">
          <button class="faq-question" aria-expanded="false">
            <span><?php esc_html_e( 'Who can take The Doula Alliance training? Can women over 50 participate?', 'doula-alliance' ); ?></span>
            <div class="faq-icon-svg">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
          </button>
          <div class="faq-answer">
            <p>
              <?php esc_html_e( 'Anyone with a heart for supporting families through pregnancy, childbirth, and postpartum is welcome. You must be at least 18 years old to hold formal certification. We are also frequently asked if women over 50 can be doulas—and the answer is an enthusiastic yes! The Doula Alliance highly respects and draws upon the seasoned wisdom of mature women. While births can be physically demanding, co-doulaing is supported and encouraged. You are never too old to answer this calling.', 'doula-alliance' ); ?>
            </p>
          </div>
        </div>

        <!-- Original FAQ: Birth vs Postpartum -->
        <div class="faq-item">
          <button class="faq-question" aria-expanded="false">
            <span><?php esc_html_e( 'Is the certification for birth doula or postpartum doula care?', 'doula-alliance' ); ?></span>
            <div class="faq-icon-svg">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
          </button>
          <div class="faq-answer">
            <p>
              <?php esc_html_e( 'The Doula Alliance trains you in both! You receive comprehensive dual education in birth and postpartum care in a single curriculum. This offers unmatched career flexibility: if you have young children or a rigid daytime schedule, you can focus on daytime postpartum doula shifts; when you have more schedule freedom, you can take on-call birth clients.', 'doula-alliance' ); ?>
            </p>
          </div>
        </div>

        <!-- Original FAQ: Recertification fees -->
        <div class="faq-item">
          <button class="faq-question" aria-expanded="false">
            <span><?php esc_html_e( 'Are there annual re-certification fees or hidden renewal costs?', 'doula-alliance' ); ?></span>
            <div class="faq-icon-svg">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
          </button>
          <div class="faq-answer">
            <p>
              <?php esc_html_e( 'No. Once certified with The Doula Alliance, you never have to pay annual re-certification fees to keep your credential active. All foundational forms, contracts, and business templates in Unit 6 are included in your initial enrollment with lifetime access.', 'doula-alliance' ); ?>
            </p>
          </div>
        </div>

        <!-- Original FAQ: State / International validity -->
        <div class="faq-item">
          <button class="faq-question" aria-expanded="false">
            <span><?php esc_html_e( 'Does this certification work in every state and internationally?', 'doula-alliance' ); ?></span>
            <div class="faq-icon-svg">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
          </button>
          <div class="faq-answer">
            <p>
              <?php esc_html_e( 'Yes. Your Doula Alliance certification is valid across all 50 U.S. states and internationally. Our curriculum equips you to navigate local hospital protocols, birthing centers, and regional licensing requirements anywhere you choose to practice.', 'doula-alliance' ); ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Real Client & Doula Testimonials -->
  <section class="section section-cream">
    <div class="container">
      <div class="section-header">
        <span class="badge-pill"><?php esc_html_e( 'Real Community Voices', 'doula-alliance' ); ?></span>
        <h2><?php esc_html_e( 'Loved by Doulas & Growing Families', 'doula-alliance' ); ?></h2>
        <p><?php esc_html_e( 'Read experiences from certified doulas who launched thriving practices with The Doula Alliance.', 'doula-alliance' ); ?></p>
      </div>

      <div class="testimonial-grid">
        <div class="testimonial-card">
          <p class="testimonial-quote">
            "<?php esc_html_e( 'I began my doula training elsewhere, but felt lost on how to actually build a business. The Doula Alliance filled in every missing gap! Unit 6 alone—with its business binder, client intake documents, and contract templates—transformed my passionate calling into a sustainable, full-time career.', 'doula-alliance' ); ?>"
          </p>
          <div class="testimonial-author">
            <div class="avatar-circle" style="background:#FAF1EB; color:#B6533A;">DF</div>
            <div class="author-meta">
              <strong>Denise Foreman, CD</strong>
              <span><?php esc_html_e( 'Certified Doula Alliance Graduate', 'doula-alliance' ); ?></span>
            </div>
          </div>
        </div>

        <div class="testimonial-card">
          <p class="testimonial-quote">
            "<?php esc_html_e( 'Having Tracey and Laura by my side during my early certifying births provided invaluable reassurance. The Doula Alliance isn\'t just a certification mill; it is a genuine family and a sisterhood that continues to support me years after completing my training.', 'doula-alliance' ); ?>"
          </p>
          <div class="testimonial-author">
            <div class="avatar-circle" style="background:#EEF4E8; color:#3D5523;">ML</div>
            <div class="author-meta">
              <strong>Mariah Lindstrom</strong>
              <span><?php esc_html_e( 'Birth & Postpartum Doula', 'doula-alliance' ); ?></span>
            </div>
          </div>
        </div>

        <div class="testimonial-card">
          <p class="testimonial-quote">
            "<?php esc_html_e( 'As first-time parents, having a certified Doula Alliance advocate present during our 26-hour labor was the single best decision we made. She brought calm, evidence-based reassurance, and practical comfort when we needed it most.', 'doula-alliance' ); ?>"
          </p>
          <div class="testimonial-author">
            <div class="avatar-circle" style="background:#FAF7F2; color:#1F241C;">JR</div>
            <div class="author-meta">
              <strong>Jessica &amp; Robert K.</strong>
              <span><?php esc_html_e( 'Empowered Parents', 'doula-alliance' ); ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact & Request Information Form -->
  <section class="section section-alt" id="contact">
    <div class="container">
      <div class="section-header">
        <span class="badge-pill"><?php esc_html_e( 'Get In Touch', 'doula-alliance' ); ?></span>
        <h2><?php esc_html_e( 'Request Information or Connect With Our Team', 'doula-alliance' ); ?></h2>
        <p><?php esc_html_e( 'Have questions about certification, hosting a workshop in your city, or booking a doula? We promise to respond promptly within 24 hours.', 'doula-alliance' ); ?></p>
      </div>

      <div style="max-width: 740px; margin: 0 auto; background: var(--color-white); border: 1.5px solid var(--color-sand); border-radius: var(--radius-xl); padding: 3.5rem 3rem; box-shadow: var(--shadow-md);">
        <form id="contactInquiryForm" novalidate>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
            <div class="form-group">
              <label class="form-label" for="contactName"><?php esc_html_e( 'Your Name *', 'doula-alliance' ); ?></label>
              <input type="text" class="form-control" id="contactName" name="name" placeholder="Jane Doe" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="contactEmail"><?php esc_html_e( 'Email Address *', 'doula-alliance' ); ?></label>
              <input type="email" class="form-control" id="contactEmail" name="email" placeholder="jane@example.com" required>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
            <div class="form-group">
              <label class="form-label" for="contactPhone"><?php esc_html_e( 'Phone / WhatsApp', 'doula-alliance' ); ?></label>
              <input type="tel" class="form-control" id="contactPhone" name="phone" placeholder="+1 (555) 000-0000">
            </div>
            <div class="form-group">
              <label class="form-label" for="inquiryType"><?php esc_html_e( 'Topic of Inquiry *', 'doula-alliance' ); ?></label>
              <select class="form-control" id="inquiryType" name="inquiryType">
                <option value="General Information"><?php esc_html_e( 'Request Information', 'doula-alliance' ); ?></option>
                <option value="Online Training"><?php esc_html_e( 'Online Doula Certification', 'doula-alliance' ); ?></option>
                <option value="Group Workshop"><?php esc_html_e( 'Host a Workshop in My Area', 'doula-alliance' ); ?></option>
                <option value="Hire a Doula"><?php esc_html_e( 'Find a Doula for My Birth', 'doula-alliance' ); ?></option>
                <option value="Insurance Assistance"><?php esc_html_e( 'Insurance & Medicaid Question', 'doula-alliance' ); ?></option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="contactMessage"><?php esc_html_e( 'How can we assist you? *', 'doula-alliance' ); ?></label>
            <textarea class="form-control" id="contactMessage" name="message" rows="4" placeholder="<?php esc_attr_e( 'Share your questions, city/state, or specific needs...', 'doula-alliance' ); ?>" required></textarea>
          </div>

          <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-top: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex-grow: 1; padding: 1rem 1.85rem;">
              <span><?php esc_html_e( 'Submit Information Request', 'doula-alliance' ); ?></span>
            </button>
            <a href="https://wa.me/<?php echo esc_attr( preg_replace('/[^0-9]/', '', $whatsapp) ); ?>?text=<?php echo rawurlencode('Hello The Doula Alliance! I have an inquiry regarding doula services.'); ?>" class="btn btn-whatsapp" target="_blank" rel="noopener">
              <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 2C6.511 2 2.024 6.486 2.024 12.008c0 1.944.557 3.763 1.526 5.31L2 22l4.832-1.507c1.479.873 3.208 1.373 5.061 1.373 5.522 0 10.012-4.486 10.012-10.008C21.905 6.486 17.553 2 12.031 2z"/></svg>
              <span><?php esc_html_e( 'Quick WhatsApp', 'doula-alliance' ); ?></span>
            </a>
          </div>
        </form>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
