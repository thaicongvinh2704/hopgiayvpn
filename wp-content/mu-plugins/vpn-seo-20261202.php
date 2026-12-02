<?php
/**
 * Plugin Name: VPN December 2 SEO Release
 * Description: Applies the paper bag QC update and adds a WooCommerce draft for folding apparel gift box sets.
 */

defined('ABSPATH') || exit;

function vpn_seo_1202_find(string $slug): ?WP_Post
{
    global $wpdb;
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} WHERE post_name IN (%s, %s) AND post_type NOT IN ('attachment', 'revision')",
        $slug,
        $slug . '__trashed'
    ));
    if ($wpdb->last_error || count($ids) > 1) {
        throw new RuntimeException('Could not verify a unique slug: ' . $slug);
    }
    return $ids ? get_post((int) $ids[0]) : null;
}

function vpn_seo_1202_content(string $file, array $links): string
{
    $source = file_get_contents(__DIR__ . '/vpn-seo-20261202/' . $file . '.html');
    if ($source === false || trim($source) === '') {
        throw new RuntimeException('Release content is missing: ' . $file);
    }
    return wp_kses_post(strtr(trim($source), $links));
}

function vpn_seo_1202_update_qc(): int
{
    $post = vpn_seo_1202_find('paper-bag-quality-control');
    if (!$post || $post->post_type !== 'post' || $post->post_status !== 'publish'
        || ($post->ID !== 8638 && wp_get_environment_type() !== 'local')
        || get_post_meta($post->ID, '_vpn_editorial_batch', true) !== 'paper-buyer-guides-20261103') {
        throw new RuntimeException('The original published QC guide could not be verified.');
    }

    $old_title = 'Paper Bag Quality Control: Bulk Inspection Checklist | VPN';
    $title = 'Paper Bag Quality Control Checklist for Importers | VPN';
    $old_description = 'Paper bag quality control for bulk orders: define production checks, inspect handles and seams, track defects and agree how the lot is released.';
    $description = 'Use this paper bag quality control checklist to review seams, handles, fit and cartons before shipment. See what to request from a factory in Vietnam.';
    $seo = [
        'rank_math_title' => [$old_title, $title],
        'rank_math_description' => [$old_description, $description],
        'rank_math_facebook_title' => [$old_title, $title],
        'rank_math_facebook_description' => [$old_description, $description],
    ];
    $meta = [];
    foreach ($seo as $key => [$original, $updated]) {
        $current = get_post_meta($post->ID, $key, true);
        if ($current === $original) {
            $meta[$key] = $updated;
        } elseif ($current !== $updated && in_array($key, ['rank_math_title', 'rank_math_description'], true)) {
            throw new RuntimeException('The QC guide SEO was edited separately: ' . $key);
        }
    }

    $panel = vpn_seo_1202_content('qc', [
        '{{QUOTE_URL}}' => esc_url(home_url('/custom-paper-bags-manufacturer/#quote')),
    ]);
    $content = $post->post_content;
    if (str_contains($content, 'factory-qc-record')) {
        if (substr_count($content, $panel) !== 1) {
            throw new RuntimeException('A different copy of the QC section already exists.');
        }
    } else {
        $anchor = '<h2>Turn the approved sample into a controlled production reference</h2>';
        if (substr_count($content, $anchor) !== 1) {
            throw new RuntimeException('The insertion point in the QC guide has changed.');
        }
        $content = str_replace($anchor, $panel . "\n" . $anchor, $content);
    }

    if ($content !== $post->post_content || $meta) {
        $saved = wp_update_post(wp_slash([
            'ID' => $post->ID,
            'post_content' => $content,
            'meta_input' => $meta,
        ]), true);
        if (is_wp_error($saved) || !$saved || get_post_field('post_content', $post->ID) !== $content
            || get_post_status($post->ID) !== 'publish') {
            throw new RuntimeException('Could not verify the saved QC guide.');
        }
    }
    foreach ($meta as $key => $value) {
        if (get_post_meta($post->ID, $key, true) !== $value) {
            throw new RuntimeException('Could not verify QC guide metadata: ' . $key);
        }
    }
    return $post->ID;
}

