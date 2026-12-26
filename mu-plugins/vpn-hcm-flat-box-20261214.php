<?php
/**
 * Plugin Name: VPN – Ho Chi Minh City collapsible gift box
 * Description: Single-product release and quote destination for the blue flat-pack sample.
 */
namespace VPN\HcmFoldFlat;
defined('ABSPATH') || exit;

const SLUG = 'custom-collapsible-rigid-gift-box';
const TITLE = 'Custom Collapsible Rigid Gift Box';
const RELEASE = 'vpn-hcm-flat-box-20261214';
const DONE = 'vpn_hcm_fold_flat_product_id';
const ERROR_KEY = 'vpn_hcm_fold_flat_import_error';

function is_box($id): bool {
    return $id && (int) get_option(DONE, 0) === (int) $id
        && get_post_field('post_name', $id) === SLUG;
}

add_filter('custom_box_product_quote_context', static function ($ctx, $id) {
    if (!is_box($id)) return $ctx;
    $ctx['url'] = $ctx['sample_url'] = $ctx['mobile_url'] = '#quote';
    $ctx['form_args'] = array_merge($ctx['form_args'] ?? [], [
        'product_value' => get_post_field('post_title', $id),
        'quote_source' => SLUG, 'form_location' => 'product-detail',
        'current_page_url' => get_permalink($id),
    ]);
    return $ctx;
}, 50, 2);

add_action('wp', static function () {
    if (!is_singular('product') || !is_box(get_queried_object_id())) return;
    // Local previews are intentionally noindex. Keep their canonical inspectable.
    if (wp_get_environment_type() === 'local' && defined('RANK_MATH_VERSION')) {
        add_filter('rank_math/frontend/robots', static function ($robots) {
            if (($robots['index'] ?? '') === 'noindex' && !has_action('rank_math/head', 'rel_canonical')) {
                add_action('rank_math/head', 'rel_canonical', 25);
            }
            return $robots;
        }, 110);
    }
    add_action('wp_head', static function () { ?>
<style id="vpn-hcm-sample">
.product-gallery-main img.product-gallery-image{object-fit:contain}
#quote{scroll-margin-top:88px}
.vpn-hcm-demo,.vpn-hcm-photos{display:grid;gap:clamp(16px,3vw,32px);margin:24px auto;align-items:center}
.vpn-hcm-demo{grid-template-columns:minmax(200px, .75fr) minmax(0,1.45fr);padding:clamp(14px,2.5vw,28px);border-radius:14px;background:#f1f6f7}
.vpn-hcm-demo video{display:block;width:100%;max-width:315px;aspect-ratio:9/16;height:auto;margin:auto;border-radius:8px;background:#142c39}
.vpn-hcm-demo>p:empty{display:none}
.vpn-hcm-demo figure{margin:0!important;width:100%;max-width:100%}
.product-hero-short-description a{font-weight:600;color:#155880;text-decoration:underline}
@media(max-width:767px){.product-proof-line .product-proof-separator,.vpn-chat-greeting.vpn-chat-invite-visible{display:none!important}.product-proof-line{gap:6px!important}}
.vpn-hcm-demo>p:empty{display:none}
.vpn-hcm-demo figure{margin:0!important;width:100%;max-width:100%}
.product-hero-short-description a{font-weight:600;color:#155880;text-decoration:underline}
@media(max-width:767px){.product-proof-line .product-proof-separator,.vpn-chat-greeting.vpn-chat-invite-visible{display:none!important}.product-proof-line{gap:6px!important}}
.vpn-hcm-demo p:first-child,.vpn-hcm-demo h3:first-child{margin-top:0}
.vpn-hcm-photos{grid-template-columns:repeat(2,minmax(0,1fr));align-items:start}
.vpn-hcm-photos figure{margin:0!important;width:100%!important;max-width:100%!important}
.vpn-hcm-photos figure img{display:block;width:100%;height:auto;object-fit:contain;border-radius:8px;margin:0 auto}
.vpn-hcm-photos figcaption{font-size:15px;line-height:1.5;color:#355262;margin-top:9px;text-align:left}
.vpn-hcm-fit img{max-height:420px;background:#f0f4f5}
@media(max-width:650px){.vpn-hcm-demo,.vpn-hcm-photos{grid-template-columns:1fr}.vpn-hcm-photos{gap:20px}.vpn-hcm-demo video{max-width:260px}}
</style>
<?php }, 95);
    // Older versions of the footer lack the mobile_url argument.
    add_action('wp_footer', static function () { ?>
<script id="vpn-hcm-quote">
(function(){function link(){if(!document.getElementById('quote'))return;
document.querySelectorAll('.mobile-conversion-bar__quote').forEach(function(a){a.setAttribute('href','#quote');});}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',link);}else{link();}})();
</script>
<?php }, 95);
});

function release_box(): int {
    $id = (int) get_option(DONE);
    if ($id) return $id;
    if (!in_array(strtolower((string)wp_parse_url(home_url('/'), PHP_URL_HOST)), ['localhost','127.0.0.1','hopgiayvpn.com','www.hopgiayvpn.com'],true)) {
        throw new \RuntimeException('Unexpected website.');
    }
    $lock = 'vpn_hcm_fold_flat_install_lock';
    if (!add_option($lock, time(), '', false)) throw new \RuntimeException('An import is already in progress.');
    try {
        require_once __DIR__ . '/' . RELEASE . '/import.php';
        $id = create_box();
        update_option(DONE, $id, true);
        delete_option(ERROR_KEY);
        clean_post_cache($id);
        wc_delete_product_transients($id);
        do_action('litespeed_purge_post', $id);
        foreach (['/products/rigid-boxes/', '/products/', '/product-sitemap.xml'] as $path) {
            do_action('litespeed_purge_url', home_url($path));
        }
        return $id;
    } finally {
        delete_option($lock);
    }
}

// Only a signed-in site administrator can start the production migration.
// Local previews use the CLI runner instead. Never overwrite a prior publication.
add_action('admin_init', static function () {
    if (get_option(DONE) || get_option(ERROR_KEY) || wp_doing_ajax() || wp_doing_cron()
        || wp_get_environment_type() !== 'production' || !current_user_can('manage_options')
        || !current_user_can('publish_products') || !current_user_can('upload_files')
        || !in_array(wp_parse_url(home_url(),PHP_URL_HOST), ['hopgiayvpn.com','www.hopgiayvpn.com'], true)
        || !class_exists('WC_Product_Simple')) return;
    try { release_box(); }
    catch (\Throwable $e) { update_option(ERROR_KEY, $e->getMessage(), false); }
}, 60);
add_action('admin_notices', static function () {
    if (current_user_can('manage_options') && ($msg=get_option(ERROR_KEY))) {
        echo '<div class="notice notice-error"><p>VPN – Ho Chi Minh City gift box. '.esc_html($msg).'</p></div>';
    }
});
