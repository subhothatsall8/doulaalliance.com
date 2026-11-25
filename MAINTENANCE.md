# The Doula Alliance — Client Hand-Off & Quick Maintenance Guide

Congratulations on the newly re-architected website for **The Doula Alliance**!
This guide explains how to upload, maintain, and customize your website on your own hosting provider.

---

## 1. File Structure Overview

```
doulaalliance.com/
├── index.html            <- Main landing page (all sections, SEO, schema, CTAs)
├── contact.php           <- Server-side mail handler (PHP for cPanel / standard hosting)
├── robots.txt            <- Search engine crawler directives
├── sitemap.xml           <- XML sitemap for Google Search Console indexation
├── brand/
│   ├── logo.svg          <- Primary typographic logo (for light backgrounds)
│   ├── logo-light.svg    <- Inverted typographic logo (for dark footer)
│   └── style-guide.md    <- Brand design tokens, hex codes, typography rules
├── css/
│   └── styles.css        <- Complete design system stylesheet (responsive, clean typography)
└── js/
    └── main.js           <- Mobile toggle, FAQ accordion, booking calendar, contact form
```

---

## 2. Publishing to Your Hosting

### Option A: Standard Shared Hosting (cPanel / Apache / Nginx / Hostinger / GoDaddy)
1. Log into your hosting control panel (e.g. cPanel) and open **File Manager**.
2. Navigate to your website's root directory (typically `public_html/`).
3. Upload all files and folders from this folder (`index.html`, `contact.php`, `robots.txt`, `sitemap.xml`, `/brand`, `/css`, `/js`).
4. Ensure your domain `doulaalliance.com` has an active SSL certificate (Let's Encrypt / AutoSSL).

### Option B: Static / Cloud Hosting (Netlify, Vercel, Cloudflare Pages)
- Simply drag and drop the root folder into Netlify/Cloudflare Pages or push to GitHub.
- For form processing on static hosts, replace `contact.php` with [Formspree](https://formspree.io/) or [Web3Forms](https://web3forms.com/).

---

## 3. Maintenance Cheat Sheet

### How to Change Contact Details (Phone, Fax, Email, WhatsApp)
Open `index.html` in any text editor and look for:
- **Phone:** Search for `(800) 555-DOULA` and update your telephone number.
- **WhatsApp Link:** Search for `wa.me/18005553685` and replace `18005553685` with your international format phone number (e.g. `14155552671` without spaces or plus signs).
- **Email:** Search for `info@doulaalliance.com` and replace with your verified mailbox.
- **Fax:** Search for `(800) 555-3686`.

### How to Embed a New YouTube Video
1. Open `index.html` and find the `<section class="section section-cream" id="video-tour">`.
2. Locate the `<iframe>` tag inside `.video-responsive-wrap`.
3. Replace the `src` attribute with your new YouTube video URL:
   ```html
   <iframe src="https://www.youtube-nocookie.com/embed/YOUR_VIDEO_ID?rel=0&modestbranding=1" ...></iframe>
   ```

### How to Adjust Calendar Booking Slots or Integrate Amelia / Bookly
- **Built-in Interactive Calendar:** Edit available time slots in `index.html` inside `<div class="time-slots-grid" id="timeSlotsContainer">`.
- **WordPress Amelia / Bookly Shortcode:** If using WordPress, paste your shortcode (e.g. `[ameliastepbooking]` or `[bookly-form]`) right inside the `.booking-main-panel` div.
- **Calendly / Cal.com Embed:** You can replace the form inside `.booking-main-panel` with an embed snippet from Calendly or Cal.com.

### How to Add or Modify FAQs
In `index.html`, find the `<div class="faq-accordion">` container. Copy and paste an existing item:
```html
<div class="faq-item">
  <button class="faq-question">
    <span>Your New Question Here?</span>
    <div class="faq-icon">+</div>
  </button>
  <div class="faq-answer">
    <p>Your descriptive answer text goes here.</p>
  </div>
</div>
```

---

## 4. SEO & Verification Checklist
1. **Google Search Console:** Submit `https://www.doulaalliance.com/sitemap.xml`.
2. **Google Business Profile:** Link your physical or service area profile to `https://www.doulaalliance.com/`.
3. **Social Media Sync:** Ensure all 4 social icons in the footer point to your registered handles (`facebook`, `instagram`, `tiktok`, `youtube`).
