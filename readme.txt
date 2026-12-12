=== HaatBazar ===
Contributors: smrabby
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: e-commerce, block-patterns, full-site-editing, translation-ready, accessibility-ready

A free Gutenberg block theme for single-vendor WooCommerce shops, built mobile-first for Bangladeshi sellers: professional storefront, cash on delivery, bKash/Nagad friendly, WhatsApp ordering, Bangla typography.

== Description ==

HaatBazar (হাটবাজার — the marketplace) is a fast, professional block theme for one shop selling its own products with WooCommerce. No page builder, no bloat: everything is edited in the Site Editor, from the announcement bar to the footer.

Highlights:
* Professional storefront header: announcement bar, logo, prominent product search, account and cart, category navigation row
* Hero offer banner, category circles, trust strip, featured products, flash sale with countdown, best sellers, combo offers, brand strip, testimonials, FAQ, WhatsApp CTA, newsletter
* Product cards with sale badges, ratings, prices and prominent add-to-cart buttons; 2-column product grid on mobile
* Shop page with category sidebar and sorting bar; single product page with COD/delivery info box, WhatsApp order button and sticky mobile add-to-cart
* Rich 4-column footer with contact info and payment badges (bKash, Nagad, Rocket, Cash on Delivery)
* Mobile-first design with a sticky bottom shop bar (Home / Shop / Cart / WhatsApp)
* Bangla typography bundled (Hind Siliguri) with Plus Jakarta Sans for Latin; BDT-friendly prices
* 24 block patterns, header and footer variants you can swap in the Site Editor
* Six style variations: Bazar Green (default), Navy Premium, Warm Terracotta, Rose Pink, Royal Purple, Charcoal Orange
* Translation-ready with Bangla (bn_BD) translation included, accessibility-conscious, RTL-ready

Live demo: https://haatbazar.smrabby.com/
Documentation: https://haatbazar.smrabby.com/documentation/
Changelog: https://haatbazar.smrabby.com/changelog/

== Installation ==

1. In your WordPress dashboard, go to Appearance > Themes > Add New.
2. Search for HaatBazar, install and activate.
3. Install WooCommerce for shop features (optional but recommended).
4. Customize everything under Appearance > Editor.

== Customization ==

Everything in HaatBazar is edited from the frontend Site Editor (Appearance > Editor) — no code and no Customizer needed:

= Logo, site title and colours =
Appearance > Editor > Styles: change the colour palette, or pick a ready-made style variation (Bazar Green, Navy Premium, Warm Terracotta, Rose Pink, Royal Purple, Charcoal Orange). Set your logo and site title in the Header template part.

= Fonts =
Appearance > Editor > Styles > Typography: choose Body, Heading, Bangla or System font families and adjust sizes. Hind Siliguri (Bangla) and Plus Jakarta Sans are bundled locally.

= Announcement bar =
Edit the Announcement Bar pattern at the top of the Header template part: change the offer text, free-delivery message and hotline number, or delete the pattern to hide the bar.

= Header and footer variants =
Two header patterns (Search Focused, Centered Logo) and two footer patterns (4 Columns, Minimal) are included. In the Site Editor, open the Header or Footer template part, delete the current pattern and insert the variant you prefer from the HaatBazar Shop pattern category.

= Homepage sections =
The homepage is built from patterns (hero, categories, trust badges, featured products, flash sale, best sellers, combos, brands, testimonials, FAQ, WhatsApp CTA, newsletter). Insert, remove or reorder them in the Front Page template; every text, price and link is editable.

= WhatsApp number and hotline =
Replace the placeholder wa.me/8801XXXXXXXXX links and 01XXX-XXXXXX hotline with your own number in the header, footer, product template, WhatsApp CTA and Mobile Shop Bar pattern.

= Payment logos and trust icons =
Footer payment badges (bKash, Nagad, Rocket, BRAC Bank, Cash on Delivery — clean text tiles in brand colours, not copied brand artwork), the Payment Method Badges pattern and the trust strip icons (COD, mobile payment, delivery, returns) are standard image blocks with original bundled SVG defaults. To use your own logos: Appearance > Editor > Patterns/Template Parts > Footer, click a payment badge, choose Replace and upload your PNG, JPEG or WebP logo (use official logos you have the right to use). Same for trust icons in the Trust Badges pattern on the Front Page template. WordPress blocks SVG uploads by default, so upload PNG/WebP or use a safe-SVG plugin.

= Carousels =
Popular brands, testimonials, categories and product sections are left-right carousels on desktop and mobile, with prev/next arrow buttons, drag/swipe support, and slow auto-scroll for brands (pauses on hover, respects reduced-motion). Add more brand/testimonial items in the Site Editor to extend them.

= Search =
The header search searches products and the search results template shows product cards with wishlist heart, sale/discount badges and prices, popular-search chips, a styled no-results state with category suggestions, and pagination. Edit popular searches and category links in the Search template in the Site Editor.

