<?php
/**
 * CLI integration test. Requires a disposable MariaDB instance on loopback:33972
 * and a clean copy of WP core under the temp directory. Never load the site DB.
 */
if (PHP_SAPI !== 'cli') {
    exit;
}
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/hopgiayvpn/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$work = sys_get_temp_dir() . '/vpn-llms-qa-20261212';
define('ABSPATH', $work . '/wp/');
define('DB_HOST', '127.0.0.1:33972');
define('DB_USER', 'root');
define('DB_PASSWORD', trim(file_get_contents($work . '/qa-token')));
define('DB_NAME', 'vpn_directory_' . bin2hex(random_bytes(4)));
$db = new mysqli('127.0.0.1', DB_USER, DB_PASSWORD, '', 33972);
$dbdir = $db->query('SELECT @@datadir')->fetch_row()[0];
if (!realpath($work . '/db') || realpath($dbdir) !== realpath($work . '/db') || is_file(ABSPATH . 'wp-config.php')) {
    throw new RuntimeException('Requires an isolated, disposable instance');
}
$db->query('CREATE DATABASE ' . DB_NAME . ' CHARACTER SET utf8mb4');
$db->close();
define('WP_INSTALLING', true);
define('WP_ENVIRONMENT_TYPE', 'local');
define('WP_HOME', 'http://localhost/hopgiayvpn');
define('WP_SITEURL', WP_HOME);
define('WP_HTTP_BLOCK_EXTERNAL', true);
define('DISABLE_WP_CRON', true);
define('WP_DISABLE_FATAL_ERROR_HANDLER', true);
define('WP_MEMORY_LIMIT', '384M');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');
$table_prefix = 'vld_';
require ABSPATH . 'wp-settings.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
add_filter('pre_wp_mail', '__return_false');
add_filter('pre_http_request', static fn() => new WP_Error('offline'));
make_db_current_silent();
populate_options();
populate_roles();
wp_installing(false);
$wp_rewrite->set_permalink_structure('/%postname%/');
register_post_type('product', ['public' => true, 'rewrite' => ['slug' => 'product'], 'supports' => ['title','thumbnail','editor']]);
register_taxonomy('product_cat', ['product'], ['public' => true, 'rewrite' => ['slug' => 'products']]);
register_taxonomy('product_visibility', ['product'], ['public' => false]);
// Use Rank Math's indexability logic with local metadata and neutral defaults.
$helpers = dirname(__DIR__) . '/wp-content/plugins/seo-by-rank-math/includes/helpers/';
require $helpers . 'class-post-type.php';
require $helpers . 'class-taxonomy.php';
class VpnDirectoryFixtureHelper {
    use \RankMath\Helpers\Post_Type, \RankMath\Helpers\Taxonomy;
    public static function get_settings($key) { return []; }
    public static function get_post_meta($key, $id) { return get_post_meta($id, 'rank_math_' . $key, true); }
    public static function get_term_meta($key, $term) { return get_term_meta($term->term_id, 'rank_math_' . $key, true); }
}
class_alias('VpnDirectoryFixtureHelper', 'RankMath\Helper');
wp_insert_term('Packaging guides', 'category', ['slug' => 'packaging-guides']);
wp_insert_term('Rigid boxes', 'product_cat', ['slug' => 'rigid-boxes']);
foreach (['post','product'] as $type) {
    $slugs = ['folding-box', 'mailer-box', 'printed-box', 'gift-box'];
    if ($type === 'product') {
        $slugs[] = 'custom-tea-paper-tube-packaging';
        $slugs[] = 'custom-burgundy-magnetic-perfume-gift-box-velvet-insert';
    }
    foreach ($slugs as $idx => $slug) {
        $id = wp_insert_post([
            'post_type' => $type, 'post_status' => 'publish', 'post_name' => $type === 'post' ? "guide-$slug" : $slug,
            'post_title' => "Custom packaging $slug", 'post_date' => '2024-01-0' . (1 + $idx) . ' 01:00:00',
            'post_content' => str_repeat('The printed box fits the approved sample. ', 55),
        ]);
        update_post_meta($id, '_thumbnail_id', 345);
        wp_set_object_terms($id, $type === 'product' ? 'rigid-boxes' : 'packaging-guides',
            $type === 'product' ? 'product_cat' : 'category');
    }
}
require dirname(__DIR__) . '/wp-content/mu-plugins/vpn-llms-directory.php';
VPN\LlmsDirectory\rebuild();

