# The Doula Alliance — WordPress Theme Installation & Client Guide

This bespoke WordPress theme has been crafted precisely according to your client's complete scope of work.

---

## 1. What Has Been Built in This Theme

| Requirement | Implementation Details |
| :--- | :--- |
| **All Mentions of DMVR Replaced** | Replaced all instances of `DMVR Birth Alliance` with **The Doula Alliance**. (0 instances of DMVR remain). |
| **"Culturally" Removed** | Word removed from page 1 / Hero text blocks. |
| **Logo & Header Brand** | Integrated newly balanced SVG typographic logo (`logo.svg` / `logo-light.svg`) with full width protection to avoid cutting off "ALLIANCE". |
| **Contact, Phone, Fax & Socials** | Built-in WordPress Customizer options for **Phone** `(800) 555-DOULA`, **Fax** `(800) 555-3686`, **Email** `info@doulaalliance.com`, and social icons for **Facebook, Instagram, TikTok, and YouTube**. |
| **4 Foundation Paragraphs** | Updated the 4 narrative paragraphs: (1) Longing for Sisterhood, (2) Community Outreach, (3) Complete Training Curriculum, (4) Non-Judgmental Support. |
| **2 New Dedicated FAQs** | Added (1) Deposit structure and payment schedule, and (2) Health insurance, Medicaid, and HSA/FSA eligibility. |
| **Insurance Coverage Section** | Added dedicated section with itemized Superbill details, Medicaid subsidies, and FSA/HSA reimbursement. |
| **Reusable YouTube Video Block** | Built a responsive 16:9 YouTube embed section. The client can change the YouTube video anytime via **Appearance > Customize > YouTube Embed**. |
| **Navigation Tabs Updated** | Renamed tabs to **"Request Information"** and **"Book Now!"**. |
| **See If I'm Eligible Header** | Clean terracotta-tinted colored background (`.eligibility-strip`) with refreshed button styling. |
| **Booking & Payments** | Built-in reservation calendar + instant support for **Amelia**, **Bookly**, or **WooCommerce Bookings** via shortcode in WordPress Customizer. |

---

## 2. Quick Installation (1-Click Zip Upload)

1. Log into your WordPress Admin Dashboard (`/wp-admin`).
2. Go to **Appearance > Themes > Add New > Upload Theme**.
3. Choose the generated file:  
   `the-doula-alliance-wp-theme.zip` (located in your root directory).
4. Click **Install Now**, then click **Activate**.

---

## 3. How to Connect Booking & Deposits (Amelia / Bookly / Stripe)

1. In WordPress Admin, install your preferred booking plugin (e.g., **Amelia** or **Bookly**).
2. Connect your **Stripe** or **PayPal** account in the plugin settings to enable deposits.
3. Copy the booking shortcode:
   - Amelia: `[ameliastepbooking]`
   - Bookly: `[bookly-form]`
4. Go to **Appearance > Customize > YouTube Embed & Booking Plugin Shortcode**.
5. Paste your shortcode into the **Booking Plugin Shortcode** field and click **Publish**.
   *(If left blank, the theme automatically displays the high-converting built-in calendar).*

---

## 4. How to Update Fresh YouTube Videos

1. Go to **Appearance > Customize > YouTube Embed & Booking Plugin Shortcode**.
2. Paste the YouTube Video ID (e.g. for `https://www.youtube.com/watch?v=dQw4w9WgXcQ`, the ID is `dQw4w9WgXcQ`).
3. Click **Publish**. The site updates instantly.

---

## 5. Domain Migration & SEO Safeguards Checklist

When migrating to the new domain:
1. Use **Duplicator** or **WP Migrate** to create a complete database and file backup.
2. Run a serialized search & replace:
   - **Search:** `https://old-domain.com`
   - **Replace:** `https://new-domain.com`
3. Configure **301 redirects** in `.htaccess` to forward old URLs and preserve Google index ranking.
4. Verify your SSL certificate is active on the new domain to prevent mixed-content flags.
