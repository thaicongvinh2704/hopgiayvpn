<?php
/**
 * Plugin Name: VPN Paper Box public resource directory
 * Description: Builds a static llms.txt from reviewed links and recent public WordPress content.
 */
namespace VPN\LlmsDirectory;

defined('ABSPATH') || exit;

const SITE = 'https://hopgiayvpn.com';
const SELECTION = __DIR__ . '/vpn-llms-directory/selection.php';
const RECENT_LIMIT = 4;
const MAX_BYTES = 12288;
const OUTPUT = ABSPATH . 'llms.txt';

/** Only allow canonical URLs on this site. Local preview links point to the public domain. */
function public_url($url): string {
    if (!is_string($url)) {
        return '';
    }
    foreach ([untrailingslashit(home_url()), SITE] as $base) {
        if (str_starts_with($url, $base . '/')) {
            $path = substr($url, strlen($base));
            return preg_match('~^/(?:[a-z0-9-]+/)*(?:[a-z_]+-sitemap\.xml|sitemap_index\.xml)?$~D', $path)
                ? SITE . $path : '';
        }
    }
    return '';
}

function self_canonical(string $url, $canonical): bool {
    return $url !== '' && (!$canonical || untrailingslashit($url) === untrailingslashit(public_url(trailingslashit($canonical))));
}

/** Includes pinned content. Editorial selections must still respect publication and visibility changes. */
function post_url(\WP_Post $post): string {
    if ($post->post_status !== 'publish' || $post->post_password !== '' || !is_post_publicly_viewable($post)) {
        return '';
    }
    $id = $post->ID;
    if (in_array('noindex', (array) get_post_meta($id, 'rank_math_robots', true), true)
        || !\RankMath\Helper::is_post_indexable($id)) {
        return '';
    }
    if ($post->post_type === 'product') {
        $visibility = get_the_terms($post, 'product_visibility');
        if (is_wp_error($visibility) || array_intersect(
            ['exclude-from-search', 'exclude-from-catalog'], wp_list_pluck($visibility ?: [], 'slug')
        )) {
            return '';
        }
    }
    $url = public_url(get_permalink($post));
    return self_canonical($url, get_post_meta($id, 'rank_math_canonical_url', true)) ? $url : '';
}

/** Prime content, metadata and terms in batches instead of a query per selected URL. */
function load_selection(array $selection): array {
    $slugs = $objects = [];
    foreach ($selection as $types) {
        foreach ($types as $type => $rows) {
            foreach ($rows as $slug => $_) {
                $slugs[$type][] = $slug;
            }
        }
    }
    foreach (['page', 'post', 'product'] as $type) {
        $posts = get_posts([
            'post_type' => $type, 'post_status' => 'publish', 'has_password' => false,
            'post_name__in' => $slugs[$type], 'numberposts' => -1,
        ]);
        foreach ($posts as $post) {
            $objects[$type][$post->post_name] = $post;
        }
    }
    $terms = get_terms(['taxonomy' => 'product_cat', 'slug' => $slugs['product_cat'], 'hide_empty' => false]);
    if (is_wp_error($terms)) {
        throw new \RuntimeException('Unable to read product categories');
    }
    foreach ($terms as $term) {
        $objects['product_cat'][$term->slug] = $term;
    }
    return $objects;
}

function selected_url(string $type, string $slug, array $objects): string {
    if ($type === 'sitemap') {
        return public_url(home_url('/' . $slug));
    }
    if ($type === 'product_cat') {
        $term = $objects[$type][$slug] ?? null;
        if (!$term || !$term->count || !\RankMath\Helper::is_term_indexable($term)
            || in_array($term->term_id, wp_parse_id_list(\RankMath\Helper::get_settings('sitemap.exclude_terms')), true)) {
            return '';
        }
        $url = public_url(get_term_link($term));
        return self_canonical($url, get_term_meta($term->term_id, 'rank_math_canonical_url', true)) ? $url : '';
    }
    $post = $type === 'landing' ? get_page_by_path($slug, OBJECT, ['page']) : ($objects[$type][$slug] ?? null);
    if ($type === 'landing' && !$post) {
        // The paper bag and pizza landing pages are supplied by the theme.
        [$callback, $template] = $slug === 'custom-paper-bags-manufacturer'
            ? ['custom_box_custom_paper_bags_url', 'page-custom-paper-bags-manufacturer.php']
            : ['custom_box_pizza_boxes_manufacturer_url', 'page-pizza-boxes-manufacturer.php'];
        return function_exists($callback) && is_readable(get_template_directory() . '/' . $template)
            && $callback() === home_url("/$slug/") ? SITE . "/$slug/" : '';
    }
    $url = $post ? post_url($post) : '';
    return $url && $type === 'page' && $slug === 'contact' ? $url . '#quote' : $url;
}

