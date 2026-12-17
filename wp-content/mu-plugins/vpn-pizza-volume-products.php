<?php
/**
 * Plugin Name: VPN Pizza Box Volume Ordering
 * Description: Present project-based ordering on the six reviewed pizza products without modifying their WooCommerce records.
 */

defined('ABSPATH') || exit;

add_action('template_redirect', static function (): void {
    if (!is_singular('product') || is_preview() || is_embed() || is_feed()) {
        return;
    }
    $post = get_queried_object();
    if (!$post instanceof WP_Post || $post->post_status !== 'publish') {
        return;
    }

    // Match only the reviewed wording. Leave subsequent editorial changes untouched.
    $factory = esc_url(home_url('/custom-pizza-boxes-manufacturer/'));
    $copy = [
        'custom-pizza-packaging-box' => [
            "The general MOQ for VPN's pizza box range is 1,000 boxes." =>
                'VPN makes these boxes for high-volume orders and repeat deliveries. Send your forecast by size and artwork.',
        ],
        'kraft-pizza-delivery-box' => [
            '>request a custom pizza-box quotation</a></p>' =>
                '>Request a custom pizza box quote</a>.</p>',
            'Custom orders are accepted, with a listed minimum quantity of 1,000 boxes.' =>
                'For large delivery orders, share your expected usage per location and reorder schedule.',
            'The listed minimum order quantity for this project is 1,000 boxes.' =>
                'Before ordering in bulk, <a href="' . $factory . '#vpb-quality">check the lid closure and stacking on a delivery trial</a> with your own pizza and delivery bag.',
            'The project listing uses 1,000 boxes as the minimum order quantity.' =>
                'The minimum depends on your box size, board and print setup.',
        ],
        'personal-kraft-pizza-box' => [
            'producible specification. Use <a ' => 'producible specification. <a ',
            '>send an individual-pizza packaging brief</a> to share the brief and request a custom quotation.' =>
                '>Send your personal pizza box specifications</a> for a quote.',
            'The listed minimum order quantity is 1,000 boxes; the written quotation' =>
                'For bulk orders across several locations, share your expected usage by size. The written quotation',
            'The stated minimum order quantity is 1,000 boxes.' =>
                'Ordering personal boxes alongside larger sizes? Review the <a href="' . $factory . '#vpb-ordering">factory’s ordering and sample terms</a> and list each size separately.',
            'The project listing uses 1,000 boxes as the minimum.' =>
                'VPN quotes the minimum for the personal size after reviewing the dieline and print setup.',
        ],
        'rectangular-flatbread-pizza-box' => [
            'Send the brief through <a ' => '<a ',
            '>request a flatbread-box quotation</a> for a project quotation.' =>
                '>Request a quote for your flatbread boxes</a>.',
            'The listing MOQ is 1,000 boxes; a final quote' =>
                'For large or recurring orders, include the quantity per delivery. A final quote',
            'The listed minimum order quantity is 1,000 boxes.' =>
                'Use the <a href="' . $factory . '#vpb-specification">factory’s box specification guide</a> to confirm usable inside dimensions and which end should open.',
            'The product listing uses 1,000 boxes as the minimum.' =>
                'The minimum depends on the rectangular footprint, board and print layout.',
        ],
        'white-kraft-pizza-box' => [
            'each version is identified. Use <a ' => 'each version is identified. <a ',
            '>request a white-and-kraft pizza box quote</a> to request a project-specific quotation and confirm the proposed component list in writing.' =>
                '>Request a white and kraft pizza box quote</a> and confirm the components in writing.',
            'A minimum quantity of 1,000 boxes is listed; price and final scope' =>
                'For repeat orders, identify the approved white and kraft faces. Price and final scope',
            'The minimum order quantity listed for the project is 1,000 boxes.' =>
                'Before a large production run, <a href="' . $factory . '#vpb-quality">review the sample approval checks</a> and mark the white, kraft and printed faces on the drawing.',
            'The project listing uses 1,000 boxes as the minimum.' =>
                'VPN confirms the minimum after reviewing the board combination and print layout.',
        ],
        'white-printed-pizza-box' => [
            'Contact VPN through <a ' => '<a ',
            '>share artwork for a printed-box quotation</a> to prepare the project brief.' =>
                '>Share your artwork for a printed pizza box quote</a>.',
            'The listing MOQ is 1,000 boxes; the final quotation' =>
                'For large print runs, specify how many boxes need each logo version. The final quotation',
            'The minimum order quantity listed for this project is 1,000 boxes.' =>
                'Review <a href="' . $factory . '#vpb-ordering">sampling and production timing</a> before setting a launch date for multiple printed lid designs.',
            'The product listing uses 1,000 boxes as the minimum.' =>
                'The minimum depends on lid size, print coverage and the number of artwork versions.',
        ],
    ][$post->post_name] ?? null;
    if (!$copy) {
        return;
    }

    // The existing Contact page consumes this one-time product selection.
    // Keep the original #quote URLs and the published product name.
    add_filter('body_class', static fn($classes) => array_merge($classes, ['vpn-product-brief']));
    add_action('wp_enqueue_scripts', static function (): void {
        $script = 'vpn-product-buying-details/quote.js';
        wp_enqueue_script('vpn-product-brief', plugins_url($script, __FILE__), [], filemtime(__DIR__ . '/' . $script), true);
    }, 110);

    $id = $post->ID;
    $main_text = static function ($html) use ($id, $copy) {
        return is_main_query() && in_the_loop() && get_the_ID() === $id ? strtr($html, $copy) : $html;
    };
    // Before wptexturize changes quotes and apostrophes.
    add_filter('the_content', $main_text, 8);
    add_filter('woocommerce_short_description', $main_text, 8);

    add_filter('custom_box_product_specifications', static function ($rows, $product_id) use ($id) {
        if ((int) $product_id !== $id) {
            return $rows;
        }
        foreach ($rows as $key => $row) {
            if (($row['label'] ?? '') === 'Minimum Order Quantity (MOQ)' && in_array($row['value'] ?? '', [
                '1000 boxes',
                'Pizza box range reference: 1,000 boxes. Confirm the minimum per size and artwork in the quote.',
            ], true)) {
                $rows[$key]['label'] = 'Minimum order quantity (MOQ)';
                $rows[$key]['value'] = 'For high-volume orders, we confirm the minimum by size and artwork in your quote.';
            }
        }
        return $rows;
    }, 100, 2);

    // The product hero reads this field directly, independently of the specifications table.
    $bullets = get_post_meta($id, '_custom_box_product_hero_bullets', true);
    if (!is_array($bullets)) {
        return;
    }
    $position = array_search('Minimum order quantity: 1,000 boxes', $bullets, true);
    if ($position === false) {
        return;
    }
    $bullets[$position] = 'High-volume production and repeat orders';
    add_filter('get_post_metadata', static function ($value, $post_id, $key, $single) use ($id, $bullets) {
        return $single && (int) $post_id === $id && $key === '_custom_box_product_hero_bullets' ? [$bullets] : $value;
    }, 20, 4);
});
