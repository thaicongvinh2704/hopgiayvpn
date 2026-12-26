<?php
/** Buying guidance and metadata for selected WooCommerce categories. */
defined('ABSPATH') || exit;

function vpn_category_buying_profile(string $slug = ''): array {
    static $profiles;
    if (null === $profiles) {
        $profiles = require __DIR__ . '/category-buying-profiles.php';
    }
    return $profiles[$slug] ?? array();
}

function vpn_current_category_buying_profile(): array {
    if (!is_tax('product_cat') || is_feed() || is_404()) {
        return array();
    }
    $term = get_queried_object();
    return $term instanceof WP_Term ? vpn_category_buying_profile($term->slug) : array();
}

function vpn_category_buying_page_number(): int {
    return max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
}

function vpn_category_buying_card_title(string $title): string {
    $title = wp_specialchars_decode($title, ENT_QUOTES);
    if (!preg_match('/\p{Lu}/u', $title) || preg_match('/\p{Ll}/u', $title)) {
        return $title;
    }
    $title = function_exists('mb_convert_case')
        ? mb_convert_case($title, MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($title), " -/");
    $title = preg_replace_callback('/\b(?:CMYK|EVA|FEFCO|FSC|PET|PVC|QR|SBS|USB|UV)\b/i', static fn($word) => strtoupper($word[0]), $title);
    return preg_replace_callback('/(?<= )\b(?:And|For|In|Of|The|With)\b/', static fn($word) => strtolower($word[0]), $title);
}

function vpn_category_buying_quote_url(string $slug): string {
    if ('drawer-boxes' === $slug) {
        return vpn_drawer_quote_url();
    }
    return add_query_arg('box_category', $slug, home_url('/custom-packaging-boxes-manufacturer/')) . '#factory-quote';
}

add_filter('posts_orderby', static function ($orderby, WP_Query $query) {
    $catalog = $query->get('vpn_category_catalog');
    if (!$catalog) {
        return $orderby;
    }
    global $wpdb;
    $parts = array();
    $priority = array_reverse(array_keys($catalog['priority']));
    $slots = implode(', ', array_fill(0, count($priority), '%s'));
    $parts[] = $wpdb->prepare("FIELD({$wpdb->posts}.post_name, {$slots}) DESC", $priority);
    foreach ($catalog['secondary_catalog_terms'] ?? array() as $term) {
        $parts[] = $wpdb->prepare("({$wpdb->posts}.post_name LIKE %s) ASC", '%' . $wpdb->esc_like($term) . '%');
    }
    $parts[] = $orderby ?: "{$wpdb->posts}.ID ASC";
    return implode(', ', $parts);
}, 20, 2);

function vpn_category_buying_meta($value, string $field) {
    $profile = vpn_current_category_buying_profile();
    if (!$profile) {
        return $value;
    }
    $value = $profile[$field];
    $page = vpn_category_buying_page_number();
    if ('title' === $field && $page > 1) {
        $position = strrpos($value, ' | ');
        $value = substr_replace($value, ' - Page ' . $page, $position, 0);
    }
    return $value;
}

foreach (array('pre_get_document_title', 'rank_math/frontend/title', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/twitter_title') as $hook) {
    add_filter($hook, static fn($value) => vpn_category_buying_meta($value, 'title'), 110);
}
foreach (array('rank_math/frontend/description', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description') as $hook) {
    add_filter($hook, static fn($value) => vpn_category_buying_meta($value, 'description'), 110);
}

function vpn_category_buying_faq_schema(array $profile, string $canonical): array {
    $url = $canonical . '#' . ($profile['faq_id'] ?? 'faq');
    return array(
        '@type' => 'FAQPage',
        '@id' => $url,
        'url' => $url,
        'inLanguage' => 'en-US',
        'mainEntity' => array_map(static function ($item) {
            return array(
                '@type' => 'Question',
                'name' => $item[0],
                'acceptedAnswer' => array('@type' => 'Answer', 'text' => $item[1]),
            );
        }, $profile['faq']),
    );
}

add_filter('rank_math/json_ld', static function ($entities) {
    $profile = vpn_current_category_buying_profile();
    if (!$profile || !is_array($entities)) {
        return $entities;
    }
    $canonical = get_term_link(get_queried_object());
    if (is_wp_error($canonical)) {
        return $entities;
    }
    $page = vpn_category_buying_page_number();
    foreach ($entities as $key => $entity) {
        $types = (array) ($entity['@type'] ?? array());
        if (in_array('FAQPage', $types, true)) {
            unset($entities[$key]);
        } elseif (array_intersect(array('CollectionPage', 'WebPage'), $types)) {
            $entities[$key]['name'] = $profile['heading'] . ($page > 1 ? ' - Page ' . $page : '');
            $entities[$key]['description'] = $profile['description'];
        }
    }
    if (1 === $page) {
        $entities['vpn-category-buying-faq'] = vpn_category_buying_faq_schema($profile, $canonical);
    }
    return $entities;
}, 250);

add_action('wp_enqueue_scripts', static function () {
    if (!vpn_current_category_buying_profile()) {
        return;
    }
    $css = '/assets/css/category-buying-guides.css';
    if (is_tax('product_cat', 'bakery-packaging-boxes')) {
        $bakery_css = '/assets/css/bakery-box-category.css';
        wp_enqueue_style('vpn-bakery-box-category', get_template_directory_uri() . $bakery_css, array('main-style'), (string) filemtime(get_template_directory() . $bakery_css));
    }
    wp_enqueue_style('vpn-category-buying-guides', get_template_directory_uri() . $css, array('main-style'), (string) filemtime(get_template_directory() . $css));
}, 45);
