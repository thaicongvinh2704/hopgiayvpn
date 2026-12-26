<?php
/**
 * Plugin Name: VPN US buyer guides — mobile tables
 */
defined('ABSPATH') || exit;

add_action('wp', static function () {
    if (!is_singular('post') || !get_post_meta(get_queried_object_id(), '_vpn_us_guide_20261216', true)) {
        return;
    }
    add_filter('body_class', static function ($classes) {
        $classes[] = 'vpn-us-' . sanitize_html_class(get_post_meta(get_queried_object_id(), '_vpn_us_guide_20261216', true));
        return $classes;
    });
    add_action('wp_enqueue_scripts', static function () {
        $file = '/assets/css/vpn-us-guides-20261216.css';
        if (is_file(get_template_directory() . $file)) {
            wp_enqueue_style('vpn-us-guides', get_template_directory_uri() . $file, [], filemtime(get_template_directory() . $file));
        }
    }, 120);
});
