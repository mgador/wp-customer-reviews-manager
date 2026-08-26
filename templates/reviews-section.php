<?php
defined('ABSPATH') || exit;

$more_url     = apply_filters('kaia_reviews_more_url', kaia_reviews_get_display_setting('kaia_reviews_more_url'));
$more_label   = kaia_reviews_get_display_setting('kaia_reviews_more_label');
$eyebrow      = kaia_reviews_get_display_setting('kaia_reviews_eyebrow');
$heading      = kaia_reviews_get_display_setting('kaia_reviews_heading');
$emphasis     = kaia_reviews_get_display_setting('kaia_reviews_heading_emphasis');
$intro        = kaia_reviews_get_display_setting('kaia_reviews_intro');
$desktop_rows = kaia_reviews_sanitize_row_count(kaia_reviews_get_display_setting('kaia_reviews_desktop_rows'));
$mobile_rows  = kaia_reviews_sanitize_row_count(kaia_reviews_get_display_setting('kaia_reviews_mobile_rows'));
$accent       = kaia_reviews_sanitize_color(kaia_reviews_get_display_setting('kaia_reviews_accent_color'));
$background_start = kaia_reviews_sanitize_background_start(kaia_reviews_get_display_setting('kaia_reviews_background_start'));
$background_end = kaia_reviews_sanitize_background_end(kaia_reviews_get_display_setting('kaia_reviews_background_end'));
$first_speed  = kaia_reviews_sanitize_speed(kaia_reviews_get_display_setting('kaia_reviews_first_row_speed'));
$second_speed = kaia_reviews_sanitize_speed(kaia_reviews_get_display_setting('kaia_reviews_second_row_speed'));
$section_style = sprintf(
    '--kaia-reviews-pink:%1$s;--kaia-reviews-background-start:%2$s;--kaia-reviews-background-end:%3$s;--kaia-reviews-row-one-speed:%4$ds;--kaia-reviews-row-two-speed:%5$ds;',
    $accent,
    $background_start,
    $background_end,
    $first_speed,
    $second_speed
);
?>
<section class="kaia-reviews" aria-labelledby="kaia-reviews-title" data-kaia-reviews style="<?php echo esc_attr($section_style); ?>">
    <div class="kaia-reviews__header">
        <?php if ($eyebrow) : ?><p class="kaia-reviews__eyebrow"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
        <h2 id="kaia-reviews-title"><?php echo esc_html($heading); ?><?php if ($emphasis) : ?><em><?php echo esc_html($emphasis); ?></em><?php endif; ?></h2>
        <?php if ($intro) : ?><p class="kaia-reviews__intro"><?php echo esc_html($intro); ?></p><?php endif; ?>
    </div>

    <?php kaia_reviews_render_rows($reviews, $desktop_rows, 'desktop'); ?>
    <?php kaia_reviews_render_rows($reviews, $mobile_rows, 'mobile'); ?>

    <?php if ($more_url) : ?>
        <div class="kaia-reviews__cta-wrap">
            <a class="kaia-reviews__cta" href="<?php echo esc_url($more_url); ?>"><?php echo esc_html($more_label); ?><span aria-hidden="true">→</span></a>
        </div>
    <?php endif; ?>

    <div class="kaia-reviews-modal" role="dialog" aria-modal="true" aria-labelledby="kaia-reviews-modal-title" aria-hidden="true" data-kaia-reviews-modal>
        <div class="kaia-reviews-modal__dialog">
            <h2 id="kaia-reviews-modal-title" class="screen-reader-text"><?php esc_html_e('Original customer feedback', 'customer-reviews-manager'); ?></h2>
            <button class="kaia-reviews-modal__close" type="button" aria-label="<?php esc_attr_e('Close original feedback', 'customer-reviews-manager'); ?>" data-kaia-reviews-close><span aria-hidden="true">×</span></button>
            <img src="" alt="" data-kaia-reviews-modal-image>
        </div>
    </div>
</section>
