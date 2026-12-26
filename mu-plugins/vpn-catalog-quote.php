<?php
/**
 * Plugin Name: VPN – Catalog quote selection and compact forms
 * Description: Carry the selected format into the existing quote forms on nine buyer pages.
 */
namespace VPN\CatalogQuotes;
defined('ABSPATH') || exit;

const PRODUCTS = [
    'custom-collapsible-rigid-gift-box',
    'custom-greaseproof-bakery-paper-bags',
];
const FACTORY = 'custom-packaging-boxes-manufacturer';
const PIZZA = 'custom-pizza-boxes-manufacturer';

function route(): string {
    if (is_admin() || !is_main_query() || is_search() || is_feed() || is_paged() || is_embed() || wp_doing_ajax()) {
        return '';
    }
    // These paths are rewritten by the theme. Pizza can be a virtual page with post ID 0.
    $path = function_exists('custom_box_current_request_path') ? trim(custom_box_current_request_path(), '/') : '';
    if ($path === PIZZA || ($path === FACTORY && !is_404())) {
        return $path;
    }
    if (is_404()) {
        return '';
    }
    if (is_front_page()) {
        return 'home';
    }
    if (is_tax('product_cat', ['rigid-boxes','paper-tube-packaging','pizza-boxes'])) {
        return get_queried_object()->slug;
    }
    if (is_page('contact')) {
        return 'contact';
    }
    if (is_singular('product')) {
        $slug = get_post_field('post_name', get_queried_object_id());
        if (in_array($slug, PRODUCTS, true)) {
            return $slug;
        }
    }
    return '';
}

add_action('wp', static function () {
    // This archive has no inline form. Keep the contact permalink, including on page 2+.
    if (!is_admin() && !is_feed() && !is_embed() && !is_404() && is_tax('product_cat', 'custom-printed-paper-boxes')) {
        add_filter('custom_box_footer_cta_destination', static function () {
            return home_url('/contact/#quote');
        });
        add_action('wp_enqueue_scripts', static function () {
            $file = 'vpn-catalog-quote/quote.js';
            wp_enqueue_script('vpn-catalog-quote', plugin_dir_url(__FILE__) . $file, [], filemtime(__DIR__ . '/' . $file), true);
        }, 100);
        return;
    }
    $page = route();
    if (!$page) {
        return;
    }
    $is_product = in_array($page, PRODUCTS, true);
    add_filter('body_class', static function ($classes) use ($page) {
        $classes[] = 'vpn-catalog-quote';
        $classes[] = 'vpn-catalog-quote-' . $page;
        return $classes;
    });
    // Keep the original links in navigation, editorial content and category cards.
    add_filter('custom_box_mobile_actions', '__return_true');
    add_filter('custom_box_mobile_quote_destination', static function ($url) use ($page, $is_product) {
        if ($is_product || in_array($page, ['home', 'contact'], true)) {
            return '#quote';
        }
        return $page === 'pizza-boxes' ? home_url('/' . PIZZA . '/#vpb-quote') : $url;
    });
    if ($page === 'pizza-boxes') {
        add_filter('custom_box_pizza_quote_prefill', '__return_true');
    }
    if ($page === 'paper-tube-packaging') {
        // This category has no inline form. Reuse its existing main CTA link.
        add_filter('custom_box_footer_cta_destination', static function () {
            return home_url('/' . FACTORY . '/?box_category=paper-tube-packaging#factory-quote');
        });
    }
    if ($is_product) {
        add_filter('custom_box_product_quote_context', static function ($ctx, $id) {
            if ((int) $id === get_queried_object_id()) {
                $ctx['url'] = $ctx['sample_url'] = '#quote';
            }
            return $ctx;
        }, 90, 2);
    }

    add_filter('custom_box_quote_form_args', static function ($args) use ($page, $is_product) {
        if (($args['section_id'] ?? 'quote') !== 'quote' || !empty($args['product_brief'])) {
            return $args;
        }
        $args['compact_flow'] = true;
        if ($is_product) {
            $args['sample_image_id'] = get_post_thumbnail_id(get_queried_object_id());
            $args['bakery_sample'] = $page === 'custom-greaseproof-bakery-paper-bags';
        }
        return $args;
    });

    add_action('wp_enqueue_scripts', static function () {
        $dir = __DIR__ . '/vpn-catalog-quote/';
        $url = plugin_dir_url(__FILE__) . 'vpn-catalog-quote/';
        wp_enqueue_style('vpn-catalog-quote', $url . 'quote.css', [], filemtime($dir . 'quote.css'));
        wp_enqueue_script('vpn-catalog-quote', $url . 'quote.js', [], filemtime($dir . 'quote.js'), true);
        if (wp_script_is('vpn-chat-launcher', 'enqueued')) {
            wp_add_inline_script('vpn-chat-launcher',
                'if(window.VPNChatLauncher){window.VPNChatLauncher.greeting_enabled=false;}', 'before');
        }
    }, 100);
}, 100);
