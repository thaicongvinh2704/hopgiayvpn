<?php
/**
 * Plugin Name: VPN Frontend Option Priming
 * Description: Batch the small options read during ordinary storefront requests.
 */

defined( 'ABSPATH' ) || exit;

function vpn_prime_storefront_options(): void {
    if ( ! function_exists( 'wp_prime_option_caches' )
        || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true )
        || is_admin() || wp_doing_ajax() || wp_doing_cron() || wp_installing()
        || ( defined( 'WP_CLI' ) && WP_CLI )
        || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
    ) {
        return;
    }

    // Core skips autoloaded/cached keys and handles missing options. Keep the
    // existing get_option() filters, upgrade checks and invalidation intact.
    wp_prime_option_caches( array(
        'custom_box_product_category_rewrite_version',
        'vpn_kraft_category_release',
        'vpn_bakery_category_release',
        'vpn_cbx_autopublish_20261010_done',
        'vpn_sbs_paperboard_20261017_done',
        'vpn_shipping_autopublish_20261010_done',
        'vpn_bakery_copy_20261026_attempt',
        'vpn_paper_bags_20261013_done',
        'vpn_drawer_20261014_done',
        'vpn_paper_blog_context_20261026_attempt',
        'vpn_category_studio_cache_release',
        'vpn_native_webp_cache_disabled',
        'vpn_native_webp_cache_revision',
        'vpn_virtual_landing_sitemap_revision',
        'vpn_template_sitemap_lastmod_revision',
        'vpn_chat_schema_version',
        'vpn_chat_invitation_version',
        'vpn_chat_rate_limits_version',
        'classic-editor-allow-users',
        'classic-editor-replace',
        'woocommerce_custom_orders_table_data_sync_enabled',
        'woocommerce_custom_orders_table_background_sync_mode',
        'woocommerce_address_autocomplete_provider',
        'wc_feature_woocommerce_brands_enabled',
        'woocommerce_show_marketplace_suggestions',
        'woocommerce_feature_agentic_checkout_enabled',
        'woocommerce_feature_fulfillments_enabled',
        'woocommerce_feature_push_notifications_enabled',
        'woocommerce_enable_delayed_account_creation',
        'woocommerce_thumbnail_cropping',
        'woocommerce_myaccount_page_id',
        'woocommerce_checkout_page_id',
        'woocommerce_cart_page_id',
        'woocommerce_demo_store',
        'site_logo',
    ) );
}
add_action( 'muplugins_loaded', 'vpn_prime_storefront_options' );
