<?php

defined('ABSPATH') || exit;

function kaia_reviews_register_post_type()
{
    $labels = array(
        'name'                  => __('Customer Reviews', 'customer-reviews-manager'),
        'singular_name'         => __('Customer Review', 'customer-reviews-manager'),
        'menu_name'             => __('Customer Reviews', 'customer-reviews-manager'),
        'name_admin_bar'        => __('Customer Review', 'customer-reviews-manager'),
        'add_new'               => __('Add New Review', 'customer-reviews-manager'),
        'add_new_item'          => __('Add New Customer Review', 'customer-reviews-manager'),
        'new_item'              => __('New Customer Review', 'customer-reviews-manager'),
        'edit_item'             => __('Edit Customer Review', 'customer-reviews-manager'),
        'view_item'             => __('View Customer Review', 'customer-reviews-manager'),
        'all_items'             => __('All Reviews', 'customer-reviews-manager'),
        'search_items'          => __('Search Customer Reviews', 'customer-reviews-manager'),
        'not_found'             => __('No customer reviews found.', 'customer-reviews-manager'),
        'not_found_in_trash'    => __('No customer reviews found in Trash.', 'customer-reviews-manager'),
        'featured_image'        => __('Customer Photo', 'customer-reviews-manager'),
        'set_featured_image'    => __('Set customer photo', 'customer-reviews-manager'),
        'remove_featured_image' => __('Remove customer photo', 'customer-reviews-manager'),
    );

    register_post_type('kaia_review', array(
        'labels'              => $labels,
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_admin_bar'   => true,
        'show_in_rest'        => false,
        'menu_icon'           => 'dashicons-format-quote',
        'menu_position'       => 24,
        'supports'            => array('title'),
        'capability_type'     => 'post',
        'map_meta_cap'        => true,
        'has_archive'         => false,
        'rewrite'             => false,
        'query_var'           => false,
        'exclude_from_search' => true,
    ));
}
add_action('init', 'kaia_reviews_register_post_type');

function kaia_reviews_title_placeholder($placeholder, $post)
{
    if ($post && 'kaia_review' === $post->post_type) {
        return __('Customer name (required)', 'customer-reviews-manager');
    }

    return $placeholder;
}
add_filter('enter_title_here', 'kaia_reviews_title_placeholder', 10, 2);

/**
 * A published review must have a customer name. Keep incomplete reviews as drafts.
 */
function kaia_reviews_require_customer_name($data, $postarr)
{
    if ('kaia_review' !== ($data['post_type'] ?? '') || 'publish' !== ($data['post_status'] ?? '')) {
        return $data;
    }

    if ('' === trim(wp_strip_all_tags((string) ($data['post_title'] ?? '')))) {
        $data['post_status'] = 'draft';
    }

    return $data;
}
add_filter('wp_insert_post_data', 'kaia_reviews_require_customer_name', 10, 2);

function kaia_reviews_admin_notices()
{
    $screen = get_current_screen();

    if (! $screen || 'kaia_review' !== $screen->post_type || empty($_GET['post'])) {
        return;
    }

    $post = get_post(absint($_GET['post']));

    if ($post && 'draft' === $post->post_status && '' === trim($post->post_title)) {
        echo '<div class="notice notice-error"><p>';
        esc_html_e('Customer name is required before this review can be published.', 'customer-reviews-manager');
        echo '</p></div>';
    }
}
add_action('admin_notices', 'kaia_reviews_admin_notices');
