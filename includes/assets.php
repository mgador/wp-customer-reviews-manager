<?php

defined('ABSPATH') || exit;

function kaia_reviews_enqueue_frontend_assets()
{
    global $post;

    $has_reviews_shortcode = is_singular()
        && $post instanceof WP_Post
        && (
            has_shortcode($post->post_content, 'customer_reviews')
            || has_shortcode($post->post_content, 'kaia_customer_reviews')
        );

    $should_enqueue = apply_filters(
        'customer_reviews_should_enqueue_assets',
        is_front_page() || $has_reviews_shortcode
    );

    if (! $should_enqueue) {
        return;
    }

    wp_enqueue_style(
        'customer-reviews-manager',
        CRM_URL . 'assets/css/reviews.css',
        array(),
        CRM_VERSION
    );
    wp_enqueue_script(
        'customer-reviews-manager',
        CRM_URL . 'assets/js/reviews.js',
        array(),
        CRM_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'kaia_reviews_enqueue_frontend_assets');

function kaia_reviews_enqueue_admin_assets($hook_suffix)
{
    $screen = get_current_screen();

    if (! $screen || 'kaia_review' !== $screen->post_type) {
        return;
    }

    wp_enqueue_style(
        'customer-reviews-manager-admin',
        CRM_URL . 'assets/css/admin.css',
        array(),
        CRM_VERSION
    );

    if (in_array($hook_suffix, array('post.php', 'post-new.php'), true)) {
        wp_enqueue_media();
        wp_enqueue_script(
            'customer-reviews-manager-admin',
            CRM_URL . 'assets/js/admin.js',
            array(),
            CRM_VERSION,
            true
        );
    }
}
add_action('admin_enqueue_scripts', 'kaia_reviews_enqueue_admin_assets');
