<?php
/**
 * Buyer specifications for VPN's three perfume box catalog references.
 */

defined('ABSPATH') || exit;

add_filter('custom_box_product_specifications', static function (array $specifications, int $product_id): array {
    if (!is_singular('product') || get_queried_object_id() !== $product_id) {
        return $specifications;
    }

    $product = get_post($product_id);
    if (!$product instanceof WP_Post || 'publish' !== $product->post_status) {
        return $specifications;
    }

    // Use details from the matching product specification and the reviewed perfume buying guides.
    $rows_by_product = [
        'custom-folding-carton-perfume-box' => [
            'Supply format' => 'Can be supplied flat for assembly on the packing line.',
            'Closure approval' => 'Check the bottom with the filled bottle in the assembled carton.',
        ],
        'custom-burgundy-magnetic-perfume-gift-box-velvet-insert' => [
            'Supply format' => 'This rigid setup format ships assembled. Protective outer packing is planned for the order.',
            'Closure approval' => 'Check lid alignment and magnetic closure with the tallest capped bottle in its fitted recess.',
        ],
        'custom-perfume-gift-set-box-with-insert' => [
            'Bottle layout' => 'Multiple mini bottles, vials or mixed-size fragrances, with a fitted cavity for each position.',
            'Tray approval' => 'Use the filled set to check clearance around caps, separation between bottles and access for removal.',
        ],
    ];

    $new_rows = $rows_by_product[$product->post_name] ?? [];
    $existing_labels = array_column($specifications, 'label');
    foreach ($new_rows as $label => $value) {
        if (!in_array($label, $existing_labels, true)) {
            $specifications[] = ['label' => $label, 'value' => $value];
        }
    }

    return $specifications;
}, 15, 2);
