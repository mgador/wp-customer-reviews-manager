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

If WordPress installs a directory such as `wp-customer-reviews-manager-<version>`, the GitHub source archive was used by mistake. Remove that copy and install the release asset.

## Create the first review

1. Go to **Customer Reviews → Add New Review**.
2. Enter the customer or family name in the title field.
3. Add the review text and any optional details.
4. Select **Featured on Homepage**. Only featured, published reviews appear in the marquee.
5. Confirm that permission was obtained to publish the review.
6. Select **Publish**.

See [Managing reviews](managing-reviews.md) for every field and display mode.

## Build the section in the theme or page builder

Create the section background, heading, introduction, and optional CTA with the active theme, block editor, or page builder. Place the following shortcode where the cards should appear:

```text
[customer_reviews]
```

The shortcode outputs only the cards marquee and screenshot modal. It inherits the surrounding font family and does not add an outer background, heading, introduction, or CTA. It returns no markup when there are no published, featured reviews.

A typical block-editor structure is:

```text
Group block with theme background and spacing
├── Paragraph: eyebrow text
├── Heading
├── Paragraph: introduction
├── Shortcode block: [customer_reviews]
└── Optional button
```

The legacy shortcode remains supported for the original complete Kaia section:

```text
[kaia_customer_reviews]
```

## Customize the section

Go to **Customer Reviews → Display Settings** to change the marquee row count and animation durations. Headings, backgrounds, typography, spacing, colors, and buttons belong to the surrounding theme or page builder.

See [Display configuration](display-configuration.md) for recommended values.

## Enable automatic updates

After the repository has at least one published GitHub Release, WordPress can detect newer plugin versions. Open **Plugins → Installed Plugins**, find Customer Reviews Manager, and select **Enable auto-updates** if automatic installation is desired.

Updates are created from tagged releases, not ordinary commits to the repository.
