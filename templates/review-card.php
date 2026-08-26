<?php
defined('ABSPATH') || exit;

$review_id    = $review->ID;
$name         = get_the_title($review_id);
$review_text  = get_post_meta($review_id, '_kaia_review_text', true);
$community_id = absint(get_post_meta($review_id, '_kaia_review_community_id', true));
$community    = get_post_meta($review_id, '_kaia_review_community_name', true);
if (! $community && $community_id) {
    $community = get_the_title($community_id);
}
$rating       = absint(get_post_meta($review_id, '_kaia_review_rating', true)) ?: 5;
$rating       = min(5, max(1, $rating));
$photo_id     = absint(get_post_meta($review_id, '_kaia_review_photo_id', true));
$screenshot_id = absint(get_post_meta($review_id, '_kaia_review_screenshot_id', true));
$source_key   = get_post_meta($review_id, '_kaia_review_source', true);
$sources      = kaia_reviews_sources();
$source       = $sources[$source_key] ?? '';
$review_url   = get_post_meta($review_id, '_kaia_review_url', true);
$review_link_label = 'facebook' === $source_key
    ? __('View on Facebook', 'customer-reviews-manager')
    : __('View Original Review', 'customer-reviews-manager');
$review_date  = get_post_meta($review_id, '_kaia_review_date', true);
$display_type = get_post_meta($review_id, '_kaia_review_display_type', true) ?: 'designed';
$screenshot_full = $screenshot_id ? wp_get_attachment_image_url($screenshot_id, 'full') : '';

if ('screenshot' === $display_type && ! $screenshot_full) {
    $display_type = 'designed';
}

if ('screenshot' === $display_type) {
    include CRM_PATH . 'templates/review-screenshot.php';
    return;
}
?>
<article class="kaia-review-card" <?php echo $interactive ? '' : 'aria-hidden="true"'; ?>>
    <span class="kaia-review-card__quote" aria-hidden="true">“</span>
    <div class="kaia-review-card__stars" aria-label="<?php echo esc_attr(sprintf(__('%d out of 5 stars', 'customer-reviews-manager'), $rating)); ?>">
        <span aria-hidden="true"><?php echo esc_html(str_repeat('★', $rating)); ?><span class="kaia-review-card__stars-empty"><?php echo esc_html(str_repeat('★', 5 - $rating)); ?></span></span>
    </div>
    <?php if ($review_text) : ?>
        <div class="kaia-review-card__text"><?php echo wpautop(esc_html($review_text)); ?></div>
    <?php endif; ?>
    <div class="kaia-review-card__person">
        <div class="kaia-review-card__photo">
            <?php if ($photo_id) : ?>
                <?php echo wp_get_attachment_image($photo_id, 'thumbnail', false, array('alt' => sprintf(__('Photo of %s', 'customer-reviews-manager'), $name), 'loading' => 'lazy', 'decoding' => 'async')); ?>
            <?php else : ?>
                <span aria-hidden="true"><?php echo esc_html(function_exists('mb_substr') ? mb_substr($name, 0, 1) : substr($name, 0, 1)); ?></span>
            <?php endif; ?>
        </div>
        <div class="kaia-review-card__identity">
            <h3><?php echo esc_html($name); ?></h3>
            <?php if ($community) : ?><p><?php echo esc_html($community); ?></p><?php endif; ?>
        </div>
    </div>
    <?php if ($source || $review_date) : ?>
        <p class="kaia-review-card__meta">
            <?php if ($source) : ?><span><?php echo esc_html($source); ?></span><?php endif; ?>
            <?php if ($source && $review_date) : ?><span aria-hidden="true">•</span><?php endif; ?>
            <?php if ($review_date) : ?><time datetime="<?php echo esc_attr($review_date); ?>"><?php echo esc_html(wp_date(get_option('date_format'), strtotime($review_date))); ?></time><?php endif; ?>
        </p>
    <?php endif; ?>
    <?php if ($review_url || ('both' === $display_type && $screenshot_full)) : ?>
        <div class="kaia-review-card__actions">
            <?php if ($review_url) : ?>
                <a class="kaia-review-card__source-link" href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener noreferrer" <?php echo $interactive ? '' : 'tabindex="-1"'; ?>><?php echo esc_html($review_link_label); ?><span aria-hidden="true">↗</span><span class="screen-reader-text"> <?php esc_html_e('(opens in a new tab)', 'customer-reviews-manager'); ?></span></a>
            <?php endif; ?>
            <?php if ('both' === $display_type && $screenshot_full) : ?>
                <button class="kaia-review-card__original" type="button" data-kaia-review-screenshot="<?php echo esc_url($screenshot_full); ?>" data-kaia-review-alt="<?php echo esc_attr(sprintf(__('Original feedback from %s', 'customer-reviews-manager'), $name)); ?>" <?php echo $interactive ? '' : 'tabindex="-1"'; ?>><?php esc_html_e('View Original Feedback', 'customer-reviews-manager'); ?></button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</article>
