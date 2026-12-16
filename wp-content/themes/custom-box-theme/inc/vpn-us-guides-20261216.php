<?php
/**
 * Stage all five approved guides, then publish the verified drafts once.
 */
namespace VPN\USGuides20261216;
defined('ABSPATH') || exit;

const VERSION = '2026-12-16-us-guides-v2-publish';
const PUBLISHED = 'vpn_us_guides_20261216_published_ids';
const OPTION = 'vpn_us_guides_20261216_version';
const OWNER = '_vpn_us_guide_20261216';
const MONTH = '2026/12/';
const BUNDLE = __DIR__ . '/product-sample-deploy-assets/uploads/' . MONTH;
const CONTENT = __DIR__ . '/vpn-us-guides-20261216/';

function ensure($ok, string $message): void {
    if (!$ok || is_wp_error($ok)) {
        throw new \RuntimeException($message . (is_wp_error($ok) ? ' ' . $ok->get_error_message() : ''));
    }
}

function media_id(string $name): int {
    global $wpdb;
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='_wp_attached_file' AND meta_value=%s",
        MONTH . $name
    ));
    ensure(!$wpdb->last_error && count($ids) <= 1, 'Media conflict: ' . $name);
    return (int) ($ids[0] ?? 0);
}

function prepare(array $m, array $uploads): array {
    global $wpdb;
    $slug = $m['slug'];
    $category = get_term_by('slug', $m['category_slug'], 'category');
    ensure($category, 'Missing category: ' . $m['category_slug']);
    $matches = $wpdb->get_col($wpdb->prepare(
        "SELECT DISTINCT p.ID FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} pm
         ON pm.post_id=p.ID AND pm.meta_key=%s
         WHERE p.post_type NOT IN ('revision','nav_menu_item')
         AND (p.post_name IN (%s,%s) OR (p.post_type='post' AND p.post_title=%s) OR pm.meta_value=%s)",
        OWNER, $slug, $slug . '__trashed', $m['title'], $slug
    ));
    ensure(!$wpdb->last_error && count($matches) <= 1, 'Conflicting slug or title: ' . $slug);
    $id = (int) ($matches[0] ?? 0);
    $meta = [
        OWNER => $slug,
        '_vpn_blog_evidence_20261127' => '1',
        'rank_math_title' => $m['seo_title'],
        'rank_math_description' => $m['meta_description'],
        'rank_math_focus_keyword' => $m['focus_keyword'],
    ];
    $template = require CONTENT . $slug . '.php';
    $body = str_replace("\r\n", "\n", trim($template));
    $tokens = ['{{site}}' => home_url()];
    ensure(count($m['images']) === 5 && wp_image_editor_supports(['mime_type' => 'image/webp']), 'Check WebP support and images for ' . $slug);
    $hero = 0;
    foreach ($m['images'] as $image) {
        $file = $image['file'];
        $target = $uploads['basedir'] . '/' . MONTH . $file;
        ensure(is_file(BUNDLE . $file) && hash_file('sha256', BUNDLE . $file) === $image['sha256'], 'Missing or changed bundle: ' . $file);
        ensure(!file_exists($target) || hash_file('sha256', $target) === $image['sha256'], 'Upload conflict: ' . $file);
        $aid = media_id($file);
        if ($aid) {
            $a = get_post($aid);
            ensure($id && $a && $a->post_type === 'attachment' && $a->post_status === 'inherit'
                && (int) $a->post_parent === $id && $a->post_title === $image['title']
                && $a->post_excerpt === $image['caption'] && get_post_meta($aid, '_wp_attachment_image_alt', true) === $image['alt']
                && get_post_meta($aid, '_vpn_us_image_20261216', true) === $image['sha256'], 'Existing media differs: ' . $file);
        }
        if ($image['role'] === 'featured') {
            $hero = $aid;
        } else {
            $key = $image['key'];
            ensure(substr_count($body, '{{asset:' . $key . '}}') === 1 &&
                substr_count($body, '<!-- vpn-us-image:' . $key . ' -->') === 1, 'Check image slot: ' . $file);
            $tokens['{{asset:' . $key . '}}'] = $uploads['baseurl'] . '/' . MONTH . $file;
        }
    }
    $body = wp_kses_post(strtr($body, $tokens));
    ensure(strpos($body, '{{') === false && substr_count($body, '<figure') === 4 &&
        substr_count($body, '<!-- vpn-us-image:') === 4, 'Invalid figures: ' . $slug);
    $cat = (int) $category->term_id;
    $status = '';
    if ($id) {
        $p = get_post($id);
        ensure($p && $p->post_type === 'post' && $p->post_name === $slug &&
            in_array($p->post_status, ['draft','publish'], true) && $p->post_password === '' &&
            $p->post_title === $m['title'] && $p->post_excerpt === $m['excerpt'] && str_replace("\r\n", "\n", $p->post_content) === $body,
            'Existing or edited post protected: ' . $slug);
        foreach ($meta as $key => $value) {
            ensure(get_post_meta($id, $key, true) === $value, 'Protected metadata: ' . $slug . ' ' . $key);
        }
        ensure(wp_get_post_categories($id) === [$cat] && wp_get_post_tags($id) === []
            && !get_post_meta($id, 'rank_math_canonical_url', true), 'Check taxonomy or canonical: ' . $slug);
        ensure(!get_post_thumbnail_id($id) || get_post_thumbnail_id($id) === $hero, 'Different featured image: ' . $slug);
        ensure(!in_array('noindex', (array) get_post_meta($id, 'rank_math_robots', true), true),
            'Check indexing settings: ' . $slug);
        ensure(current_user_can('edit_post', $id) &&
            wp_unique_post_slug($slug, $id, 'publish', 'post', 0) === $slug, 'Check permission or slug: ' . $slug);
        $status = $p->post_status;
        if ($status === 'draft') {
            ensure(!wp_check_post_lock($id), 'Editing in progress: ' . $slug);
        }
    }
    return compact('m','id','meta','cat','body','hero','status');
}

