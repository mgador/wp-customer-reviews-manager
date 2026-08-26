# Developer reference

This plugin retains several `kaia_*` identifiers for database and integration compatibility. They are not evidence that the plugin is limited to Kaia websites.

## Shortcodes

### `[customer_reviews]`

Primary shortcode. Outputs only the cards marquee and screenshot modal when at least one published, featured review exists. It does not output an outer section, heading, introduction, background, CTA, or font family.

### `[kaia_customer_reviews]`

Backward-compatible shortcode that renders the complete legacy Kaia section.

## Actions

### `customer_reviews_marquee`

Renders the theme-neutral marquee from a theme template:

```php
<?php do_action('customer_reviews_marquee'); ?>
```

When using a custom theme action outside the front page, ensure assets are enqueued with the filter below before `wp_head` runs.

### `customer_reviews_section`

Compatibility action that renders the complete legacy section, including its heading, background, and CTA.

### `kaia_home_after_story`

Legacy Kaia theme action. It renders only on the WordPress front page.

## Filters

### `customer_reviews_should_enqueue_assets`

Controls whether front-end CSS and JavaScript are enqueued. The default is true on the front page or when either supported shortcode is detected in the current post content.

```php
add_filter('customer_reviews_should_enqueue_assets', function ($should_enqueue) {
    return $should_enqueue || is_page('testimonials');
});
```

### `kaia_reviews_sources`

Filters available review-source values and labels.

```php
add_filter('kaia_reviews_sources', function ($sources) {
    $sources['google'] = __('Google', 'my-site');
    return $sources;
});
```

### `kaia_reviews_more_url`

Filters the configured CTA URL at render time.

## Data model

The custom post type is `kaia_review`. Its title stores the customer name.

| Metadata key | Value |
| --- | --- |
| `_kaia_review_text` | Review text |
| `_kaia_review_community_id` | Legacy related community post ID |
| `_kaia_review_community_name` | Portable community or project label |
| `_kaia_review_rating` | Integer from one to five |
| `_kaia_review_photo_id` | Customer photo attachment ID |
| `_kaia_review_screenshot_id` | Original screenshot attachment ID |
| `_kaia_review_source` | Source key |
| `_kaia_review_url` | Public original-review URL |
| `_kaia_review_date` | Review date in `YYYY-MM-DD` format |
| `_kaia_review_display_type` | `designed`, `screenshot`, or `both` |
| `_kaia_review_featured` | `1` when included in the marquee |
| `_kaia_review_consent` | `1` when publishing permission is recorded |

## Display options

Display settings use the following WordPress options:

- `kaia_reviews_eyebrow`
- `kaia_reviews_heading`
- `kaia_reviews_heading_emphasis`
- `kaia_reviews_intro`
- `kaia_reviews_more_url`
- `kaia_reviews_more_label`
- `kaia_reviews_accent_color`
- `kaia_reviews_background_start`
- `kaia_reviews_background_end`
- `kaia_reviews_desktop_rows`
- `kaia_reviews_mobile_rows`
- `kaia_reviews_first_row_speed`
- `kaia_reviews_second_row_speed`

These option names are also retained for migration compatibility.

## Templates and assets

- `templates/reviews-section.php` renders the complete section and modal.
- `templates/review-card.php` renders designed and combined cards.
- `templates/review-screenshot.php` renders screenshot-only cards.
- `assets/css/reviews.css` contains front-end layout and animation styles.
- `assets/js/reviews.js` controls the accessible screenshot modal.

The section sets accent color and duration CSS custom properties inline from sanitized WordPress options.

The generic marquee sets only its animation-duration properties inline. It inherits the surrounding font family and supports these optional theme variables:

- `--customer-reviews-accent`
- `--customer-reviews-text`
- `--customer-reviews-muted`
