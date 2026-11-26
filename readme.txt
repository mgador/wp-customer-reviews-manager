=== Customer Reviews Manager ===
Contributors: mgador
Tags: reviews, testimonials, customer reviews, marquee, webp
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage customer testimonials and display featured reviews in an accessible, responsive marquee.

== Description ==

Customer Reviews Manager provides a review administration screen, customer photos, original-review screenshots, optional source links, and a responsive marquee that inherits the active theme typography.

Use `[customer_reviews]` to display only the featured-review cards marquee inside a section built by the theme or page builder. The legacy `[kaia_customer_reviews]` shortcode remains available for migrated websites that need the complete Kaia section.

Full documentation is available at https://github.com/mgador/wp-customer-reviews-manager#documentation.

== Installation ==

1. Upload `customer-reviews-manager.zip` through Plugins > Add New > Upload Plugin.
2. Activate Customer Reviews Manager.
3. Add and feature reviews under Customer Reviews.
4. Add `[customer_reviews]` to the page where the section should appear.
5. Configure marquee rows and speeds under Customer Reviews > Display Settings.

For a migration, deactivate the old `kaia-customer-reviews` plugin before activating this package. Never activate both versions at the same time.

== Frequently Asked Questions ==

= Will existing Kaia reviews be retained? =

Yes. The legacy post type and metadata identifiers are intentionally preserved so the new package uses the same review records.

= Can I upload WebP images? =

Yes. The plugin enables WebP in the WordPress media uploader. Server-side thumbnail generation still depends on GD or Imagick WebP support.

= How are updates delivered? =

The plugin checks the latest public release in `mgador/wp-customer-reviews-manager`. Only tagged GitHub Releases containing `customer-reviews-manager.zip` are offered as WordPress updates.

= What controls the marquee speed? =

Open Customer Reviews > Display Settings and change the row durations. Larger duration values scroll more slowly. The recommended defaults are 150 and 160 seconds.

= When do desktop reviews scroll? =

On desktop, a row stays centered when all its cards fit in the available space. A row starts scrolling when its cards overflow.

= Why do I only see the View More Reviews URL setting? =

That settings screen belongs to the older plugin version. Follow the migration guide and confirm that the active plugin is installed from the `customer-reviews-manager` directory.

== Changelog ==

= 1.2.3 =

* Centered desktop review rows that fit and enabled the marquee only for rows that overflow.

= 1.2.2 =

* Removed star ratings from review forms, admin lists, and public review cards.

= 1.2.1 =

* Simplified Display Settings to marquee rows and animation durations only.
* Clarified that the active theme or page builder owns headings, colors, backgrounds, spacing, and buttons.

= 1.2.0 =

* Moved the plugin to an independent, reusable repository.
* Added a theme-neutral cards-only shortcode that inherits the active theme font.
* Retained compatibility with migrated legacy display data.
* Added public GitHub Release updates.
* Preserved legacy Kaia review data, shortcode, and theme hook compatibility.
* Replaced the site-specific community dependency with a portable text field.