function recent_title(\WP_Post $post): string {
    // Never copy author-supplied Markdown, HTML, line breaks or arbitrary links into the directory.
    $title = html_entity_decode(wp_strip_all_tags($post->post_title), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $title = trim(preg_replace('/[\p{C}\s]+/u', ' ', $title) ?? '');
    if (strlen($title) < 8 || strlen($title) > 140 || strpbrk($title, "[]<>\\") !== false
        || preg_match('~https?://|\b(?:test|draft|placeholder|lorem ipsum)\b~i', $title)) {
        return '';
    }
    return $title;
}

function recent_links(string $type, array &$seen, array $pinned): array {
    $products = $type === 'product';
    $posts = get_posts([
        'post_type' => $type, 'post_status' => 'publish', 'has_password' => false,
        'numberposts' => 40, 'orderby' => ['date' => 'DESC', 'ID' => 'DESC'],
    ]);
    $links = [];
    foreach ($posts as $post) {
        if (isset($pinned[$post->post_name])) {
            continue;
        }
        // The local database contains previews not in the public product sitemap.
        if ($products && wp_get_environment_type() === 'local' && in_array($post->post_name, [
            'custom-nesting-gift-box-set', 'custom-fold-flat-pizza-delivery-box-full-color-print',
            'custom-paper-shopping-bag-with-handles',
        ], true)) {
            continue;
        }
        $title = recent_title($post);
        $url = post_url($post);
        if (!$title || !$url || isset($seen[$url]) || !has_post_thumbnail($post)) {
            continue;
        }
        $terms = get_the_terms($post, $products ? 'product_cat' : 'category');
        if (!$terms || is_wp_error($terms)) {
            continue;
        }
        $topic = $products ? '/(?:box|carton|packaging|bag|mailer|tube)/' : '/(?:packaging|printing|supplier-resources)/';
        if (!preg_grep($topic, wp_list_pluck($terms, 'slug'))) {
            continue;
        }
        $body = wp_strip_all_tags(strip_shortcodes($post->post_content));
        if (str_word_count($body) < ($products ? 100 : 300)) {
            continue;
        }
        $links[] = "- [$title]($url)";
        $seen[$url] = true;
        if (count($links) === RECENT_LIMIT) {
            break;
        }
    }
    return $links;
}

function render(): string {
    if (!is_callable(['RankMath\Helper', 'is_post_indexable']) || !taxonomy_exists('product_cat')
        || !taxonomy_exists('product_visibility') || !post_type_exists('product')) {
        throw new \RuntimeException('Rank Math or WooCommerce unavailable');
    }
    $sections = $pinned = $seen = [];
    $selection = require SELECTION;
    $objects = load_selection($selection);
    foreach ($selection as $section => $types) {
        foreach ($types as $type => $links) {
            foreach ($links as $slug => $text) {
                $pinned[$type][$slug] = true;
                $url = selected_url($type, $slug, $objects);
                $key = explode('#', $url)[0];
                if (!$url || isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                [$label, $summary] = array_pad(explode('|', $text, 2), 2, '');
                $sections[$section][] = "- [$label]($url)" . ($summary ? ": $summary" : '');
            }
        }
    }
    $optional = $sections['Optional'] ?? [];
    unset($sections['Optional']);
    $sections['Recent product examples'] = recent_links('product', $seen, $pinned['product']);
    $sections['Recent buyer guides'] = recent_links('post', $seen, $pinned['post']);
    $sections['Optional'] = $optional;
    $doc = "# VPN Paper Box\n\n> VPN Paper Box manufactures custom paper boxes, paper tubes and printed paper bags in Ho Chi Minh City, Vietnam for brands and wholesale buyers.\n";
    foreach ($sections as $heading => $links) {
        if ($links) {
            $doc .= "\n## $heading\n\n" . implode("\n", $links) . "\n";
        }
    }
    if (strlen($doc) > MAX_BYTES || count($seen) > 65 || count($seen) < 10) {
        throw new \RuntimeException('Unexpected directory size');
    }
    return $doc;
}

/** Serialize concurrent publishers. The web server always sees a complete file. */
function rebuild(): void {
    $lock = fopen(get_temp_dir() . 'vpn-llms-' . md5(ABSPATH) . '.lock', 'c');
    $tmp = null;
    try {
        if (!$lock || !flock($lock, LOCK_EX)) {
            throw new \RuntimeException('Unable to lock llms.txt');
        }
        $doc = render();
        if (is_file(OUTPUT) && filemtime(OUTPUT) >= max(filemtime(SELECTION), filemtime(__FILE__))
            && file_get_contents(OUTPUT) === $doc) {
            return;
        }
        $tmp = tempnam(ABSPATH, 'vpn-llms-');
        if (!$tmp || realpath(dirname($tmp)) !== realpath(ABSPATH)
            || file_put_contents($tmp, $doc) !== strlen($doc)
            || !chmod($tmp, 0644) || !rename($tmp, OUTPUT)) {
            throw new \RuntimeException('Unable to replace llms.txt in the site root');
        }
        $tmp = null;
    } finally {
        if ($tmp && is_file($tmp)) {
            unlink($tmp);
        }
        if ($lock) {
            fclose($lock);
        }
    }
    do_action('litespeed_purge_url', home_url('/llms.txt'));
}

function refresh(): void {
    if (wp_get_environment_type() !== 'local' && (!get_option('blog_public') || untrailingslashit(home_url()) !== SITE)) {
        return;
    }
    try {
        rebuild();
    } catch (\Throwable $error) {
        error_log('VPN llms.txt refresh failed: ' . $error->getMessage());
    }
}

/** Coalesce WooCommerce/REST saves and bulk edits, after all metadata and terms settle. */
function queue_refresh(): void {
    add_action('shutdown', __NAMESPACE__ . '\refresh', 90, 0);
}

function changed_post($id, $post): void {
    if ($post instanceof \WP_Post && in_array($post->post_type, ['post', 'product', 'page'], true)
        && $post->post_status !== 'auto-draft' && !wp_is_post_autosave($id)) {
        queue_refresh();
    }
}
add_action('save_post', __NAMESPACE__ . '\changed_post', 100, 2);
add_action('deleted_post', __NAMESPACE__ . '\changed_post', 10, 2);
foreach (['added', 'updated', 'deleted'] as $event) {
    foreach (['post', 'term'] as $object) {
        add_action("{$event}_{$object}_meta", static function ($meta_id, $id, $key) use ($object) {
            if (in_array($key, ['rank_math_robots', 'rank_math_canonical_url', '_thumbnail_id'], true)
                && ($object === 'term' || in_array(get_post_type($id), ['post', 'product', 'page'], true))) {
                queue_refresh();
            }
        }, 10, 3);
    }
}
add_action('set_object_terms', static function ($id, $terms, $tt_ids, $taxonomy) {
    if (in_array($taxonomy, ['category', 'product_cat', 'product_visibility'], true)) {
        queue_refresh();
    }
}, 10, 4);
add_action('deleted_term_relationships', static function ($id, $terms, $taxonomy) {
    if (in_array($taxonomy, ['category', 'product_cat', 'product_visibility'], true)) {
        queue_refresh();
    }
}, 10, 3);
foreach (['edited_product_cat', 'delete_product_cat', 'edited_category', 'delete_category',
          'update_option_rank-math-options-sitemap', 'update_option_rank-math-options-titles'] as $hook) {
    add_action($hook, __NAMESPACE__ . '\queue_refresh', 10, 0);
}
add_action('wp_loaded', static function () {
    if (!is_file(OUTPUT) || (is_admin() && filemtime(OUTPUT) < max(filemtime(SELECTION), filemtime(__FILE__)))) {
        queue_refresh();
    }
});