function install(array $plan, array $uploads): void {
    $m = $plan['m'];
    $id = $plan['id'];
    if (!$id) {
        $id = wp_insert_post(wp_slash([
            'post_type' => 'post', 'post_status' => 'draft', 'post_name' => $m['slug'],
            'post_title' => $m['title'], 'post_content' => $plan['body'], 'post_excerpt' => $m['excerpt'],
            'post_category' => [$plan['cat']], 'meta_input' => $plan['meta'],
        ]), true);
        ensure($id, 'Draft creation failed: ' . $m['slug']);
    }
    foreach ($m['images'] as $image) {
        $file = $image['file'];
        $target = $uploads['basedir'] . '/' . MONTH . $file;
        if (!file_exists($target)) {
            ensure(wp_mkdir_p(dirname($target)), 'Cannot create upload directory');
            $out = fopen($target, 'xb');
            ensure($out, 'Cannot create upload: ' . $file);
            try {
                ensure(fwrite($out, file_get_contents(BUNDLE . $file)) === filesize(BUNDLE . $file), 'Incomplete upload: ' . $file);
            } finally {
                fclose($out);
            }
        }
        ensure(hash_file('sha256', $target) === $image['sha256'], 'Check file: ' . $file);
        $aid = media_id($file);
        if (!$aid) {
            $aid = wp_insert_attachment(wp_slash([
                'post_mime_type' => 'image/webp', 'post_status' => 'inherit',
                'post_title' => $image['title'], 'post_excerpt' => $image['caption'],
                'meta_input' => [
                    '_wp_attachment_image_alt' => $image['alt'],
                    '_vpn_us_image_20261216' => $image['sha256'],
                ],
            ]), $target, $id, true);
            ensure($aid, 'Cannot register: ' . $file);
        }
        $data = wp_get_attachment_metadata($aid);
        if (empty($data['sizes'])) {
            wp_update_attachment_metadata($aid, wp_generate_attachment_metadata($aid, $target));
        }
        if ($image['role'] === 'featured' && !get_post_thumbnail_id($id)) {
            ensure(set_post_thumbnail($id, $aid), 'Featured image: ' . $file);
        }
    }
}

