<?php

defined('ABSPATH') || exit;

const CRM_GITHUB_REPOSITORY = 'mgador/wp-customer-reviews-manager';
const CRM_GITHUB_RELEASE_TRANSIENT = 'crm_latest_github_release';

/**
 * Return the latest published GitHub release, cached to avoid API rate limits.
 */
function crm_get_latest_github_release()
{
    $cached = get_site_transient(CRM_GITHUB_RELEASE_TRANSIENT);

    if (false !== $cached) {
        return is_array($cached) ? $cached : null;
    }

    $response = wp_remote_get(
        'https://api.github.com/repos/' . CRM_GITHUB_REPOSITORY . '/releases/latest',
        array(
            'headers' => array(
                'Accept'     => 'application/vnd.github+json',
                'User-Agent' => 'Customer-Reviews-Manager/' . CRM_VERSION . '; ' . home_url('/'),
            ),
            'timeout' => 10,
        )
    );

    if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
        set_site_transient(CRM_GITHUB_RELEASE_TRANSIENT, 'unavailable', HOUR_IN_SECONDS);
        return null;
    }

    $release = json_decode(wp_remote_retrieve_body($response), true);

    if (! is_array($release) || empty($release['tag_name'])) {
        set_site_transient(CRM_GITHUB_RELEASE_TRANSIENT, 'unavailable', HOUR_IN_SECONDS);
        return null;
    }

    set_site_transient(CRM_GITHUB_RELEASE_TRANSIENT, $release, 6 * HOUR_IN_SECONDS);
    return $release;
}

function crm_get_release_package_url($release)
{
    foreach ((array) ($release['assets'] ?? array()) as $asset) {
        if ('customer-reviews-manager.zip' === ($asset['name'] ?? '')) {
            return esc_url_raw($asset['browser_download_url'] ?? '');
        }
    }

    return '';
}

/**
 * Supply updates for the Update URI host declared in the plugin header.
 */
function crm_check_github_update($update, $plugin_data, $plugin_file)
{
    if (plugin_basename(CRM_FILE) !== $plugin_file) {
        return $update;
    }

    $release = crm_get_latest_github_release();

    if (! $release || ! empty($release['draft']) || ! empty($release['prerelease'])) {
        return $update;
    }

    $version = ltrim((string) $release['tag_name'], 'vV');
    $package = crm_get_release_package_url($release);

    if (! $package || ! preg_match('/^\d+(?:\.\d+){1,3}(?:[-+][0-9A-Za-z.-]+)?$/', $version)) {
        return $update;
    }

    return array(
        'id'           => 'https://github.com/' . CRM_GITHUB_REPOSITORY,
        'slug'         => 'customer-reviews-manager',
        'plugin'       => $plugin_file,
        'version'      => $version,
        'url'          => 'https://github.com/' . CRM_GITHUB_REPOSITORY,
        'package'      => $package,
        'tested'       => '6.8',
        'requires_php' => '7.4',
        'icons'        => array(),
        'banners'      => array(),
    );
}
add_filter('update_plugins_github.com', 'crm_check_github_update', 10, 3);

function crm_clear_release_cache($upgrader, $options)
{
    if ('update' !== ($options['action'] ?? '') || 'plugin' !== ($options['type'] ?? '')) {
        return;
    }

    if (in_array(plugin_basename(CRM_FILE), (array) ($options['plugins'] ?? array()), true)) {
        delete_site_transient(CRM_GITHUB_RELEASE_TRANSIENT);
    }
}
add_action('upgrader_process_complete', 'crm_clear_release_cache', 10, 2);
