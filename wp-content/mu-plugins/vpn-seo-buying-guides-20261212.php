<?php
/**
 * Plugin Name: VPN Packaging Buying Guides
 * Description: Adds product, category and buyer guidance for the December 8–12 SEO release.
 */

defined('ABSPATH') || exit;

function vpn_seo_1212_apparel_catalog_url(): string {
    $apparel = get_page_by_path('private-label-folding-gift-box-sets', OBJECT, array('product'));
    if ($apparel && $apparel->post_status === 'publish' && !post_password_required($apparel)) {
        return get_permalink($apparel);
    }

    return home_url('/products/folding-carton-boxes/');
}

add_action('template_redirect', static function () {
    if (is_404() || is_paged() || is_feed() || is_embed() || (is_singular() && post_password_required())) {
        return;
    }

    $directory = __DIR__ . '/vpn-seo-buying-guides-20261212/';
    $products = array(
        'custom-six-donut-boxes' => array('template' => 'donut-box-vs-open-tray.php'),
        'custom-cupcake-boxes-with-inserts' => array('template' => 'duplex-cupcake-sample.php'),
        'custom-t-shirt-packaging-box' => array(
            'template' => 'tshirt-order.php',
            'title' => 'Custom T-Shirt Packaging Boxes from Vietnam | VPN',
            'description' => 'Order custom T-shirt packaging cartons from Vietnam. Send folded garment size, artwork and quantity per SKU for a quote on packing-line supply.',
        ),
        'custom-folding-carton-perfume-box' => array(
            'template' => 'perfume-rfq.php',
            'anchor' => 'quote-form-panel',
        ),
        'rectangular-flatbread-pizza-box' => array(
            'template' => 'flatbread-rfq.php',
            'title' => 'Custom Rectangular Flatbread Pizza Boxes | VPN Packaging',
            'description' => 'Request a bulk quote for custom rectangular flatbread pizza boxes. Share inside dimensions, print versions, quantities per SKU and delivery case requirements.',
        ),
        'custom-pastry-box-with-clear-window' => array(
            'template' => 'window-pastry.php',
            'title' => 'Custom Pastry Boxes with Clear Windows | VPN Vietnam',
            'description' => 'Quote custom window pastry boxes from Vietnam by pastry size, topping clearance, insert layout, artwork version and quantity per SKU.',
        ),
        'white-printed-pizza-box' => array(
            'template' => 'white-pizza.php',
            'title' => 'Custom White Printed Pizza Boxes | VPN Vietnam',
            'description' => 'Source custom white printed pizza boxes from Vietnam. Request a quote by box size, board faces, lid artwork, print version and case pack.',
        ),
    );
    $articles = array(
        'bread-bags-with-window-buying-guide' => array(
            'template' => 'bread-bag-window-layout.php',
            'section' => 'bread-bag-window-layout',
            'before' => 'Approve a sample that staff can actually use',
        ),
        'how-to-choose-paper-box-structure-product' => array(
            'template' => 'carton-closures.php',
            'section' => 'folding-carton-closures',
            'before' => 'Buyer Checklist Before Requesting a Quote',
        ),
    );
    $categories = array(
        'custom-kraft-paper-bags' => 'kraft-order-matrix.php',
        'custom-bakery-bread-paper-bags' => 'bakery-bag-packout.php',
    );

    $object = get_queried_object();
    $slug = $object instanceof WP_Post ? $object->post_name : '';
    $product = is_singular('product') ? ($products[$slug] ?? null) : null;
    $article = is_singular('post') ? ($articles[$slug] ?? null) : null;
    $category_file = function_exists('is_product_category') && is_product_category() && $object instanceof WP_Term
        ? ($categories[$object->slug] ?? null)
        : null;
    $retail_content = is_singular(array('post', 'product')) && in_array($slug, array(
        'private-label-folding-gift-box-sets',
        'gift-box-multipack-case-pack-calculation',
    ), true);
    if (!$product && !$article && !$category_file && !$retail_content) {
        return;
    }

    add_action('wp_enqueue_scripts', static function () use ($directory) {
        wp_enqueue_style(
            'vpn-packaging-buying-guides-20261212',
            plugins_url('vpn-seo-buying-guides-20261212/guides.css', __FILE__),
            array(),
            (string) filemtime($directory . 'guides.css')
        );
    });

    if ($category_file) {
        add_action('get_template_part_template-parts/woocommerce/kraft-workshop', static function () use ($directory, $category_file) {
            require $directory . $category_file;
        });
        return;
    }

    if ($article) {
        add_filter('the_content', static function (string $content) use ($object, $article, $directory): string {
            if (!in_the_loop() || !is_main_query() || get_the_ID() !== $object->ID
                || str_contains($content, 'id="' . $article['section'] . '"')) {
                return $content;
            }

            ob_start();
            require $directory . $article['template'];
            $section = ob_get_clean();
            if (preg_match_all('~<h2\b[^>]*>.*?</h2>~is', $content, $matches, PREG_OFFSET_CAPTURE)) {
                foreach ($matches[0] as [$heading, $offset]) {
                    if (trim(wp_strip_all_tags($heading)) === $article['before']) {
                        return substr_replace($content, $section, $offset, 0);
                    }
                }
            }
            return $content . $section;
        }, 30);
        return;
    }

    if (!$product) {
        return;
    }
    if (isset($product['title'], $product['description'])) {
        foreach (array('pre_get_document_title', 'rank_math/frontend/title', 'rank_math/opengraph/facebook/title', 'rank_math/opengraph/twitter/title') as $hook) {
            add_filter($hook, static function () use ($product): string { return $product['title']; }, 99);
        }
        foreach (array('rank_math/frontend/description', 'rank_math/opengraph/facebook/description', 'rank_math/opengraph/twitter/description') as $hook) {
            add_filter($hook, static function () use ($product): string { return $product['description']; }, 99);
        }
    }

    add_filter('custom_box_product_quote_context', static function (array $context, int $product_id) use ($object, $product, $slug): array {
        if ($product_id !== $object->ID) {
            return $context;
        }

        $context['url'] = $context['sample_url'] = '#' . ($product['anchor'] ?? 'quote');
        $context['form_args'] += array(
            'quote_source' => $slug,
            'form_location' => 'product-detail',
            'current_page_url' => get_permalink($product_id),
        );
        if (isset($product['anchor'])) {
            $context['form_args']['form_panel_id'] = $product['anchor'];
        }
        return $context;
    }, 10, 2);
    add_action('get_template_part_template-parts/home/quote-form', static function () use ($directory, $product) {
        require $directory . $product['template'];
    });
}, 10);

require_once __DIR__ . '/vpn-seo-buying-guides-20261212/drafts.php';
