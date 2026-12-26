<?php
/**
 * Plugin Name: VPN | Article link, image and punctuation repairs
 * Description: Repair legacy imports at render time without rewriting editor data.
 */

defined('ABSPATH') || exit;

add_filter('the_content', 'vpn_repair_imported_article_content', 8);

function vpn_repair_imported_article_content($content) {
    if (is_admin() || !is_singular('post') || get_the_ID() !== get_queried_object_id()) {
        return $content;
    }

    $slug = get_post_field('post_name', get_the_ID(), 'raw');
    if ('kraft-paper-bags-with-handles' === $slug) {
        // Twice-encoded Windows punctuation. Run before typography and the theme's TOC.
        $content = strtr($content, array(
            "Ã¢â‚¬â€\u{009D}" => '—',
            'Ã¢â‚¬â€œ' => '–',
            'Ã¢â‚¬Å“' => '“',
            "Ã¢â‚¬Â\u{009D}" => '”',
        ));
        // Keep old bookmarks working while the TOC uses the corrected heading.
        $legacy = 'what-gsm-changes-a%c2%a2a%c2%acae%c2%9d-and-what-it-does-not';
        if (false === strpos($content, $legacy)) {
            $content = preg_replace(
                '~(<h2\b[^>]*>\s*)(?=(?:<span\b[^>]*>\s*)?What GSM Changes — and What It Does Not)~u',
                '$1<span id="' . $legacy . '" aria-hidden="true"></span>',
                $content, 1
            ) ?? $content;
        }
        return $content;
    }

    if ('how-to-design-paper-packaging-cosmetic-products' === $slug) {
        $path = '/custom-packaging-boxes-manufacturer/';
        $urls = array(home_url($path), 'https://hopgiayvpn.com' . $path);
        foreach ($urls as $url) {
            $content = str_replace('href="' . $url . '?utm_source=chatgpt.com"', 'href="' . esc_url(home_url($path)) . '"', $content);
        }
        return $content;
    }

    if ('how-to-design-supplement-packaging-layout' === $slug) {
        $month = '2026/07/';
        $images = array(
            'supplement-carton-panel-map.webp' => array(),
            'supplement-facts-legibility-check.webp' => array(),
            'barcode-batch-expiry-layout-zone.webp' => array(),
            'supplement-packaging-artwork-qc.webp' => array(),
        );
    } elseif ('how-to-improve-paper-box-durability' === $slug) {
        $month = '2026/06/';
        $images = array(
            'paper-box-structure-strength-test.webp' => array('paper-box-structure-options-comparison.webp', 'Five paper box structures shown side by side'),
            'paper-box-inserts-for-product-protection.webp' => array('paper-box-inserts-shipping-protection.webp', 'A fitted insert holding a bottle in a paper box'),
            'paper-box-lamination-and-export-packing.webp' => array('paper-box-export-packing-final-qc.webp', 'Paper boxes packed in a shipping carton with calipers for inspection'),
        );
    } else {
        return $content;
    }

    $prefix = 'http://localhost/website-backup/wp-content/uploads/' . $month;
    $base = trailingslashit(wp_get_upload_dir()['baseurl']) . $month;
    $tags = new WP_HTML_Tag_Processor($content);
    while ($tags->next_tag('IMG')) {
        $src = (string) $tags->get_attribute('src');
        $file = basename($src);
        if (!isset($images[$file]) || $src !== $prefix . $file) {
            continue;
        }
        $replacement = $images[$file];
        $tags->set_attribute('src', $base . ($replacement[0] ?? $file));
        if ($replacement) {
            $tags->set_attribute('alt', $replacement[1]);
        }
    }
    return $tags->get_updated_html();
}
