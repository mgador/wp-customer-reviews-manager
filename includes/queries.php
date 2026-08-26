<?php

defined('ABSPATH') || exit;

/**
 * Reusable query for featured, published customer reviews.
 */
function kaia_reviews_get_featured($args = array())
{
    $defaults = array(
        'post_type'              => 'kaia_review',
        'post_status'            => 'publish',
        'posts_per_page'         => -1,
        'orderby'                => array('menu_order' => 'ASC', 'date' => 'DESC'),
        'no_found_rows'          => true,
        'ignore_sticky_posts'    => true,
        'update_post_term_cache' => false,
        'meta_query'             => array(
            array(
                'key'     => '_kaia_review_featured',
                'value'   => '1',
                'compare' => '=',
            ),
        ),
    );

    return new WP_Query(wp_parse_args($args, $defaults));
}

function kaia_reviews_distribute($reviews, $row_count)
{
    $rows = array_fill(0, max(1, absint($row_count)), array());

    foreach (array_values($reviews) as $index => $review) {
        $rows[$index % count($rows)][] = $review;
    }

    return array_values(array_filter($rows));
}

/**
 * Repeat sparse rows so each animation group is wider than common viewports.
 */
function kaia_reviews_fill_row($reviews, $minimum_cards = 8)
{
    $reviews = array_values($reviews);
    $original_count = count($reviews);

    if (! $original_count) {
        return array();
    }

    $filled = array();
    $target = max($minimum_cards, $original_count);

    for ($index = 0; $index < $target; $index++) {
        $filled[] = array(
            'post'       => $reviews[$index % $original_count],
            'accessible' => $index < $original_count,
        );
    }

    return $filled;
}
