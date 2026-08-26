# Getting started

This guide covers a new installation. If the website already uses Kaia Customer Reviews, follow the [migration guide](migration-from-kaia.md) instead.

## Install the plugin

1. Open the repository’s **Releases** page on GitHub.
2. Download the release asset named `customer-reviews-manager.zip`.
3. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**.
4. Select the ZIP and choose **Install Now**.
5. Choose **Activate Plugin**.

The installed path should be:

```text
wp-content/plugins/customer-reviews-manager/customer-reviews-manager.php
```

If WordPress installs a directory such as `wp-customer-reviews-manager-1.2.0`, the GitHub source archive was used by mistake. Remove that copy and install the release asset.

## Create the first review

1. Go to **Customer Reviews → Add New Review**.
2. Enter the customer or family name in the title field.
3. Add the review text and any optional details.
4. Select **Featured on Homepage**. Only featured, published reviews appear in the marquee.
5. Confirm that permission was obtained to publish the review.
6. Select **Publish**.

See [Managing reviews](managing-reviews.md) for every field and display mode.

## Display reviews

Add the following shortcode to a page, post, or shortcode-capable page-builder element:

```text
[customer_reviews]
```

The section returns no markup when there are no published, featured reviews.

The legacy shortcode remains supported:

```text
[kaia_customer_reviews]
```

## Customize the section

Go to **Customer Reviews → Display Settings**. You can change the heading, introduction, accent color, row count, button, and animation durations without editing code.

See [Display configuration](display-configuration.md) for recommended values.

## Enable automatic updates

After the repository has at least one published GitHub Release, WordPress can detect newer plugin versions. Open **Plugins → Installed Plugins**, find Customer Reviews Manager, and select **Enable auto-updates** if automatic installation is desired.

Updates are created from tagged releases, not ordinary commits to the repository.