function vpn_directory_check($ok, $label) {
    if (!$ok) {
        throw new RuntimeException('FAIL ' . $label);
    }
    echo 'PASS ' . $label . PHP_EOL;
}
function vpn_directory_snapshot(string $slug, bool $expected, string $label) {
    $callback = 'VPN\LlmsDirectory\refresh';
    $queued = has_action('shutdown', $callback) === 90;
    if ($queued) {
        call_user_func($callback);
        remove_action('shutdown', $callback, 90);
    }
    $text = file_get_contents(VPN\LlmsDirectory\OUTPUT);
    vpn_directory_check($queued && $text === VPN\LlmsDirectory\render() && str_contains($text, "/$slug/") === $expected, $label);
    return $text;
}

global $wpdb;
$file = VPN\LlmsDirectory\OUTPUT;
$before = file_get_contents($file);
$hook = 'VPN\LlmsDirectory\refresh';
$prefix = 'vpn-qa-' . wp_generate_password(10, false, false);
$prefix = strtolower($prefix);
vpn_directory_check($before === VPN\LlmsDirectory\render(), 'Snapshot matches the WordPress render');
foreach ([$wpdb->posts, $wpdb->postmeta, $wpdb->terms, $wpdb->term_taxonomy, $wpdb->term_relationships, $wpdb->options] as $table) {
    if ('InnoDB' !== $wpdb->get_var($wpdb->prepare(
        'SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=%s', $table
    ))) {
        throw new RuntimeException('Transactional database required');
    }
}
if ($wpdb->query('START TRANSACTION') === false) {
    throw new RuntimeException('Could not begin the local transaction');
}
try {
    foreach (['post', 'product'] as $type) {
        $is_product = $type === 'product';
        $slug = "$prefix-$type";
        $taxonomy = $is_product ? 'product_cat' : 'category';
        $term = get_term_by('slug', $is_product ? 'rigid-boxes' : 'packaging-guides', $taxonomy);
        $source = get_posts(['post_type' => $type, 'numberposts' => 1, 'meta_key' => '_thumbnail_id'])[0];
        $id = wp_insert_post([
            'post_type' => $type, 'post_status' => 'draft', 'post_name' => $slug,
            'post_title' => 'Packaging approval for a custom gift box',
            'post_content' => $source->post_content,
        ], true);
        if (is_wp_error($id)) {
            throw new RuntimeException($id->get_error_message());
        }
        update_post_meta($id, '_thumbnail_id', 345);
        wp_set_object_terms($id, [(int) $term->term_id], $taxonomy);
        vpn_directory_snapshot($slug, false, "$type draft excluded");
        $future = gmdate('Y-m-d H:i:s', time() + WEEK_IN_SECONDS);
        wp_update_post(['ID' => $id, 'post_status' => 'future', 'post_date' => get_date_from_gmt($future),
            'post_date_gmt' => $future, 'edit_date' => true]);
        vpn_directory_check(get_post_status($id) === 'future', "$type scheduled successfully");
        vpn_directory_snapshot($slug, false, "$type scheduled item held until publication");
        wp_update_post(['ID' => $id, 'post_status' => 'draft', 'post_date' => current_time('mysql'),
            'post_date_gmt' => current_time('mysql', true)]);
        remove_action('shutdown', $hook, 90);
        wp_publish_post($id);
        $text = vpn_directory_snapshot($slug, true, "$type publication schedules refresh and enters rolling list");
        vpn_directory_check(substr_count($text, '- [') === substr_count($before, '- [')
            && str_contains($text, '/product/custom-tea-paper-tube-packaging/')
            && str_contains($text, '/product/custom-burgundy-magnetic-perfume-gift-box-velvet-insert/'),
            "$type does not displace selected products or increase the link count");
        update_post_meta($id, 'rank_math_robots', ['noindex']);
        vpn_directory_snapshot($slug, false, "$type noindex excluded");
        delete_post_meta($id, 'rank_math_robots');
        vpn_directory_snapshot($slug, true, "$type restored after noindex removed");
        update_post_meta($id, 'rank_math_canonical_url', 'https://hopgiayvpn.com/about/');
        vpn_directory_snapshot($slug, false, "$type alternate canonical excluded");
        delete_post_meta($id, 'rank_math_canonical_url');
        delete_post_meta($id, '_thumbnail_id');
        vpn_directory_snapshot($slug, false, "$type missing a featured image excluded");
        update_post_meta($id, '_thumbnail_id', 345);
        vpn_directory_snapshot($slug, true, "$type restored after featured image added");
        wp_set_object_terms($id, [], $taxonomy);
        vpn_directory_snapshot($slug, false, "$type without relevant category excluded");
        wp_set_object_terms($id, [(int) $term->term_id], $taxonomy);
        vpn_directory_snapshot($slug, true, "$type restored after categorization");
        if ($is_product) {
            wp_set_object_terms($id, ['exclude-from-catalog'], 'product_visibility');
            vpn_directory_snapshot($slug, false, 'Product hidden from the catalog excluded');
            wp_set_object_terms($id, [], 'product_visibility');
            vpn_directory_snapshot($slug, true, 'Product restored after catalog visibility restored');
        }
        wp_update_post(['ID' => $id, 'post_password' => 'protected']);
        vpn_directory_snapshot($slug, false, "$type password protected excluded");
        wp_update_post(['ID' => $id, 'post_password' => '', 'post_status' => 'private']);
        vpn_directory_snapshot($slug, false, "$type private excluded");
        wp_update_post(['ID' => $id, 'post_status' => 'publish', 'post_content' => 'Incomplete']);
        vpn_directory_snapshot($slug, false, "$type insufficient content excluded");
        wp_update_post(['ID' => $id, 'post_content' => $source->post_content,
            'post_title' => 'Packaging links [link](https://example.org/)']);
        vpn_directory_snapshot($slug, false, "$type injected Markdown excluded");
        wp_update_post(['ID' => $id, 'post_title' => 'Paper packaging for a wholesale buyer', 'post_name' => "$slug-new"]);
        $doc = vpn_directory_snapshot("$slug-new", true, "$type updated URL included");
        vpn_directory_check(!str_contains($doc, "/$slug/"), "$type obsolete slug removed");
        wp_trash_post($id);
        vpn_directory_snapshot("$slug-new", false, "$type removed when trashed");
        wp_delete_post($id, true);
        vpn_directory_snapshot("$slug-new", false, "$type deleted permanently from the temporary fixture");
    }
    $pinned = get_page_by_path('custom-tea-paper-tube-packaging', OBJECT, ['product']);
    update_post_meta($pinned->ID, 'rank_math_robots', ['noindex']);
    vpn_directory_snapshot($pinned->post_name, false, 'Pinned item also respects noindex');
} finally {
    remove_action('shutdown', $hook, 90);
    $wpdb->query('ROLLBACK');
    wp_cache_flush_runtime();
}
vpn_directory_check(!$wpdb->get_var($wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE post_name LIKE %s LIMIT 1",
    $wpdb->esc_like($prefix) . '%')), 'No temporary posts remain');
VPN\LlmsDirectory\rebuild();
vpn_directory_check($before === file_get_contents($file) && $before === VPN\LlmsDirectory\render(),
    'Rollback restored the isolated directory');

// Let WordPress itself dispatch the real shutdown hook for a combined update.
foreach (['product', 'post'] as $type) {
    $id = wp_insert_post([
        'post_type' => $type, 'post_status' => 'publish', 'post_name' => "automatic-new-$type",
        'post_title' => "Automatic packaging $type", 'post_content' => $source->post_content,
    ]);
    update_post_meta($id, '_thumbnail_id', 345);
    wp_set_object_terms($id, $type === 'product' ? 'rigid-boxes' : 'packaging-guides',
        $type === 'product' ? 'product_cat' : 'category');
}
vpn_directory_check($before === file_get_contents($file), 'File is unchanged while a batch is being saved');
add_action('shutdown', static function () use ($file) {
    $text = file_get_contents($file);
    vpn_directory_check(str_contains($text, '/automatic-new-post/')
        && str_contains($text, '/automatic-new-product/') && $text === VPN\LlmsDirectory\render(),
        'WordPress shutdown published both updates together to the isolated static file');
}, 99);
