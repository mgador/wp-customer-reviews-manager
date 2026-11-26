<?php

defined('ABSPATH') || exit;

function kaia_reviews_display_defaults()
{
    return array(
        'kaia_reviews_eyebrow'          => __('WHAT OUR CUSTOMERS SAY', 'customer-reviews-manager'),
        'kaia_reviews_heading'          => __('Real stories.', 'customer-reviews-manager'),
        'kaia_reviews_heading_emphasis' => __('Real experiences.', 'customer-reviews-manager'),
        'kaia_reviews_intro'            => __('Hear from customers who shared their experience with us.', 'customer-reviews-manager'),
        'kaia_reviews_more_url'         => '',
        'kaia_reviews_more_label'       => __('View More Reviews', 'customer-reviews-manager'),
        'kaia_reviews_accent_color'     => '#e93a8b',
        'kaia_reviews_background_start' => '#fff9fc',
        'kaia_reviews_background_end'   => '#ffffff',
        'kaia_reviews_desktop_rows'     => 2,
        'kaia_reviews_mobile_rows'      => 2,
        'kaia_reviews_first_row_speed'  => 150,
        'kaia_reviews_second_row_speed' => 160,
    );
}

function kaia_reviews_legacy_display_defaults()
{
    return array(
        'kaia_reviews_eyebrow'          => 'MULA SA AMING MGA HOMEOWNER',
        'kaia_reviews_heading'          => 'Patunay sa magandang buhay,',
        'kaia_reviews_heading_emphasis' => 'hatid ng mga Kaia Homeowners.',
        'kaia_reviews_intro'            => 'Kilalanin ang mga pamilyang nakahanap ng tahanan at komunidad na para sa kanila sa Kaia Homes.',
    );
}

function kaia_reviews_get_display_setting($key)
{
    $defaults = kaia_reviews_display_defaults();
    return get_option($key, $defaults[$key] ?? '');
}

/**
 * Preserve the existing Kaia presentation when replacing the legacy plugin.
 * Database identifiers intentionally remain unchanged for review-data safety.
 */
function kaia_reviews_maybe_seed_legacy_display_settings()
{
    if (get_option('kaia_reviews_settings_seeded')) {
        return;
    }

    $existing_reviews = get_posts(array(
        'post_type'      => 'kaia_review',
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ));

    if ($existing_reviews) {
        foreach (kaia_reviews_legacy_display_defaults() as $key => $value) {
            if (false === get_option($key, false)) {
                update_option($key, $value);
            }
        }
    }

    update_option('kaia_reviews_settings_seeded', 1, false);
}

function kaia_reviews_sanitize_color($color)
{
    return sanitize_hex_color($color) ?: '#e93a8b';
}

function kaia_reviews_sanitize_background_start($color)
{
    return sanitize_hex_color($color) ?: '#fff9fc';
}

function kaia_reviews_sanitize_background_end($color)
{
    return sanitize_hex_color($color) ?: '#ffffff';
}

function kaia_reviews_sanitize_row_count($count)
{
    return min(3, max(1, absint($count)));
}

function kaia_reviews_sanitize_speed($seconds)
{
    return min(300, max(20, absint($seconds)));
}

function kaia_reviews_register_settings()
{
    $settings = array(
        'kaia_reviews_desktop_rows'     => array('integer', 'kaia_reviews_sanitize_row_count'),
        'kaia_reviews_mobile_rows'      => array('integer', 'kaia_reviews_sanitize_row_count'),
        'kaia_reviews_first_row_speed'  => array('integer', 'kaia_reviews_sanitize_speed'),
        'kaia_reviews_second_row_speed' => array('integer', 'kaia_reviews_sanitize_speed'),
    );

    $defaults = kaia_reviews_display_defaults();

    foreach ($settings as $name => $definition) {
        register_setting('kaia_reviews_settings', $name, array(
            'type'              => $definition[0],
            'sanitize_callback' => $definition[1],
            'default'           => $defaults[$name],
        ));
    }
}
add_action('admin_init', 'kaia_reviews_register_settings');

function kaia_reviews_add_settings_page()
{
    add_submenu_page(
        'edit.php?post_type=kaia_review',
        __('Review Display Settings', 'customer-reviews-manager'),
        __('Display Settings', 'customer-reviews-manager'),
        'manage_options',
        'customer-review-settings',
        'kaia_reviews_render_settings_page'
    );
}
add_action('admin_menu', 'kaia_reviews_add_settings_page');

