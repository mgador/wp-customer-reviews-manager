<?php

defined('ABSPATH') || exit;

function kaia_reviews_sources()
{
    return apply_filters('kaia_reviews_sources', array(
        'facebook'  => __('Facebook', 'customer-reviews-manager'),
        'messenger' => __('Messenger', 'customer-reviews-manager'),
        'email'     => __('Email', 'customer-reviews-manager'),
        'website'   => __('Website', 'customer-reviews-manager'),
        'sms'       => __('SMS', 'customer-reviews-manager'),
        'other'     => __('Other', 'customer-reviews-manager'),
    ));
}

function kaia_reviews_display_types()
{
    return array(
        'designed'   => __('Designed Review Card', 'customer-reviews-manager'),
        'screenshot' => __('Original Screenshot', 'customer-reviews-manager'),
        'both'       => __('Both', 'customer-reviews-manager'),
    );
}

/**
 * Keep image uploads in WordPress's Media Library while explicitly enabling
 * its native WebP validation and metadata handling.
 */
function kaia_reviews_allow_webp_uploads($mime_types)
{
    $mime_types['webp'] = 'image/webp';
    return $mime_types;
}
add_filter('upload_mimes', 'kaia_reviews_allow_webp_uploads');

/**
 * WordPress 6.8+ blocks WebP through the REST uploader when PHP has no image
 * editor. The original WebP is still safe to store and display; WordPress will
 * use it directly until GD or Imagick is enabled on the server.
 */
function kaia_reviews_allow_unresized_webp_uploads($prevent_upload, $mime_type)
{
    if ('image/webp' === $mime_type) {
        return false;
    }

    return $prevent_upload;
}
add_filter('wp_prevent_unsupported_mime_type_uploads', 'kaia_reviews_allow_unresized_webp_uploads', 10, 2);

function kaia_reviews_register_meta()
{
    $definitions = array(
        '_kaia_review_text'          => 'string',
        '_kaia_review_community_id'  => 'integer',
        '_kaia_review_community_name'=> 'string',
        '_kaia_review_rating'        => 'integer',
        '_kaia_review_photo_id'      => 'integer',
        '_kaia_review_screenshot_id' => 'integer',
        '_kaia_review_source'        => 'string',
        '_kaia_review_url'           => 'string',
        '_kaia_review_date'          => 'string',
        '_kaia_review_display_type'  => 'string',
        '_kaia_review_featured'      => 'boolean',
        '_kaia_review_consent'       => 'boolean',
    );

    foreach ($definitions as $key => $type) {
        $sanitize_callback = 'integer' === $type || 'boolean' === $type ? 'absint' : 'sanitize_text_field';

        if ('_kaia_review_text' === $key) {
            $sanitize_callback = 'sanitize_textarea_field';
        } elseif ('_kaia_review_url' === $key) {
            $sanitize_callback = 'esc_url_raw';
        }

        register_post_meta('kaia_review', $key, array(
            'type'              => $type,
            'single'            => true,
            'show_in_rest'      => false,
            'auth_callback'     => function () {
                return current_user_can('edit_posts');
            },
            'sanitize_callback' => $sanitize_callback,
        ));
    }
}
add_action('init', 'kaia_reviews_register_meta');