function vpn_seo_1202_add_apparel_draft(): int
{
    if (!function_exists('wc_get_product') || !current_user_can('edit_products')) {
        throw new RuntimeException('WooCommerce product editing is unavailable.');
    }
    $slug = 'private-label-folding-gift-box-sets';
    $category = get_term_by('slug', 'folding-carton-boxes', 'product_cat');
    if (!$category) {
        throw new RuntimeException('Folding Carton Boxes category is missing.');
    }
    $title = 'Private-Label Folding Apparel Gift Box Sets';
    $intro = 'For US importers and gift-wrap distributors sourcing empty boxes from Vietnam. Choose a flat-packed set for resale, then specify the box sizes, design and retail pack so the quote can be priced per sellable set.';
    $meta = [
        '_vpn_release_batch' => 'vpn-seo-20261202',
        'rank_math_title' => $title . ' from Vietnam',
        'rank_math_description' => 'Source empty folding apparel gift box sets from Vietnam. Compare 3-pack and mixed-size formats. Request a wholesale quote by sellable set.',
        'rank_math_focus_keyword' => 'folding apparel gift box sets',
    ];
    $content = vpn_seo_1202_content('apparel', [
        '{{QUOTE_URL}}' => esc_url(home_url('/custom-packaging-boxes-manufacturer/#quote')),
        '{{TSHIRT_URL}}' => esc_url(home_url('/product/custom-t-shirt-packaging-box/')),
    ]);
    $post = vpn_seo_1202_find($slug);
    if ($post) {
        if ($post->post_type !== 'product' || $post->post_status !== 'draft' || $post->post_name !== $slug
            || get_post_meta($post->ID, '_vpn_release_batch', true) !== $meta['_vpn_release_batch']) {
            throw new RuntimeException('An existing item uses the apparel set slug.');
        }
        $id = $post->ID;
    } else {
        $id = wp_insert_post(wp_slash([
            'post_type' => 'product',
            'post_status' => 'draft',
            'post_name' => $slug,
            'post_title' => $title,
            'post_author' => get_current_user_id(),
            'post_excerpt' => $intro,
            'post_content' => $content,
            'comment_status' => 'closed',
            'tax_input' => ['product_cat' => [(int) $category->term_id], 'product_type' => ['simple']],
            'meta_input' => $meta,
        ]), true);
    }
    $product = is_wp_error($id) || !$id ? false : wc_get_product($id);
    if (!$product || !$product->is_type('simple') || $product->get_status() !== 'draft'
        || $product->get_slug() !== $slug || $product->get_name() !== $title
        || $product->get_description() !== $content || $product->get_short_description() !== $intro
        || !in_array((int) $category->term_id, $product->get_category_ids(), true)) {
        throw new RuntimeException('Could not verify the apparel draft. Check WooCommerce Products.');
    }
    foreach ($meta as $key => $value) {
        if (get_post_meta($id, $key, true) !== $value) {
            throw new RuntimeException('Could not verify apparel draft metadata: ' . $key);
        }
    }
    return $id;
}

function vpn_seo_1202_deploy(): void
{
    if (!current_user_can('manage_options') || !current_user_can('publish_posts') || wp_doing_ajax()
        || !defined('RANK_MATH_VERSION')
        || !in_array(wp_parse_url(home_url(), PHP_URL_HOST), ['hopgiayvpn.com', 'www.hopgiayvpn.com'], true)) {
        return;
    }
    $option = 'vpn_seo_20261202_release';
    $steps = ['qc' => 'vpn_seo_1202_update_qc', 'apparel' => 'vpn_seo_1202_add_apparel_draft'];
    $status = (array) get_option($option, []);
    if (!array_diff_key($steps, $status['done'] ?? []) || ($status['retry_at'] ?? 0) > time()) {
        return;
    }

    global $wpdb;
    $lock = 'vpn_seo_1202_' . md5(DB_NAME . $wpdb->prefix);
    if ((string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return;
    }
    try {
        $status = (array) get_option($option, []);
        if (($status['retry_at'] ?? 0) > time()) {
            return;
        }
        foreach (array_diff_key($steps, $status['done'] ?? []) as $name => $apply) {
            try {
                $status['done'][$name] = $apply();
                unset($status['errors'][$name]);
                set_transient('vpn_seo_20261202_notice', 1, MINUTE_IN_SECONDS);
            } catch (Throwable $error) {
                $status['errors'][$name] = $error->getMessage();
            }
            $status['retry_at'] = empty($status['errors']) ? 0 : time() + 300;
            update_option($option, $status, false);
        }
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    }
}
add_action('admin_init', 'vpn_seo_1202_deploy', 105);

add_action('admin_notices', static function (): void {
    if (!current_user_can('manage_options')) {
        return;
    }
    $status = get_option('vpn_seo_20261202_release', []);
    foreach ($status['errors'] ?? [] as $message) {
        echo '<div class="notice notice-warning"><p>' . esc_html('December 2 SEO release: ' . $message) . '</p></div>';
    }
    if (get_transient('vpn_seo_20261202_notice') && isset($status['done']['qc'], $status['done']['apparel'])) {
        delete_transient('vpn_seo_20261202_notice');
        echo '<div class="notice notice-success is-dismissible"><p>Paper bag QC updated. <a href="'
            . esc_url(get_edit_post_link($status['done']['apparel'], 'raw'))
            . '">Review the apparel gift box set draft</a>.</p></div>';
    }
});