function kaia_reviews_render_settings_page()
{
    if (! current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Customer Review Marquee Settings', 'customer-reviews-manager'); ?></h1>
        <p><?php esc_html_e('The plugin controls only the review cards and marquee behavior. The surrounding theme or page builder controls headings, fonts, backgrounds, colors, spacing, and buttons.', 'customer-reviews-manager'); ?></p>
        <form action="options.php" method="post">
            <?php settings_fields('kaia_reviews_settings'); ?>
            <table class="form-table" role="presentation">
                <?php kaia_reviews_number_setting_row('kaia_reviews_desktop_rows', __('Desktop Rows', 'customer-reviews-manager'), 1, 3, __('Two rows are recommended.', 'customer-reviews-manager')); ?>
                <?php kaia_reviews_number_setting_row('kaia_reviews_mobile_rows', __('Mobile Rows', 'customer-reviews-manager'), 1, 3, __('Two rows are recommended.', 'customer-reviews-manager')); ?>
                <?php kaia_reviews_number_setting_row('kaia_reviews_first_row_speed', __('First Row Duration', 'customer-reviews-manager'), 20, 300, __('Seconds per complete loop. A larger number scrolls more slowly.', 'customer-reviews-manager')); ?>
                <?php kaia_reviews_number_setting_row('kaia_reviews_second_row_speed', __('Second Row Duration', 'customer-reviews-manager'), 20, 300, __('Seconds per complete loop. A larger number scrolls more slowly.', 'customer-reviews-manager')); ?>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

function kaia_reviews_number_setting_row($name, $label, $min, $max, $description)
{
    $id = str_replace('_', '-', $name);
    ?>
    <tr>
        <th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label></th>
        <td>
            <input id="<?php echo esc_attr($id); ?>" class="small-text" type="number" min="<?php echo esc_attr($min); ?>" max="<?php echo esc_attr($max); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr(kaia_reviews_get_display_setting($name)); ?>">
            <p class="description"><?php echo esc_html($description); ?></p>
        </td>
    </tr>
    <?php
}

function kaia_reviews_render_section()
{
    $query = kaia_reviews_get_featured();

    if (! $query->have_posts()) {
        return;
    }

    $reviews = $query->posts;
    include CRM_PATH . 'templates/reviews-section.php';
    wp_reset_postdata();
}

function kaia_reviews_render_homepage_section()
{
    if (is_front_page()) {
        kaia_reviews_render_section();
    }
}
add_action('kaia_home_after_story', 'kaia_reviews_render_homepage_section');
add_action('customer_reviews_section', 'kaia_reviews_render_section');

function kaia_reviews_render_marquee()
{
    $query = kaia_reviews_get_featured();

    if (! $query->have_posts()) {
        return;
    }

    $reviews = $query->posts;
    include CRM_PATH . 'templates/reviews-marquee.php';
    wp_reset_postdata();
}
add_action('customer_reviews_marquee', 'kaia_reviews_render_marquee');

function kaia_reviews_shortcode()
{
    ob_start();
    kaia_reviews_render_marquee();
    return ob_get_clean();
}
add_shortcode('customer_reviews', 'kaia_reviews_shortcode');

function kaia_reviews_legacy_shortcode()
{
    ob_start();
    kaia_reviews_render_section();
    return ob_get_clean();
}
add_shortcode('kaia_customer_reviews', 'kaia_reviews_legacy_shortcode');

function kaia_reviews_render_rows($reviews, $row_count, $layout)
{
    $rows = kaia_reviews_distribute($reviews, $row_count);
    ?>
    <div class="kaia-reviews__marquee kaia-reviews__marquee--<?php echo esc_attr($layout); ?>" data-kaia-reviews-marquee>
        <?php foreach ($rows as $row_index => $row_reviews) : ?>
            <?php
            $filled_reviews = 'desktop' === $layout
                ? kaia_reviews_fill_row($row_reviews, 0)
                : kaia_reviews_fill_row($row_reviews);
            ?>
            <div class="kaia-reviews__row kaia-reviews__row--<?php echo esc_attr($row_index + 1); ?>" data-kaia-reviews-row>
                <div class="kaia-reviews__track">
                    <?php for ($group = 0; $group < 2; $group++) : ?>
                        <div class="kaia-reviews__group" <?php echo 1 === $group ? 'aria-hidden="true"' : ''; ?>>
                            <?php foreach ($filled_reviews as $item) : ?>
                                <?php
                                $review = $item['post'];
                                $interactive = 0 === $group && $item['accessible'];
                                include CRM_PATH . 'templates/review-card.php';
                                ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}
