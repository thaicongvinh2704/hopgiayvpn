<?php
/**
 * Plugin Name: VPN Template Sitemap Last Modified Dates
 * Description: Reflect published template content revisions in the Rank Math sitemap.
 */

defined('ABSPATH') || exit;

function vpn_sitemap_template_revisions(): array {
    // Template changes do not update the WordPress post or term modification date.
    // Bump a date only when the public content on that URL changes significantly.
    $dates = array(
        '/' => '2026-12-07',
        '/catalog/' => '2026-12-07',
        '/custom-packaging-boxes-manufacturer/' => '2026-12-07',
    );

    // f914002e and 63dbaf84 updated these category buying and sampling guides.
    foreach (array(
        'bakery-packaging-boxes', 'candle-packaging-boxes', 'chocolate-gift-boxes',
        'cosmetic-paper-boxes', 'drawer-boxes', 'folding-carton-boxes', 'gift-paper-boxes',
        'jewelry-paper-boxes', 'magnetic-closure-boxes', 'perfume-packaging-boxes',
        'rigid-boxes', 'wine-premium-drink-packaging',
    ) as $slug) {
        $dates['/products/' . $slug . '/'] = '2026-12-07';
    }

    // 4620feeb, e3ea25ce and d53bc7ec changed the category content on December 4.
    foreach (array('pizza-boxes', 'corrugated-mailer-boxes', 'paper-bags-with-logo') as $slug) {
        $dates['/products/' . $slug . '/'] = '2026-12-04';
    }

    $urls = array();
    foreach ($dates as $path => $date) {
        $urls[home_url($path)] = $date;
    }

    return $urls;
}

function vpn_sitemap_apply_template_revision(array $entry, string $date_field, array $revisions): array {
    $published = $revisions[$entry['loc'] ?? ''] ?? '';
    if (!$published) {
        return $entry;
    }

    // Keep a precise WordPress date on the same day, or a newer editorial change.
    $stored = empty($entry[$date_field]) ? false : strtotime((string) $entry[$date_field] . ' UTC');
    if (false === $stored || gmdate('Y-m-d', $stored) < $published) {
        $entry[$date_field] = $published;
    }

    return $entry;
}

add_filter('rank_math/sitemap/entry', static function ($entry) {
    if (!is_array($entry)) {
        return $entry;
    }

    static $revisions;
    $revisions ??= vpn_sitemap_template_revisions();
    return vpn_sitemap_apply_template_revision($entry, 'mod', $revisions);
}, 90);

add_filter('rank_math/sitemap/index/entry', static function ($entry) {
    if (!is_array($entry)) {
        return $entry;
    }

    $revisions = array(
        home_url('/page-sitemap.xml') => '2026-12-07',
        home_url('/product_cat-sitemap.xml') => '2026-12-07',
    );
    return vpn_sitemap_apply_template_revision($entry, 'lastmod', $revisions);
}, 90);

add_action('wp_loaded', static function (): void {
    $revision = '2026-12-07.1';
    if (get_option('vpn_template_sitemap_lastmod_revision') === $revision
        || !get_option('blog_public') || !class_exists('RankMath\Sitemap\Cache')) {
        return;
    }

    try {
        foreach (array('1', 'page', 'product_cat') as $type) {
            \RankMath\Sitemap\Cache::invalidate_storage($type);
        }

        foreach (array('sitemap_index.xml', 'page-sitemap.xml', 'product_cat-sitemap.xml') as $sitemap) {
            do_action('litespeed_purge_url', home_url('/' . $sitemap));
        }

        update_option('vpn_template_sitemap_lastmod_revision', $revision, false);
    } catch (Throwable $error) {
        error_log('VPN template sitemap cache refresh failed; retrying on the next request.');
    }
}, 96);
