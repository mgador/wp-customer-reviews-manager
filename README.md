# Customer Reviews Manager

A reusable WordPress plugin for managing customer testimonials and displaying featured reviews in an accessible, continuously scrolling section.

## Features

- Customer review custom post type
- Designed cards, original screenshots, or both
- Customer photos and WebP uploads
- Optional links to Facebook or another original review source
- Configurable headings, colors, row count, and marquee speed
- Responsive two-row marquee with reduced-motion support
- Full-size screenshot modal
- Public GitHub Release updates in WordPress
- Backward compatibility with the original Kaia installation

## Installation

Download `customer-reviews-manager.zip` from the latest GitHub Release, then upload it under **Plugins → Add New → Upload Plugin**. The installed directory must be `customer-reviews-manager`.

Add the reviews section to any page with:

```text
[customer_reviews]
```

The legacy `[kaia_customer_reviews]` shortcode remains supported.

## Display configuration

Open **Customer Reviews → Display Settings** to configure the section copy, accent color, CTA, row count, and animation duration. Larger duration values scroll more slowly.

## Migrating from Kaia Customer Reviews

The plugin intentionally retains the legacy `kaia_review` post type and `_kaia_review_*` metadata keys. This preserves all existing reviews, images, screenshots, links, and settings.

1. Back up the WordPress database and `wp-content/uploads`.
2. Deactivate the old `kaia-customer-reviews` plugin.
3. Install and activate the release ZIP for this repository.
4. Confirm the reviews under **Customer Reviews** and check the front end.
5. Remove the old plugin directory only after verification.

Do not activate both versions at the same time because they share compatibility function names and hooks.

On a site with existing reviews, activation preserves the Kaia Tagalog section copy. New installations receive generic default copy.

## Releasing

1. Update the `Version` header and `CRM_VERSION` in `customer-reviews-manager.php`.
2. Update `Stable tag` in `readme.txt` and add the release to `CHANGELOG.md`.
3. Commit and push the changes.
4. Create and push a matching tag, for example `v1.2.0`.

The release workflow validates the version, builds `customer-reviews-manager.zip` with a stable root directory, and publishes it as a GitHub Release asset. Connected WordPress sites check the latest published release; ordinary commits are not deployed automatically.

Run `powershell -ExecutionPolicy Bypass -File scripts/build.ps1` to create the same package locally under `build/`.

## License

GPL-2.0-or-later.
