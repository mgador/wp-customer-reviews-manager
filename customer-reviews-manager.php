<?php
/**
 * Plugin Name: Customer Reviews Manager
 * Plugin URI: https://github.com/mgador/wp-customer-reviews-manager
 * Description: Manage customer testimonials and display featured reviews in an accessible marquee.
 * Version: 1.2.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Marco Gador
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: customer-reviews-manager
 * Update URI: https://github.com/mgador/wp-customer-reviews-manager
 */

defined('ABSPATH') || exit;

define('CRM_VERSION', '1.2.0');
define('CRM_FILE', __FILE__);
define('CRM_PATH', plugin_dir_path(__FILE__));
define('CRM_URL', plugin_dir_url(__FILE__));

// Backward-compatible aliases for sites migrating from Kaia Customer Reviews.
defined('KAIA_REVIEWS_VERSION') || define('KAIA_REVIEWS_VERSION', CRM_VERSION);
defined('KAIA_REVIEWS_FILE') || define('KAIA_REVIEWS_FILE', CRM_FILE);
defined('KAIA_REVIEWS_PATH') || define('KAIA_REVIEWS_PATH', CRM_PATH);
defined('KAIA_REVIEWS_URL') || define('KAIA_REVIEWS_URL', CRM_URL);

require_once CRM_PATH . 'includes/post-type.php';
require_once CRM_PATH . 'includes/meta-fields.php';
require_once CRM_PATH . 'includes/admin-columns.php';
require_once CRM_PATH . 'includes/queries.php';
require_once CRM_PATH . 'includes/assets.php';
require_once CRM_PATH . 'includes/rendering.php';
require_once CRM_PATH . 'includes/updater.php';

register_activation_hook(__FILE__, 'crm_activate');

function crm_activate()
{
    kaia_reviews_register_post_type();
    kaia_reviews_maybe_seed_legacy_display_settings();
    flush_rewrite_rules();
}
