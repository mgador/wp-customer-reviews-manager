=== Customer Reviews Manager ===
Contributors: mgador
Tags: reviews, testimonials, customer reviews, marquee, webp
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage customer testimonials and display featured reviews in an accessible, responsive marquee.

== Description ==

Customer Reviews Manager provides a review administration screen, customer photos, original-review screenshots, optional source links, configurable section content, and a responsive marquee.

Use `[customer_reviews]` to display featured reviews. The legacy `[kaia_customer_reviews]` shortcode remains available for migrated websites.

== Installation ==

1. Upload `customer-reviews-manager.zip` through Plugins > Add New > Upload Plugin.
2. Activate Customer Reviews Manager.
3. Add and feature reviews under Customer Reviews.
4. Add `[customer_reviews]` to the page where the section should appear.
5. Customize the presentation under Customer Reviews > Display Settings.

== Frequently Asked Questions ==

= Will existing Kaia reviews be retained? =

Yes. The legacy post type and metadata identifiers are intentionally preserved so the new package uses the same review records.

= Can I upload WebP images? =

Yes. The plugin enables WebP in the WordPress media uploader. Server-side thumbnail generation still depends on GD or Imagick WebP support.

= How are updates delivered? =

The plugin checks the latest public release in `mgador/wp-customer-reviews-manager`. Only tagged GitHub Releases containing `customer-reviews-manager.zip` are offered as WordPress updates.

== Changelog ==

= 1.2.0 =

* Moved the plugin to an independent, reusable repository.
* Added generic shortcode and configurable display content.
* Added public GitHub Release updates.
* Preserved legacy Kaia review data, shortcode, and theme hook compatibility.
* Replaced the site-specific community dependency with a portable text field.
