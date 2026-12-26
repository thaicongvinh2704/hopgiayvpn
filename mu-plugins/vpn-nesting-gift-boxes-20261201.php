<?php
/**
 * Plugin Name: VPN Nesting Gift Box Release
 * Description: Publishes the approved wholesale nesting gift box set and category from WordPress admin.
 */

defined('ABSPATH') || exit;

function vpn_nesting_release_can_publish(): bool {
    $host = wp_parse_url(home_url('/'), PHP_URL_HOST);
    return current_user_can('manage_woocommerce') && current_user_can('manage_options')
        && (wp_get_environment_type() === 'local' || in_array($host, ['hopgiayvpn.com', 'www.hopgiayvpn.com'], true));
}

add_action('admin_notices', static function (): void {
    if (!vpn_nesting_release_can_publish() || wp_doing_ajax()) {
        return;
    }

    $result = get_option('vpn_nesting_gift_boxes_20261201', []);
    if (!empty($result['product_url'])) {
        if (isset($_GET['vpn_nesting_release'])) {
            echo '<div class="notice notice-success is-dismissible"><p>Nesting gift box release published. <a href="' .
                esc_url($result['product_url']) . '">View product</a> · <a href="' .
                esc_url($result['category_url']) . '">View category</a>.</p></div>';
        }
        return;
    }

    echo '<div class="notice notice-info"><p><strong>Nesting gift box update ready</strong></p>';
    echo '<p>Publish the Custom Nesting Gift Box Set and its category, including the five approved gallery images.</p>';
    if (!empty($result['error'])) {
        echo '<p>' . esc_html($result['error']) . '</p>';
    }
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="vpn_publish_nesting_gift_boxes">';
    wp_nonce_field('vpn_publish_nesting_gift_boxes');
    submit_button('Publish nesting gift boxes', 'primary', 'submit', false);
    echo '</form><p></p></div>';
});

add_action('admin_post_vpn_publish_nesting_gift_boxes', static function (): void {
    if (!vpn_nesting_release_can_publish()) {
        wp_die('Administrator access is required.', '', ['response' => 403]);
    }
    check_admin_referer('vpn_publish_nesting_gift_boxes');

    $result_key = 'vpn_nesting_gift_boxes_20261201';
    $lock_key = 'vpn_nesting_gift_boxes_20261201_lock';
    $result = get_option($result_key, []);
    if (empty($result['product_url']) && add_option($lock_key, time(), '', false)) {
        try {
            require_once __DIR__ . '/vpn-nesting-gift-boxes-20261201/import.php';
            update_option($result_key, vpn_publish_nesting_gift_box_release(), false);
        } catch (Throwable $error) {
            update_option($result_key, ['error' => $error->getMessage()], false);
        } finally {
            delete_option($lock_key);
        }
    }

    wp_safe_redirect(add_query_arg('vpn_nesting_release', '1', admin_url('index.php')));
    exit;
});
