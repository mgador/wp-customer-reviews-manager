<?php
defined('ABSPATH') || exit;
?>
<article class="kaia-review-card kaia-review-card--screenshot" <?php echo $interactive ? '' : 'aria-hidden="true"'; ?>>
    <p class="kaia-review-card__label"><?php esc_html_e('ORIGINAL CUSTOMER FEEDBACK', 'customer-reviews-manager'); ?></p>
    <button class="kaia-review-card__screenshot-button" type="button" data-kaia-review-screenshot="<?php echo esc_url($screenshot_full); ?>" data-kaia-review-alt="<?php echo esc_attr(sprintf(__('Original feedback from %s', 'customer-reviews-manager'), $name)); ?>" <?php echo $interactive ? '' : 'tabindex="-1"'; ?>>
        <?php echo wp_get_attachment_image($screenshot_id, 'medium_large', false, array('alt' => sprintf(__('Original feedback from %s', 'customer-reviews-manager'), $name), 'loading' => 'lazy', 'decoding' => 'async')); ?>
        <span><?php esc_html_e('View larger', 'customer-reviews-manager'); ?></span>
    </button>
    <div class="kaia-review-card__screenshot-caption">
        <h3><?php echo esc_html($name); ?></h3>
        <?php if ($community) : ?><p><?php echo esc_html($community); ?></p><?php endif; ?>
    </div>
    <?php if ($review_url) : ?>
        <div class="kaia-review-card__actions">
            <a class="kaia-review-card__source-link" href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener noreferrer" <?php echo $interactive ? '' : 'tabindex="-1"'; ?>><?php echo esc_html($review_link_label); ?><span aria-hidden="true">↗</span><span class="screen-reader-text"> <?php esc_html_e('(opens in a new tab)', 'customer-reviews-manager'); ?></span></a>
        </div>
    <?php endif; ?>
</article>
