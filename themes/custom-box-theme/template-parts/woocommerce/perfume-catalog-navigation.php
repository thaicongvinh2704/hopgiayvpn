<?php
/** Published product examples by use for the Perfume Packaging Boxes catalog. */
defined('ABSPATH') || exit;

$term = $args['current_term'] ?? null;
if (!$term instanceof WP_Term) {
    return;
}

$examples = array(
    'custom-folding-carton-perfume-box' => __('Retail cartons', 'custom-box-theme'),
    'custom-burgundy-magnetic-perfume-gift-box-velvet-insert' => __('Rigid gift boxes', 'custom-box-theme'),
    'custom-perfume-gift-set-box-with-insert' => __('Discovery sets', 'custom-box-theme'),
);

$links = array();
foreach ($examples as $slug => $label) {
    $product = get_page_by_path($slug, OBJECT, 'product');
    if ($product instanceof WP_Post && 'publish' === $product->post_status && has_term((int) $term->term_id, 'product_cat', $product)) {
        $links[$label] = get_permalink($product);
    }
}

if (!$links) {
    return;
}
?>
<nav class="vpn-perfume-catalog-nav" aria-label="<?php esc_attr_e('Perfume box examples by use', 'custom-box-theme'); ?>">
    <span><?php esc_html_e('View an example', 'custom-box-theme'); ?></span>
    <?php foreach ($links as $label => $url) : ?>
        <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?> <span aria-hidden="true">&rarr;</span></a>
    <?php endforeach; ?>
</nav>
