<?php
defined('ABSPATH') || exit;

$desktop_rows = kaia_reviews_sanitize_row_count(kaia_reviews_get_display_setting('kaia_reviews_desktop_rows'));
$mobile_rows  = kaia_reviews_sanitize_row_count(kaia_reviews_get_display_setting('kaia_reviews_mobile_rows'));
$first_speed  = kaia_reviews_sanitize_speed(kaia_reviews_get_display_setting('kaia_reviews_first_row_speed'));
$second_speed = kaia_reviews_sanitize_speed(kaia_reviews_get_display_setting('kaia_reviews_second_row_speed'));
$modal_title_id = wp_unique_id('customer-reviews-modal-title-');
$marquee_style = sprintf(
    '--kaia-reviews-row-one-speed:%1$ds;--kaia-reviews-row-two-speed:%2$ds;',
    $first_speed,
    $second_speed
);
?>
<div class="kaia-reviews-component" data-kaia-reviews style="<?php echo esc_attr($marquee_style); ?>">
    <?php kaia_reviews_render_rows($reviews, $desktop_rows, 'desktop'); ?>
    <?php kaia_reviews_render_rows($reviews, $mobile_rows, 'mobile'); ?>

    <div class="kaia-reviews-modal" role="dialog" aria-modal="true" aria-labelledby="<?php echo esc_attr($modal_title_id); ?>" aria-hidden="true" data-kaia-reviews-modal>
        <div class="kaia-reviews-modal__dialog">
            <h2 id="<?php echo esc_attr($modal_title_id); ?>" class="screen-reader-text"><?php esc_html_e('Original customer feedback', 'customer-reviews-manager'); ?></h2>
            <button class="kaia-reviews-modal__close" type="button" aria-label="<?php esc_attr_e('Close original feedback', 'customer-reviews-manager'); ?>" data-kaia-reviews-close><span aria-hidden="true">×</span></button>
            <img src="" alt="" data-kaia-reviews-modal-image>
        </div>
    </div>
</div>
