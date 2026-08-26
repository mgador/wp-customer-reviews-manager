# Troubleshooting

## Display Settings shows only the URL field

The website is running the older plugin version. Check **Plugins → Installed Plugins** and confirm that the active plugin is installed from `customer-reviews-manager/customer-reviews-manager.php` at version 1.2.1 or newer.

Do not activate the old and new copies together. Follow the [migration guide](migration-from-kaia.md).

## No reviews appear on the page

Check all of the following:

1. The page contains `[customer_reviews]` or the supported legacy shortcode.
2. At least one review is published.
3. **Featured on Homepage** is selected for that review.
4. The page or CDN cache has been cleared.
5. The theme has not removed the shortcode output with a custom filter.

Draft, private, unfeatured, and trashed reviews are excluded.

## The generic shortcode has no heading or background

This is intentional. `[customer_reviews]` outputs only the reusable cards marquee. Add the heading, background, spacing, and CTA with the theme, block editor, or page builder.

Use `[kaia_customer_reviews]` only when the complete legacy Kaia section is required.

## A heading or background did not change

The plugin does not control the generic shortcode’s heading or background. Edit the section that surrounds `[customer_reviews]` in the active theme or page builder, then clear the website’s page cache, optimization-plugin cache, CDN cache, and browser cache.

## The marquee is too fast or too slow

Increase duration values to slow the rows down and decrease them to speed the rows up. Values are limited to 20–300 seconds. A good starting point is 150 and 160 seconds.

## A WebP image cannot be uploaded

The plugin permits the `image/webp` MIME type and tells modern WordPress that the original file may be stored even if the server cannot resize it. If uploading still fails:

1. Confirm the file is a valid WebP rather than a renamed JPEG or PNG.
2. Confirm the file-size limit under **Media → Add New Media File**.
3. Check that PHP has GD or Imagick enabled.
4. Check whether GD or Imagick was compiled with WebP support.
5. Review the PHP and WordPress debug logs for the exact upload error.
6. Check security, media-optimization, or CDN plugins that may independently reject WebP.

Without WebP support in GD or Imagick, WordPress may store and display the original file but may not generate responsive image sizes. This is a server capability issue rather than a XAMPP-only rule.

## The original screenshot does not open

Confirm that:

- An image is selected under **Original Review Screenshot**.
- The display type is **Original Screenshot** or **Both**.
- JavaScript optimization has not deferred or combined `assets/js/reviews.js` incorrectly.
- The browser console has no unrelated JavaScript error stopping page scripts.

## The Facebook link does not appear

Enter a public `https://` URL under **Original Review URL**. When the source is Facebook, the card label becomes **View on Facebook**. Private Facebook posts may still be inaccessible to visitors who lack permission.

## WordPress does not show a plugin update

Confirm that:

- The GitHub repository is public.
- A non-draft, non-prerelease GitHub Release exists.
- The release tag is newer than the installed plugin version.
- The release has an asset named `customer-reviews-manager.zip`.
- The plugin is installed in the `customer-reviews-manager` directory.
- The server can reach GitHub over HTTPS.

The GitHub response is cached for up to six hours. Use **Dashboard → Updates → Check again** after publishing a release.