function sync(): array {
    $guides = require CONTENT . 'manifest.php';
    ensure(is_array($guides) && count(array_unique(array_column($guides, 'slug'))) === 5 && count($guides) === 5, 'Check guide manifest');
    $published = get_option(PUBLISHED, []);
    ensure(is_array($published), 'Check publication history');
    // Later editorial changes (including unpublishing or deleting) must survive health checks.
    if (!array_diff(array_column($guides, 'slug'), array_keys($published))) {
        if (get_option(OPTION) !== VERSION) {
            update_option(OPTION, VERSION, false);
        }
        return [];
    }
    $uploads = wp_upload_dir();
    ensure(empty($uploads['error']), 'Uploads unavailable');
    require_once ABSPATH . 'wp-admin/includes/post.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    // Check the entire batch before any writes, including on an interrupted import.
    $plans = [];
    foreach ($guides as $m) {
        $plan = prepare($m, $uploads);
        $slug = $m['slug'];
        if (isset($published[$slug])) {
            ensure($plan['id'] === $published[$slug] && get_post_status($plan['id']) === 'publish',
                'Previously published post changed: ' . $slug);
        }
        $plans[] = $plan;
    }
    $ready = [];
    foreach ($plans as $plan) {
        $m = $plan['m'];
        // Recheck after thumbnail generation for earlier guides, which can take time.
        $current = prepare($m, $uploads);
        ensure($current['id'] === $plan['id'] && $current['status'] === $plan['status'],
            'Post changed during import: ' . $m['slug']);
        if (!$current['id'] || get_post_status($current['id']) === 'draft') {
            install($current, $uploads);
        }
        $check = prepare($m, $uploads);
        $id = $check['id'];
        ensure($id && $check['hero'] && get_post_thumbnail_id($id) === $check['hero'], 'Missing featured image: ' . $m['slug']);
        [$pattern, $name] = get_sample_permalink($id);
        ensure(str_replace('%postname%', $name, $pattern) === home_url('/' . $m['slug'] . '/'),
            'Unexpected permalink: ' . $m['slug']);
        foreach ($m['images'] as $image) {
            $aid = media_id($image['file']);
            $data = $aid ? wp_get_attachment_metadata($aid) : [];
            ensure($aid && !empty($data['sizes']) && is_file(get_attached_file($aid)), 'Check thumbnail generation: ' . $image['file']);
        }
        $ready[] = $check;
    }

    // No draft becomes public until all five guides and all 25 images have passed validation.
    $messages = [];
    foreach ($ready as $check) {
        $m = $check['m'];
        $slug = $m['slug'];
        $id = $check['id'];
        clean_post_cache($id);
        $current = prepare($m, $uploads);
        ensure($current['id'] === $id && $current['status'] === $check['status']
            && get_post_thumbnail_id($id) === $check['hero'], 'Recheck draft: ' . $slug);
        if (get_post_status($id) === 'draft') {
            ensure(!isset($published[$slug]), 'Already released: ' . $slug);
            ensure(wp_update_post(['ID' => $id, 'post_status' => 'publish'], true), 'Publication failed: ' . $slug);
        }
        $verified = prepare($m, $uploads);
        ensure($verified['id'] === $id && get_post_status($id) === 'publish'
            && get_post_thumbnail_id($id) === $check['hero'] && get_permalink($id) === home_url('/' . $slug . '/'),
            'Check public status or permalink: ' . $slug);
        $published[$slug] = $id;
        update_option(PUBLISHED, $published, false);
        ensure(get_option(PUBLISHED) === $published, 'Cannot record publication: ' . $slug);
        $messages[] = sprintf('#%d %s (%s), featured #%d, 4 figures, %s, 0 tags, Rank Math OK',
            $id, $m['slug'], get_post_status($id), $check['hero'], $m['category_slug']);
    }
    update_option(OPTION, VERSION, false);
    return $messages;
}

add_action('admin_init', static function () {
    if (!is_admin() || !current_user_can('manage_options') || !current_user_can('publish_posts')
        || wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }
    global $wpdb;
    $lock = 'vpn_guides_' . md5(DB_NAME . $wpdb->prefix);
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock))) {
        add_action('admin_notices', static function () {
            echo '<div class="notice notice-warning"><p>VPN US guides: import busy or database lock unavailable. Check again when the other request finishes.</p></div>';
        });
        return;
    }
    try {
        $messages = sync();
        $type = 'success';
    } catch (\Throwable $e) {
        delete_option(OPTION);
        $messages = [$e->getMessage()];
        $type = 'warning';
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    }
    if ($messages) {
        add_action('admin_notices', static function () use ($messages, $type) {
            echo '<div class="notice notice-' . esc_attr($type) . '"><p><strong>VPN US guides</strong><br>'
                . implode('<br>', array_map('esc_html', $messages)) . '</p></div>';
        });
    }
}, 25);
