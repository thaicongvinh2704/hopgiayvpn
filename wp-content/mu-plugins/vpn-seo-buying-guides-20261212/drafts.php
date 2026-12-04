<?php

defined('ABSPATH') || exit;

function vpn_seo_1212_draft_content(string $file): string {
    ob_start();
    require __DIR__ . '/' . $file;
    return wp_kses_post(trim(ob_get_clean()));
}

function vpn_seo_1212_update_apparel(): int {
    $post = vpn_seo_1202_find('private-label-folding-gift-box-sets');
    if (!$post || $post->post_type !== 'product' || $post->post_status !== 'draft'
        || get_post_meta($post->ID, '_vpn_release_batch', true) !== 'vpn-seo-20261202') {
        throw new RuntimeException('The original apparel gift box draft could not be verified.');
    }

    $content = vpn_seo_1212_draft_content('apparel-set.php');
    if ($post->post_content !== $content) {
        $original = vpn_seo_1202_content('apparel', array(
            '{{QUOTE_URL}}' => esc_url(home_url('/custom-packaging-boxes-manufacturer/#quote')),
            '{{TSHIRT_URL}}' => esc_url(home_url('/product/custom-t-shirt-packaging-box/')),
        ));
        if ($post->post_content !== $original) {
            throw new RuntimeException('The apparel draft has additional editor changes. Its content requires review.');
        }

        $saved = wp_update_post(wp_slash(array('ID' => $post->ID, 'post_content' => $content)), true);
        if (is_wp_error($saved) || !$saved || get_post_field('post_content', $post->ID) !== $content
            || get_post_status($post->ID) !== 'draft') {
            throw new RuntimeException('Could not verify the updated apparel gift box draft.');
        }
    }
    return $post->ID;
}

function vpn_seo_1212_add_case_pack_article(): int {
    $slug = 'gift-box-multipack-case-pack-calculation';
    $title = 'Gift Box Multipacks: How to Calculate Sets per Case and Carton Volume';
    $description = 'Calculate complete gift boxes per retail set, sets per case and carton volume. Follow worked examples for a 3-pack and a mixed-size assortment.';
    $post = vpn_seo_1202_find($slug);
    if ($post) {
        if ($post->post_type !== 'post' || $post->post_status !== 'draft' || $post->post_name !== $slug
            || get_post_meta($post->ID, '_vpn_release_batch', true) !== 'vpn-seo-20261212') {
            throw new RuntimeException('An existing post uses the gift box case-pack slug.');
        }
        return $post->ID;
    }

    $content = vpn_seo_1212_draft_content('case-pack-guide.php');
    $id = wp_insert_post(wp_slash(array(
        'post_type' => 'post',
        'post_status' => 'draft',
        'post_name' => $slug,
        'post_title' => $title,
        'post_content' => $content,
        'post_excerpt' => $description,
        'post_author' => get_current_user_id(),
        'meta_input' => array(
            '_vpn_release_batch' => 'vpn-seo-20261212',
            'rank_math_title' => 'Gift Box Case Packs: A Packing Guide for Sourcing from Vietnam',
            'rank_math_description' => $description,
        ),
    )), true);
    if (is_wp_error($id) || !$id || get_post_status($id) !== 'draft'
        || get_post_field('post_name', $id) !== $slug || get_post_field('post_content', $id) !== $content
        || get_post_meta($id, 'rank_math_description', true) !== $description) {
        throw new RuntimeException('Could not verify the gift box case-pack draft.');
    }
    return $id;
}

add_action('admin_init', static function () {
    if (!current_user_can('manage_options') || !current_user_can('edit_products') || !current_user_can('edit_posts')
        || wp_doing_ajax() || !function_exists('vpn_seo_1202_find')
        || !in_array(wp_parse_url(home_url('/'), PHP_URL_HOST), array('hopgiayvpn.com', 'www.hopgiayvpn.com'), true)) {
        return;
    }

    $option = 'vpn_seo_20261212_drafts';
    $steps = array('apparel' => 'vpn_seo_1212_update_apparel', 'case_pack' => 'vpn_seo_1212_add_case_pack_article');
    $state = (array) get_option($option, array());
    if (!array_diff_key($steps, $state['done'] ?? array()) || ($state['retry_at'] ?? 0) > time()) {
        return;
    }

    global $wpdb;
    $lock = 'vpn_seo_1212_' . md5(DB_NAME . $wpdb->prefix);
    if ((string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return;
    }

    try {
        $state = (array) get_option($option, array());
        if (($state['retry_at'] ?? 0) > time()) {
            return;
        }
        foreach (array_diff_key($steps, $state['done'] ?? array()) as $name => $step) {
            try {
                $state['done'][$name] = $step();
                unset($state['errors'][$name]);
            } catch (Throwable $error) {
                $state['errors'][$name] = $error->getMessage();
            }
            $state['retry_at'] = empty($state['errors']) ? 0 : time() + 300;
            update_option($option, $state, false);
        }
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    }
}, 110);

add_action('admin_notices', static function () {
    if (!current_user_can('manage_options')) {
        return;
    }

    $state = (array) get_option('vpn_seo_20261212_drafts', array());
    foreach ($state['errors'] ?? array() as $error) {
        echo '<div class="notice notice-warning"><p>' . esc_html('December 8–12 SEO release: ' . $error) . '</p></div>';
    }
    if (isset($state['done']['apparel'], $state['done']['case_pack']) && !get_user_meta(get_current_user_id(), '_vpn_seo_1212_drafts_notice', true)) {
        update_user_meta(get_current_user_id(), '_vpn_seo_1212_drafts_notice', 1);
        echo '<div class="notice notice-success is-dismissible"><p>December 8–12 SEO drafts are ready. <a href="'
            . esc_url(get_edit_post_link($state['done']['apparel'], 'raw'))
            . '">Review apparel gift boxes</a> · <a href="'
            . esc_url(get_edit_post_link($state['done']['case_pack'], 'raw'))
            . '">Review case-pack article</a>.</p></div>';
    }
});
