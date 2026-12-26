<?php
/**
 * Plugin Name: VPN Pizza and Folding Carton Buying Guides
 * Description: Adds format comparisons, a carton brief, and a logo proof checklist to existing pages.
 */

defined('ABSPATH') || exit;

add_action('template_redirect', static function () {
    if (is_404() || is_paged()) {
        return;
    }

    $post = is_singular('post') ? get_queried_object() : null;
    if ($post instanceof WP_Post && $post->post_name === 'large-pizza-box-dimensions') {
        add_filter('the_content', static function ($content) use ($post) {
            if (!in_the_loop() || !is_main_query() || get_the_ID() !== $post->ID
                || is_feed() || str_contains($content, '/custom-pizza-boxes-manufacturer/')) {
                return $content;
            }

            return $content . '<p>Ordering several sizes for a restaurant chain? See how our <a href="'
                . esc_url(home_url('/custom-pizza-boxes-manufacturer/'))
                . '">pizza box factory in Vietnam</a> quotes each size and print version for bulk production.</p>';
        }, 30);
        return;
    }

    $logo_guide = $post instanceof WP_Post && $post->post_name === 'custom-pizza-boxes-with-logo-guide';
    $guide_file = '';

    if (function_exists('is_product_category')) {
        if (is_product_category('pizza-boxes')) {
            $guide_file = 'pizza-format-comparison.php';
        } elseif (is_product_category('folding-carton-boxes')) {
            $guide_file = 'folding-carton-brief.php';
        }
    }

    if (!$logo_guide && $guide_file === '') {
        return;
    }

    $directory = __DIR__ . '/vpn-pizza-folding-buying-guides/';
    add_action('wp_enqueue_scripts', static function () use ($directory) {
        wp_enqueue_style(
            'vpn-pizza-folding-buying-guides',
            plugins_url('vpn-pizza-folding-buying-guides/review.css', __FILE__),
            array(),
            (string) filemtime($directory . 'review.css')
        );
    });

    if ($guide_file !== '') {
        $template = $guide_file === 'pizza-format-comparison.php' ? 'pizza-boxes-guide' : 'folding-cartons-vietnam-guide';
        add_action('get_template_part_template-parts/woocommerce/' . $template, static function () use ($directory, $guide_file) {
            require $directory . $guide_file;
        });
        return;
    }

    add_filter('the_content', static function ($content) use ($post) {
        if (!in_the_loop() || !is_main_query() || get_the_ID() !== $post->ID
            || str_contains($content, 'id="pizza-logo-proof-by-size"')) {
            return $content;
        }

        $source = get_template_directory() . '/inc/post-content/custom-pizza-boxes-with-logo-guide.html';
        $html = is_readable($source) ? file_get_contents($source) : '';
        if (!is_string($html) || !preg_match('~<section\b[^>]*\bid="pizza-logo-proof-by-size"[^>]*>.*?</section>~s', $html, $section)) {
            return $content;
        }

        // Insert the checklist immediately before the existing quotation instructions.
        if (preg_match('~<h2\b[^>]*>(?:(?!</h2>).)*?\bPart\s+7:\s*Freeze\b~is', $content, $marker, PREG_OFFSET_CAPTURE)) {
            return substr_replace($content, $section[0], $marker[0][1], 0);
        }

        return $content;
    }, 30);
});
