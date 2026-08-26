<?php

defined('ABSPATH') || exit;

function kaia_reviews_admin_columns($columns)
{
    return array(
        'cb'               => $columns['cb'],
        'title'            => __('Customer', 'customer-reviews-manager'),
        'kaia_community'   => __('Community', 'customer-reviews-manager'),
        'kaia_rating'      => __('Rating', 'customer-reviews-manager'),
        'kaia_type'        => __('Type', 'customer-reviews-manager'),
        'kaia_source'      => __('Source', 'customer-reviews-manager'),
        'kaia_featured'    => __('Featured', 'customer-reviews-manager'),
        'kaia_review_date' => __('Date', 'customer-reviews-manager'),
    );
}
add_filter('manage_kaia_review_posts_columns', 'kaia_reviews_admin_columns');

function kaia_reviews_admin_column_content($column, $post_id)
{
    if ('kaia_community' === $column) {
        $community_id = absint(get_post_meta($post_id, '_kaia_review_community_id', true));
        $community_name = get_post_meta($post_id, '_kaia_review_community_name', true);
        if (! $community_name && $community_id) {
            $community_name = get_the_title($community_id);
        }
        echo $community_name ? esc_html($community_name) : '&mdash;';
    } elseif ('kaia_rating' === $column) {
        $rating = absint(get_post_meta($post_id, '_kaia_review_rating', true)) ?: 5;
        echo '<span class="kaia-review-admin-stars" aria-label="' . esc_attr(sprintf(__('%d out of 5 stars', 'customer-reviews-manager'), $rating)) . '">' . esc_html(str_repeat('★', $rating) . str_repeat('☆', 5 - $rating)) . '</span>';
    } elseif ('kaia_type' === $column) {
        $types = kaia_reviews_display_types();
        $value = get_post_meta($post_id, '_kaia_review_display_type', true) ?: 'designed';
        echo esc_html($types[$value] ?? $types['designed']);
    } elseif ('kaia_source' === $column) {
        $sources = kaia_reviews_sources();
        $value = get_post_meta($post_id, '_kaia_review_source', true);
        $review_url = get_post_meta($post_id, '_kaia_review_url', true);

        if (isset($sources[$value]) && $review_url) {
            echo '<a href="' . esc_url($review_url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($sources[$value]) . '<span class="screen-reader-text"> ' . esc_html__('(opens in a new tab)', 'customer-reviews-manager') . '</span><span aria-hidden="true"> ↗</span></a>';
        } else {
            echo isset($sources[$value]) ? esc_html($sources[$value]) : '&mdash;';
        }
    } elseif ('kaia_featured' === $column) {
        $featured = (bool) get_post_meta($post_id, '_kaia_review_featured', true);
        echo '<span class="kaia-review-admin-featured ' . ($featured ? 'is-featured' : '') . '">' . esc_html($featured ? __('Yes', 'customer-reviews-manager') : __('No', 'customer-reviews-manager')) . '</span>';
    } elseif ('kaia_review_date' === $column) {
        $date = get_post_meta($post_id, '_kaia_review_date', true);
        echo $date ? esc_html(wp_date(get_option('date_format'), strtotime($date))) : '&mdash;';
    }
}
add_action('manage_kaia_review_posts_custom_column', 'kaia_reviews_admin_column_content', 10, 2);