= Menus: All Categories and pages menu =
The green All Categories button opens a dropdown of your WooCommerce product categories with icons and product counts (hover on desktop, tap on mobile) — it updates automatically as you add categories. Beside it is an editable pages menu (About, Terms, Refund, Contact, Track Order by default — create those pages or edit the links): set your own items in Appearance > Editor > Navigation (or edit the Header template part and click the menu). On mobile the pages menu becomes a hamburger drawer. Create the About/Terms/Refund/Contact pages, or edit the links to match your page URLs.

= Related products count =
Single product pages show 3 related products by default (same category/tag, current product excluded, products only). Change how many show in Appearance > Editor > Templates > Single Product: select the Related products (Product Collection) block and set Items per page / columns in the block settings sidebar.

= Category links =
The category navigation row and shop sidebar link to /product-category/... URLs. Edit those links in the Site Editor to match your WooCommerce product categories.

= Spacing, borders and shadows =
Appearance tools are enabled: spacing, border, shadow and layout controls are available for blocks in the editor, with theme spacing and shadow presets included.

= Where to edit everything (customization audit) =
Every visible text, link, image and number ships as an editable block, pattern or WooCommerce setting — nothing important is hardcoded-only:
* Hotline number: Announcement Bar pattern (Header part), Category Menu drawer contact (List View: hb-drawer-extras-source), Footer pattern, Shop/Category templates sidebar text.
* WhatsApp number: hero buttons, WhatsApp CTA pattern, Single Product template button, footer/drawer social icons, Mobile Shop Bar — replace wa.me/8801XXXXXXXXX in each.
* Email and shop address: Footer pattern contact column and Category Menu drawer contact.
* Free-delivery threshold/message: Announcement Bar, Cart template message, Single Product delivery note, Delivery Table pattern, hero slide text — edit the ৳2,000 figure in each place (it is display text; set the real rule in WooCommerce > Settings > Shipping).
* Hero slides and promo banners: Hero Slider pattern — headings, pill text, buttons, links and images are blocks; add/remove slides freely.
* Section titles, subtitles and "View all" links: each homepage pattern's heading row in the Front Page template.
* Flash-sale countdown: counts to local midnight by default; set a custom end with a data-target attribute on the countdown paragraph (Site Editor Code editor), coupon code and sale text are editable blocks.
* Prices, sale prices, stock, ratings: WooCommerce products — cards, discount badges and Save pills update automatically.
* Footer text, columns and bottom bar: Footer template part (4 Columns or Minimal pattern); copyright text is an editable paragraph.
* Social URLs: footer and drawer social-links blocks — click each icon and set your profile URL.
* Payment badges: footer bottom-bar image blocks (Replace with your own logos) and the Payment Method Badges pattern.
* Mobile dock labels/icons/links: Mobile Shop Bar pattern / Mobile Bar template part.
* Trust strip: Trust Badges pattern — icons are Replace-able image blocks, headings/text editable.
* Category names, icons and counts: WooCommerce product categories (dropdown updates automatically); category circle/tile images are Replace-able image blocks.
* Brand logos and testimonial avatars/quotes: Brand Strip and Testimonials patterns (image blocks + text).
* Search placeholder/button: header Search block settings.
* Language pill links: Language Switcher pattern (built-in cookie switcher by default).
* Colours, fonts, spacing: Appearance > Editor > Styles and block settings.

== Frequently Asked Questions ==

= Mobile menu drawer: logo, login, contact and social icons =
The mobile menu drawer shows your logo and site name with a Login / Account button at the top, and contact info (hotline, email, address) with Facebook, Instagram, YouTube and WhatsApp icons below the menu and categories. Edit them in Appearance > Editor > Patterns > Category Menu + Pages Navigation (List View: hb-drawer-extras-source) — replace the placeholder phone, email, address and social links with your own. The footer brand column has the same social icons (editable links), and payment logo images sit centered in the footer bottom bar — click a badge in the Site Editor to replace it with your own payment logo (PNG/JPEG/WebP).


= Does HaatBazar need WooCommerce? =
No, it works as a blog/business theme too, but shop templates and product patterns need WooCommerce.

= How do I change the WhatsApp number? =
Edit the WhatsApp buttons in the Site Editor (patterns, product template and the Mobile Shop Bar template part) and replace the wa.me link with your number.

= Can I change colours and fonts without code? =
Yes. Use Appearance > Editor > Styles to pick a style variation or set your own palette and typography.

= How do I change category icons, brand logos and testimonial photos? =
Click the image in the Site Editor and choose Replace to upload your own PNG, JPEG or WebP image. Category icons, brand logos and customer avatars are all standard image blocks. The bundled default icons are SVG files inside the theme (assets/icons).

= Can I upload SVG logos? =
WordPress blocks SVG uploads by default for security, and HaatBazar does not change that. Use a PNG/WebP logo, or install a dedicated safe-SVG plugin if you must upload SVG files.

= Is there demo data? =
Yes. The theme includes a demo-content folder with a WooCommerce products CSV (18 sample Bangladeshi shop products). Import it via WooCommerce > Products > Import, map the columns, and your shop sections fill up instantly. Delete the demo products any time. Homepage sections also show helpful placeholder text until real products exist.

