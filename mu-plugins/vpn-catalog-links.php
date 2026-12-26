<?php
/**
 * Plugin Name: VPN – Packaging reference links
 * Description: Repair specific obsolete references in published copy without modifying stored content or redirecting draft URLs.
 */
namespace VPN\CatalogLinks;
defined('ABSPATH') || exit;

function repair_reference(string $html, string $slug): string {
    $bag = '/product/custom-paper-shopping-bag-with-handles/';
    switch ($slug) {
        case 'kraft-paper-bags-with-handles':
            $old = $bag;
            $target = '/custom-paper-bags-manufacturer/';
            break;
        case 'custom-luxury-paper-gift-bag-with-ribbon-handles':
        case 'custom-red-paper-shopping-bag':
            $old = $bag;
            $target = '/product/custom-white-paper-shopping-bag-with-brown-rope-handles/';
            break;
        case 'how-to-protect-bottles-in-paper-gift-packaging':
            $old = '/how-to-package-chocolate-gift-sets/';
            $target = '/products/chocolate-gift-boxes/';
            break;
        default:
            return $html;
    }
    if (strpos($html, $old) === false) {
        return $html;
    }
    $urls = ['https://hopgiayvpn.com' . $old, home_url($old), $old];
    $replacement = esc_url(home_url($target));
    foreach ($urls as $url) {
        if ($old === $bag) {
            $html = str_replace('href="' . $url . '"', 'href="' . $replacement . '"', $html);
        } else {
            $reference = '<a href="' . $url . '">how to package chocolate gift sets</a>';
            $category = '<a href="' . $replacement . '">chocolate gift boxes with trays and dividers</a>';
            $html = str_replace(
                ['our guide on ' . $reference, 'our article on ' . $reference],
                ['our ' . $category, 'that of our ' . $category],
                $html
            );
        }
    }
    return $html;
}

add_filter('the_content', static function ($html) {
    if (is_admin() || !is_singular(['post', 'product']) || get_the_ID() !== get_queried_object_id()) {
        return $html;
    }
    return repair_reference($html, (string) get_post_field('post_name', get_queried_object_id()));
}, 110);
