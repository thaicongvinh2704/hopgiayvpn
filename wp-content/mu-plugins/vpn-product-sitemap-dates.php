<?php
/**
 * Plugin Name: VPN Product Copy Sitemap Dates
 * Description: Reflect significant Vietnam product copy revisions in existing Rank Math XML entries.
 */
namespace VPN\ProductSitemap;

use RankMath\Sitemap\Cache;
use function VPN\ProductCopy\December26\profiles;

defined('ABSPATH') || exit;

const HISTORY = 'vpn_product_sitemap_history';
const VERSION = 'vpn_product_sitemap_source';

// Public rollout dates, not checkout times. The local database has different post IDs.
function rollout_dates(): array {
    return array_replace(
        array_fill_keys([
            228, 229, 231, 233, 236, 249, 254, 255, 257, 295, 386, 401, 416, 431, 603,
            757, 762, 780, 782, 794, 835, 840, 865, 881, 1025, 1169, 1170, 1235, 1291, 1412,
            1474, 1475, 1480, 5557, 5661, 5873, 5897, 5952, 5972, 6000, 7082, 7083, 7091, 7097, 7098,
            7100, 7101, 7385, 7389, 7393, 7982, 7996, 8074, 8095, 8102, 8142, 8143, 8144, 8447, 8610,
            8617, 8701, 8784,
        ], '2026-12-26'),
        array_fill_keys([
            230, 244, 247, 256, 323, 340, 346, 351, 391, 397, 739, 744, 767, 773, 775,
            778, 779, 781, 815, 821, 876, 944, 1023, 1024, 1027, 1215, 1220, 1230, 1240, 1281,
            1286, 1413, 1420, 1473, 1476, 1477, 1478, 1479, 1481, 5685, 5779, 5824, 7084, 7085, 7086,
            7093, 7095, 7096, 7187, 7192, 7204, 7291, 7390, 7396, 7690, 7704, 7711, 7718, 7975, 7989,
            8003, 8010, 8024, 8039, 8053, 8140, 8141, 8207, 8228, 8243, 8246, 8247, 8293, 8294, 8296,
            8297, 8368, 8370, 8371, 8444, 8523, 8596, 8603, 8624,
        ], '2026-12-28'),
        array_fill_keys([
            232, 234, 235, 237, 238, 240, 241, 242, 243, 245, 246, 248, 250, 252, 325,
            328, 334, 357, 367, 373, 405, 422, 426, 725, 738, 752, 769, 770, 771, 774,
            776, 777, 783, 793, 802, 807, 860, 869, 872, 939, 949, 956, 981, 1026, 1168,
            1225, 1245, 1276, 1414, 1415, 1416, 1417, 1418, 1419, 1421, 1482, 5581, 5609, 5635, 5709,
            5735, 5757, 5803, 5849, 5924, 6024, 7081, 7087, 7088, 7089, 7090, 7092, 7094, 7099, 7181,
            7199, 7209, 7377, 7378, 7379, 7380, 7381, 7382, 7383, 7384, 7386, 7387, 7388, 7391, 7392,
            7394, 7395, 7666, 7683, 7697, 7725, 7774, 7782, 7790, 7798, 7814, 7822, 7830, 7846, 7853,
            7860, 7867, 7968, 8017, 8031, 8046, 8060, 8067, 8081, 8088, 8214, 8221, 8235, 8244, 8245,
            8295, 8369, 8372, 8445, 8446, 8448, 8479, 8502, 8509, 8516, 8689, 8695, 8707, 8713, 8791,
        ], '2026-12-29'),
    );
}

/** Compare published fields only. Source formatting, matching rules and row order are not edits. */
function revisions(array $profiles, array $previous, string $published): array {
    $initial = $previous ? [] : rollout_dates();
    $next = [];
    foreach ($profiles as $slug => $copy) {
        $id = $copy['id'];
        $hash = hash('sha256', serialize([
            $id, $copy['title'], $copy['meta'], $copy['intro'], $copy['heading'],
            $copy['check'], !empty($copy['use_display_name']),
        ]));
        $old = $previous[$slug] ?? null;
        $date = ($old && $old['hash'] === $hash) ? $old['date'] : ($initial[$id] ?? $published);
        $next[$slug] = ['id' => $id, 'hash' => $hash, 'date' => $date];
    }
    ksort($next);
    return $next;
}

// Rank Math may serve its stored XML before running any entry filters. Refresh only
// the two affected maps on deployment. Never use the file timestamp as a page date.
add_action('wp_loaded', static function (): void {
    if (!function_exists('VPN\ProductCopy\December26\profiles') || !get_option('blog_public')) {
        return;
    }
    $file = __DIR__ . '/vpn-product-vietnam-20261226.php';
    $source = '1:' . filemtime($file) . ':' . filesize($file);
    $known = get_option(VERSION);
    // A checkout can preserve size and timestamps. Recheck the actual copy on XML requests.
    $xml = preg_match('~/(?:product-sitemap[0-9]*|sitemap_index)\.xml(?:\?|$)~', $_SERVER['REQUEST_URI'] ?? '');
    if (($known === $source && !$xml) || !class_exists(Cache::class)) {
        return;
    }

    try {
        $old = (array) get_option(HISTORY, []);
        $next = revisions(profiles(), $old, gmdate('Y-m-d H:i:s'));
        if (!$next) {
            return;
        }
        if ($old !== $next) {
            // Leave a retry marker until both caches have been refreshed.
            update_option(VERSION, 'pending', true);
            if (!update_option(HISTORY, $next, false) && get_option(HISTORY) !== $next) {
                return;
            }
        }
        if ($old !== $next || $known === 'pending') {
            Cache::invalidate_storage('product');
            Cache::invalidate_storage('1');
            foreach (['product-sitemap.xml', 'sitemap_index.xml'] as $map) {
                do_action('litespeed_purge_url', home_url('/' . $map));
            }
        }
        if ($known !== $source || $old !== $next) {
            update_option(VERSION, $source, true);
        }
    } catch (\Throwable $error) {
        error_log('VPN product sitemap refresh failed. Retry on the next request.');
    }
}, 97);

function history(): array {
    static $rows;
    return $rows ??= (array) get_option(HISTORY, []);
}

// Rank Math supplies UTC values. Preserve a more recent or more precise WordPress edit.
function advance(array $entry, string $field, string $date): array {
    if (empty($entry[$field]) || strtotime($entry[$field]) < strtotime($date)) {
        $entry[$field] = $date;
    }
    return $entry;
}

add_filter('rank_math/sitemap/entry', static function ($entry, $type = null, $post = null) {
    if (!is_array($entry) || $type !== 'post' || ($post->post_type ?? '') !== 'product'
        || empty($entry['loc']) || empty($post->post_name)) {
        return $entry;
    }
    $row = history()[$post->post_name] ?? null;
    if (!$row || (wp_get_environment_type() !== 'local' && (int) ($post->ID ?? 0) !== $row['id'])
        || $entry['loc'] !== home_url('/product/' . $post->post_name . '/')) {
        return $entry;
    }
    return advance($entry, 'mod', $row['date']);
}, 95, 3);

add_filter('rank_math/sitemap/index/entry', static function ($entry) {
    if (!is_array($entry) || ($entry['loc'] ?? '') !== home_url('/product-sitemap.xml')) {
        return $entry;
    }
    $dates = array_column(history(), 'date');
    return $dates ? advance($entry, 'lastmod', max($dates)) : $entry;
}, 95);