function kaia_reviews_add_meta_boxes()
{
    add_meta_box(
        'kaia-review-details',
        __('Review Details', 'customer-reviews-manager'),
        'kaia_reviews_render_meta_box',
        'kaia_review',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes_kaia_review', 'kaia_reviews_add_meta_boxes');

function kaia_reviews_render_meta_box($post)
{
    wp_nonce_field('kaia_reviews_save_meta', 'kaia_reviews_meta_nonce');

    $review_text   = get_post_meta($post->ID, '_kaia_review_text', true);
    $community_id  = absint(get_post_meta($post->ID, '_kaia_review_community_id', true));
    $community_name = get_post_meta($post->ID, '_kaia_review_community_name', true);
    if (! $community_name && $community_id) {
        $community_name = get_the_title($community_id);
    }
    $rating        = absint(get_post_meta($post->ID, '_kaia_review_rating', true)) ?: 5;
    $photo_id      = absint(get_post_meta($post->ID, '_kaia_review_photo_id', true));
    $screenshot_id = absint(get_post_meta($post->ID, '_kaia_review_screenshot_id', true));
    $source        = get_post_meta($post->ID, '_kaia_review_source', true);
    $review_url    = get_post_meta($post->ID, '_kaia_review_url', true);
    $review_date   = get_post_meta($post->ID, '_kaia_review_date', true);
    $display_type  = get_post_meta($post->ID, '_kaia_review_display_type', true) ?: 'designed';
    $featured      = (bool) get_post_meta($post->ID, '_kaia_review_featured', true);
    $consent       = (bool) get_post_meta($post->ID, '_kaia_review_consent', true);
    ?>
    <div class="kaia-review-fields">
        <p class="kaia-review-fields__intro"><?php esc_html_e('The post title above is the customer name and is required.', 'customer-reviews-manager'); ?></p>

        <div class="kaia-review-field kaia-review-field--wide">
            <label for="kaia-review-text"><?php esc_html_e('Review Text', 'customer-reviews-manager'); ?></label>
            <textarea id="kaia-review-text" name="kaia_review_text" rows="7"><?php echo esc_textarea($review_text); ?></textarea>
            <p class="description"><?php esc_html_e('Plain text only. Line breaks are preserved.', 'customer-reviews-manager'); ?></p>
        </div>

        <div class="kaia-review-field">
            <label for="kaia-review-community"><?php esc_html_e('Community / Project', 'customer-reviews-manager'); ?></label>
            <input id="kaia-review-community" type="text" name="kaia_review_community_name" value="<?php echo esc_attr($community_name); ?>" placeholder="<?php esc_attr_e('Community, branch, product, or project', 'customer-reviews-manager'); ?>">
        </div>

        <div class="kaia-review-field">
            <label for="kaia-review-rating"><?php esc_html_e('Rating', 'customer-reviews-manager'); ?></label>
            <select id="kaia-review-rating" name="kaia_review_rating">
                <?php for ($star = 5; $star >= 1; $star--) : ?>
                    <option value="<?php echo esc_attr($star); ?>" <?php selected($rating, $star); ?>><?php echo esc_html(sprintf(_n('%d star', '%d stars', $star, 'customer-reviews-manager'), $star)); ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="kaia-review-field">
            <label for="kaia-review-source"><?php esc_html_e('Review Source', 'customer-reviews-manager'); ?></label>
            <select id="kaia-review-source" name="kaia_review_source">
                <option value=""><?php esc_html_e('Select a source', 'customer-reviews-manager'); ?></option>
                <?php foreach (kaia_reviews_sources() as $value => $label) : ?>
                    <option value="<?php echo esc_attr($value); ?>" <?php selected($source, $value); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="kaia-review-field">
            <label for="kaia-review-url"><?php esc_html_e('Original Review URL', 'customer-reviews-manager'); ?></label>
            <input id="kaia-review-url" type="url" name="kaia_review_url" value="<?php echo esc_attr($review_url); ?>" placeholder="https://www.facebook.com/…">
            <p class="description"><?php esc_html_e('Optional. Link to the public Facebook post or original online review.', 'customer-reviews-manager'); ?></p>
        </div>

        <div class="kaia-review-field">
            <label for="kaia-review-date"><?php esc_html_e('Review Date', 'customer-reviews-manager'); ?></label>
            <input id="kaia-review-date" type="date" name="kaia_review_date" value="<?php echo esc_attr($review_date); ?>">
        </div>

        <fieldset class="kaia-review-field kaia-review-field--wide">
            <legend><?php esc_html_e('Display Type', 'customer-reviews-manager'); ?></legend>
            <div class="kaia-review-radio-group">
                <?php foreach (kaia_reviews_display_types() as $value => $label) : ?>
                    <label><input type="radio" name="kaia_review_display_type" value="<?php echo esc_attr($value); ?>" <?php checked($display_type, $value); ?>> <?php echo esc_html($label); ?></label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <?php kaia_reviews_media_field('photo', __('Customer Photo', 'customer-reviews-manager'), $photo_id); ?>
        <?php kaia_reviews_media_field('screenshot', __('Original Review Screenshot', 'customer-reviews-manager'), $screenshot_id); ?>

        <div class="kaia-review-field kaia-review-field--wide kaia-review-privacy-notice">
            <strong><?php esc_html_e('Privacy check before publishing', 'customer-reviews-manager'); ?></strong>
            <p><?php esc_html_e('Review the screenshot for phone numbers, email or home addresses, private Messenger details, and any other sensitive information. Only publish media you have permission to share.', 'customer-reviews-manager'); ?></p>
        </div>

        <div class="kaia-review-field kaia-review-field--wide kaia-review-checks">
            <label><input type="checkbox" name="kaia_review_featured" value="1" <?php checked($featured); ?>> <strong><?php esc_html_e('Featured on Homepage', 'customer-reviews-manager'); ?></strong></label>
            <label><input type="checkbox" name="kaia_review_consent" value="1" <?php checked($consent); ?>> <?php esc_html_e('Permission obtained to publish this review', 'customer-reviews-manager'); ?></label>
        </div>
    </div>
    <?php
}

function kaia_reviews_media_field($key, $label, $attachment_id)
{
    $preview = $attachment_id ? wp_get_attachment_image($attachment_id, 'thumbnail') : '';
    ?>
    <div class="kaia-review-field kaia-review-media" data-kaia-review-media>
        <label><?php echo esc_html($label); ?></label>
        <div class="kaia-review-media__preview" data-kaia-review-media-preview><?php echo wp_kses_post($preview); ?></div>
        <input type="hidden" name="kaia_review_<?php echo esc_attr($key); ?>_id" value="<?php echo esc_attr($attachment_id); ?>" data-kaia-review-media-id>
        <button type="button" class="button" data-kaia-review-media-select><?php esc_html_e('Select image', 'customer-reviews-manager'); ?></button>
        <button type="button" class="button-link-delete" data-kaia-review-media-remove <?php echo $attachment_id ? '' : 'hidden'; ?>><?php esc_html_e('Remove', 'customer-reviews-manager'); ?></button>
    </div>
    <?php
}

function kaia_reviews_save_meta($post_id)
{
    if (! isset($_POST['kaia_reviews_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['kaia_reviews_meta_nonce'])), 'kaia_reviews_save_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (wp_is_post_revision($post_id) || ! current_user_can('edit_post', $post_id)) {
        return;
    }

    $review_text = isset($_POST['kaia_review_text']) ? sanitize_textarea_field(wp_unslash($_POST['kaia_review_text'])) : '';
    update_post_meta($post_id, '_kaia_review_text', $review_text);

    $community_name = isset($_POST['kaia_review_community_name'])
        ? sanitize_text_field(wp_unslash($_POST['kaia_review_community_name']))
        : '';
    update_post_meta($post_id, '_kaia_review_community_name', $community_name);

    $rating = isset($_POST['kaia_review_rating']) ? absint($_POST['kaia_review_rating']) : 5;
    update_post_meta($post_id, '_kaia_review_rating', in_array($rating, range(1, 5), true) ? $rating : 5);

    $sources = kaia_reviews_sources();
    $source = isset($_POST['kaia_review_source']) ? sanitize_key(wp_unslash($_POST['kaia_review_source'])) : '';
    update_post_meta($post_id, '_kaia_review_source', array_key_exists($source, $sources) ? $source : '');

    $review_url = isset($_POST['kaia_review_url'])
        ? esc_url_raw(wp_unslash($_POST['kaia_review_url']), array('http', 'https'))
        : '';
    update_post_meta($post_id, '_kaia_review_url', $review_url);

    $types = kaia_reviews_display_types();
    $display_type = isset($_POST['kaia_review_display_type']) ? sanitize_key(wp_unslash($_POST['kaia_review_display_type'])) : 'designed';
    update_post_meta($post_id, '_kaia_review_display_type', array_key_exists($display_type, $types) ? $display_type : 'designed');

    $review_date = isset($_POST['kaia_review_date']) ? sanitize_text_field(wp_unslash($_POST['kaia_review_date'])) : '';
    if ($review_date && ! kaia_reviews_is_valid_date($review_date)) {
        $review_date = '';
    }
    update_post_meta($post_id, '_kaia_review_date', $review_date);

    foreach (array('photo', 'screenshot') as $media_key) {
        $field = 'kaia_review_' . $media_key . '_id';
        $attachment_id = isset($_POST[$field]) ? absint($_POST[$field]) : 0;
        if ($attachment_id && (! wp_attachment_is_image($attachment_id) || ! current_user_can('edit_post', $attachment_id))) {
            $attachment_id = 0;
        }
        update_post_meta($post_id, '_kaia_review_' . $media_key . '_id', $attachment_id);
    }

    update_post_meta($post_id, '_kaia_review_featured', isset($_POST['kaia_review_featured']) ? 1 : 0);
    update_post_meta($post_id, '_kaia_review_consent', isset($_POST['kaia_review_consent']) ? 1 : 0);
}
add_action('save_post_kaia_review', 'kaia_reviews_save_meta');

function kaia_reviews_is_valid_date($date)
{
    if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts)) {
        return false;
    }

    return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}