= How do the mobile dock links work? =
The mobile bottom dock has Menu (opens the same menu drawer as the top Menu button — logo, login, pages, categories, contact and social icons; without JavaScript it links to Shop), Offer (links to the "offers" product category — create that category or edit the link), a raised Home button, Cart (WooCommerce mini-cart with live count badge, opens the cart drawer) and Wishlist (links to /wishlist/ — create a Wishlist page or edit the link). All links and icons are editable in the Site Editor (Mobile Shop Bar pattern / Mobile Bar template part); icons are image blocks, so you can Replace them with your own PNG, JPEG or WebP uploads.

= How does the wishlist heart on product cards work? =
Every product card shows a heart button at the top-left of the product image. Tapping it saves the product to a browser-local wishlist (localStorage, no account needed) and fills the heart red; tapping again removes it. The header heart icon (beside Account/cart) and the mobile dock Wishlist item show a count badge and link to /wishlist/ — create a page with the slug "wishlist" and the theme renders the saved products there (image, price, Cart and Buy Now buttons, remove button), or an empty-state message with a Continue shopping link. For account-based wishlists across devices, install a wishlist plugin such as YITH WooCommerce Wishlist; its button is styled to sit in the same corner. Sale products show the regular price struck through, the sale price in bold, a SALE badge and a discount percentage badge (for example -20%).

= Is the free-delivery message dynamic? =
The cart page shows an editable free-delivery message (edit the text and threshold in the Cart template). Calculating the exact remaining amount from the live cart total is plugin territory, so HaatBazar keeps it as editable text; pair it with a cart plugin if you need live calculation.

= Does it support English and Bangla (two languages)? =
Yes. The বাংলা | EN pill in the header works out of the box: clicking বাংলা stores the choice in a cookie and reloads the current page with the bn_BD locale (theme strings ship with a complete Bangla translation; WooCommerce/WordPress strings switch too when their bn_BD language packs are installed — Dashboard > Updates > Translations), EN switches back, and the choice persists across pages. Product names and page content are not translated by the switcher; for a full bilingual shop with translated products/pages, use Polylang, WPML or TranslatePress and point the pill links at their language URLs in the Site Editor. If you use LiteSpeed Cache, add haatbazar_lang under LiteSpeed Cache > Cache > Advanced > Vary Cookies so the homepage and other cached pages keep a separate copy per language (the theme also sends vary/no-cache headers and mirrors the choice into LiteSpeed's vary cookie).

= Is it translation-ready? =
Yes. English is the source language, all strings use the haatbazar text domain, a complete Bangla (bn_BD) translation ships with the theme, and RTL locales are supported (rtl.css). Dates and numbers follow your WordPress locale settings. To add another language, translate HaatBazar at translate.wordpress.org (once listed) or use the Loco Translate plugin with the included haatbazar.pot file; drop the compiled .mo into the theme languages folder or wp-content/languages/themes.

= Does HaatBazar include a logo? =
Yes. An original HaatBazar logo (market awning + basket, Bazar Green and amber) ships in assets/logo: icon-only SVG, horizontal lockup SVG, white version for dark backgrounds, and a 512px PNG ready to use as your site icon/favicon (Settings > General > Site Icon, or Customizer). The header shows the icon by default; upload your own logo in the Site Editor (Site Logo block) and the default icon hides automatically. For the demo shop we recommend the horizontal lockup on invoices/social profiles and the icon as site icon.

= Where do the section "View all" buttons link? =
Each homepage section links to its matching shop view: Shop by category and Popular brands go to /shop/, Featured products and Best sellers go to /shop/?orderby=popularity, New arrivals goes to /shop/?orderby=date, Flash Sale ("Grab the deal") and Combo offers go to the Offers category (/product-category/offers/ — create an "Offers" product category and add your sale/combo products to it), Related products goes to /shop/, and What customers say goes to /shop/ (reviews live on each product page; point it to your own reviews page in the Site Editor if you create one). All links are editable in the Site Editor.

== Changelog ==

= 1.0.2 =
* Corrected the Theme URI to https://haatbazar.smrabby.com/ (the live demo and documentation site). The previous Theme URI pointed to a page that did not exist.

= 1.0.1 =
* Removed the Documentation and Changelog links from the default header pages menu and mobile drawer (those pages exist only on the demo site, so the links would be broken on a fresh install). The default menu is now About, Terms, Refund, Contact and Track Order; documentation and changelog links remain in this readme.

= 1.0.0 =
* Initial release.

== Credits ==

* Hind Siliguri font by Indian Type Foundry — SIL Open Font License 1.1 (https://scripts.sil.org/OFL)
* Plus Jakarta Sans by Tokotype — SIL Open Font License 1.1
* Category, brand, avatar, trust and payment badge icons in assets/icons are original SVG artwork created for HaatBazar (GPL); payment badges are generic text badges, not the payment companies' logos — replace them with official logos you have the right to use.

== Copyright ==

HaatBazar WordPress Theme, Copyright 2026 Md. Rabby Islam
HaatBazar is distributed under the terms of the GNU GPL.
