<?php
/**
 * Custom WooCommerce shop and product category archive.
 */

defined('ABSPATH') || exit;

if (is_search()) {
    locate_template('search.php', true, false);
    return;
}

if (!function_exists('custom_box_get_archive_sidebar_categories')) {
    function custom_box_get_archive_sidebar_categories($current_term = null, $limit = 48) {
        if (!taxonomy_exists('product_cat')) {
            return array();
        }

        if (!$current_term || is_wp_error($current_term)) {
            return function_exists('custom_box_get_packaging_categories')
                ? custom_box_get_packaging_categories($limit)
                : array();
        }

        $terms = array();
        $children = get_terms(array(
            'taxonomy'   => 'product_cat',
            'parent'     => (int) $current_term->term_id,
            'hide_empty' => false,
            'orderby'    => 'term_id',
            'order'      => 'ASC',
        ));

        if (!is_wp_error($children) && !empty($children)) {
            $terms = $children;
        } elseif (!empty($current_term->parent)) {
            $siblings = get_terms(array(
                'taxonomy'   => 'product_cat',
                'parent'     => (int) $current_term->parent,
                'hide_empty' => false,
                'orderby'    => 'term_id',
                'order'      => 'ASC',
            ));

            if (!is_wp_error($siblings) && !empty($siblings)) {
                $terms = $siblings;
            }
        }

        if (empty($terms) && function_exists('custom_box_get_packaging_group_for_term') && function_exists('custom_box_get_product_category_by_slug')) {
            $group = custom_box_get_packaging_group_for_term($current_term);

            if (!empty($group['slugs']) && is_array($group['slugs'])) {
                foreach ($group['slugs'] as $slug) {
                    $term = custom_box_get_product_category_by_slug($slug);

                    if ($term) {
                        $terms[] = $term;
                    }
                }
            }
        }

        if (empty($terms)) {
            $terms = array($current_term);
        }

        $filtered = array();
        $seen = array();

        foreach ($terms as $term) {
            if (!$term || is_wp_error($term) || isset($seen[$term->term_id])) {
                continue;
            }

            $seen[$term->term_id] = true;

            if (
                (int) $term->term_id === (int) $current_term->term_id
                || !function_exists('custom_box_product_category_has_products')
                || custom_box_product_category_has_products($term)
            ) {
                $filtered[] = $term;
            }

            if ($limit > 0 && count($filtered) >= $limit) {
                break;
            }
        }

        return $filtered;
    }
}

get_header();

$current_term = is_product_taxonomy() ? get_queried_object() : null;
$archive_is_folding = function_exists('custom_box_is_folding_cartons_vietnam_category')
    && custom_box_is_folding_cartons_vietnam_category($current_term);
$archive_is_bakery_box = $current_term instanceof WP_Term && 'product_cat' === $current_term->taxonomy
    && 'bakery-packaging-boxes' === $current_term->slug;
$archive_is_perfume = $current_term instanceof WP_Term && 'product_cat' === $current_term->taxonomy
    && 'perfume-packaging-boxes' === $current_term->slug;
$archive_is_rigid = function_exists('custom_box_is_rigid_box_manufacturer_vietnam_category')
    && $current_term instanceof WP_Term
    && custom_box_is_rigid_box_manufacturer_vietnam_category($current_term);
$archive_is_first_page = 1 === max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$archive_has_early_workshop = $archive_is_folding || $archive_is_bakery_box || $archive_is_perfume || $archive_is_rigid;
$archive_title = $current_term && !is_wp_error($current_term) ? $current_term->name : __('Custom Packaging Products', 'custom-box-theme');
$archive_description = $current_term && !is_wp_error($current_term) && !empty($current_term->description)
    ? $current_term->description
    : __('Explore custom packaging products built for branded presentation, product protection, and flexible production requirements.', 'custom-box-theme');
$archive_eyebrow = '';
$archive_primary_cta = array();
$archive_secondary_cta = array();
$archive_hero_proof_points = array();
$archive_hero_alt = '';
$archive_hero_image_id = 0;
$custom_category_guide = '';

if (
    $current_term
    && !is_wp_error($current_term)
    && function_exists('custom_box_is_pizza_boxes_category')
    && custom_box_is_pizza_boxes_category($current_term)
) {
    $pizza_boxes_data = custom_box_pizza_boxes_category_data();
    $archive_title = $pizza_boxes_data['archive_title'];
    $archive_description = $pizza_boxes_data['hero_description'];
    $archive_eyebrow = $pizza_boxes_data['hero_eyebrow'];
    $archive_primary_cta = $pizza_boxes_data['primary_cta'];
    $archive_secondary_cta = $pizza_boxes_data['secondary_cta'];
    $archive_hero_proof_points = $pizza_boxes_data['hero_proof_points'];
    $archive_hero_alt = $pizza_boxes_data['hero_alt'];
    $custom_category_guide = 'pizza-boxes-guide';
} elseif (
    $current_term
    && !is_wp_error($current_term)
    && function_exists('custom_box_is_corrugated_mailer_boxes_category')
    && custom_box_is_corrugated_mailer_boxes_category($current_term)
) {
    $corrugated_mailer_data = custom_box_corrugated_mailer_boxes_category_data();
    $archive_title = $corrugated_mailer_data['archive_title'];
    $archive_description = $corrugated_mailer_data['hero_description'];
    $archive_eyebrow = $corrugated_mailer_data['hero_eyebrow'];
    $archive_primary_cta = $corrugated_mailer_data['primary_cta'];
    $archive_secondary_cta = $corrugated_mailer_data['secondary_cta'];
    $archive_hero_alt = $corrugated_mailer_data['hero_alt'];
    $custom_category_guide = 'corrugated-mailer-guide';
} elseif ($archive_is_folding) {
    $folding_carton_data = custom_box_folding_cartons_vietnam_category_data();
    $archive_title = $folding_carton_data['archive_title'];
    $archive_description = 'VPN makes printed folding cartons in Ho Chi Minh City for cosmetics, supplements, food and retail.';
    $archive_eyebrow = $folding_carton_data['hero_eyebrow'];
    $archive_primary_cta = $folding_carton_data['primary_cta'];
    $archive_secondary_cta = $folding_carton_data['secondary_cta'];
    $archive_hero_proof_points = $folding_carton_data['hero_proof_points'] ?? array();
    $archive_hero_alt = $folding_carton_data['hero_alt'];
    $custom_category_guide = 'folding-cartons-vietnam-guide';
} elseif ($archive_is_rigid) {
    $rigid_box_data = custom_box_rigid_box_manufacturer_vietnam_category_data();
    $archive_title = $rigid_box_data['archive_title'];
    $archive_description = $rigid_box_data['hero_description'];
    $archive_eyebrow = $rigid_box_data['hero_eyebrow'];
    $archive_primary_cta = $rigid_box_data['primary_cta'];
    $archive_secondary_cta = $rigid_box_data['secondary_cta'];
    $archive_hero_proof_points = $rigid_box_data['hero_proof_points'] ?? array();
    $archive_hero_alt = $rigid_box_data['hero_alt'];
    $custom_category_guide = 'rigid-box-manufacturer-vietnam-guide';
} elseif (
    $current_term
    && !is_wp_error($current_term)
    && function_exists('custom_box_is_halloween_packaging_category')
    && custom_box_is_halloween_packaging_category($current_term)
) {
    $halloween_data = custom_box_halloween_packaging_category_data();
    $archive_title = $halloween_data['archive_title'];
    $archive_description = $halloween_data['hero_description'];
    $archive_eyebrow = $halloween_data['hero_eyebrow'];
    $archive_primary_cta = $halloween_data['primary_cta'];
    $archive_secondary_cta = $halloween_data['secondary_cta'];
    $archive_hero_alt = $halloween_data['hero_alt'];
    $custom_category_guide = 'halloween-packaging-guide';
} elseif (
    $current_term
    && !is_wp_error($current_term)
    && function_exists('custom_box_is_christmas_packaging_category')
    && custom_box_is_christmas_packaging_category($current_term)
) {
    $christmas_data = custom_box_christmas_packaging_category_data();
    $archive_title = $christmas_data['archive_title'];
    $archive_description = $christmas_data['hero_description'];
    $archive_eyebrow = $christmas_data['hero_eyebrow'];
    $archive_primary_cta = $christmas_data['primary_cta'];
    $archive_secondary_cta = $christmas_data['secondary_cta'];
    $archive_hero_proof_points = $christmas_data['hero_proof_points'];
    $archive_hero_alt = $christmas_data['hero_alt'];
    $custom_category_guide = 'christmas-packaging-guide';
}

if ($current_term && !is_wp_error($current_term) && 'drawer-boxes' === $current_term->slug && function_exists('vpn_drawer_data')) {
        $drawer_profile = vpn_drawer_data();
        $archive_title = $drawer_profile['heading'];
        $archive_description = $drawer_profile['intro'];
        $archive_eyebrow = 'Custom paper packaging · Vietnam';
        $archive_primary_cta = array('label' => 'Request a Drawer Box Quote', 'url' => vpn_drawer_quote_url());
        $archive_secondary_cta = array('label' => 'Discuss a Custom Sample', 'url' => vpn_drawer_quote_url('custom', true));
        $archive_hero_proof_points = array('MOQ 1,000 units', 'Custom design & sizes', 'Samples in 7–15 days, depending on the order');
        $archive_hero_alt = 'Paper drawer box with a sliding tray and outer sleeve';
        $custom_category_guide = 'drawer-boxes-guide';
}

$parent_term = function_exists('custom_box_get_packaging_parent_category') ? custom_box_get_packaging_parent_category() : false;
if (function_exists('vpn_kraft_is_category') && vpn_kraft_is_category($current_term)) {
    $kraft = vpn_kraft_category_data();
    $archive_title = $kraft['name'];
    $archive_description = $kraft['intro'];
    $archive_eyebrow = 'Made in Vietnam · Custom printing';
    $archive_primary_cta = array('label' => 'Request a Kraft Bag Quote', 'url' => home_url('/custom-paper-bags-manufacturer/#quote'));
    $archive_secondary_cta = array('label' => 'Choose a Bag Style', 'url' => is_paged()
        ? add_query_arg('view', 'catalog', home_url('/products/custom-kraft-paper-bags/')) . '#kraft-bag-styles'
        : '#kraft-bag-styles');
    $archive_hero_proof_points = array('General MOQ 1,000 bags', 'Custom sizes & logo', 'Design support');
    $archive_hero_alt = $kraft['hero_alt'];
    $custom_category_guide = 'kraft-paper-bags-guide';
}
if (function_exists('vpn_bakery_is_category') && vpn_bakery_is_category($current_term)) {
    $bakery = vpn_bakery_category_data();
    $archive_title = $bakery['name'];
    $archive_description = $bakery['intro'];
    $archive_eyebrow = 'Made in Vietnam · Wholesale & repeat orders';
    $archive_primary_cta = array('label' => 'Request a Bakery Bag Quote', 'url' => home_url('/custom-paper-bags-manufacturer/#quote'));
    $archive_secondary_cta = array('label' => 'Compare Bag Formats', 'url' => '#bakery-bag-selection');
    $archive_hero_proof_points = array('General MOQ 1,000 bags', 'Custom sizes & logo', 'Design support');
    $archive_hero_alt = $bakery['hero_alt'];
    $custom_category_guide = 'bakery-bread-paper-bags-guide';
}
if ($current_term instanceof WP_Term
    && 'product_cat' === $current_term->taxonomy
    && 'paper-bags-with-logo' === $current_term->slug) {
    $archive_primary_cta = array('label' => 'Request a Paper Bag Quote', 'url' => custom_box_custom_paper_bags_url() . '#quote');
    $custom_category_guide = 'paper-bags-with-logo-guide';
    $comparison_url = '#compare-printed-paper-bags';
    if (is_paged()) {
        $catalog_url = get_term_link($current_term);
        $comparison_url = (is_wp_error($catalog_url) ? home_url('/products/paper-bags-with-logo/') : $catalog_url) . $comparison_url;
    } else {
        $archive_title = 'Custom Paper Bags with Logo';
        $archive_eyebrow = 'Made in Vietnam · Bulk orders';
        $archive_description = 'VPN Paper Box manufactures custom printed paper bags in Ho Chi Minh City, Vietnam, for retailers, importers and distributors. Compare handle styles and choose the paper, size and logo print for your bulk order.';
        $archive_hero_proof_points = array('General MOQ 1,000 bags', 'Custom samples in 7–15 days', 'Production in 7–45 days after sample approval');
    }
    $archive_secondary_cta = array('label' => 'Compare Bag Styles', 'url' => $comparison_url);
}

if ($archive_is_bakery_box) {
    $archive_secondary_cta = array('label' => 'Browse Bakery Boxes', 'url' => '#bakery-box-products');
}

if ($archive_is_bakery_box && 1 === max(1, (int) get_query_var('paged'), (int) get_query_var('page'))
    && function_exists('vpn_bakery_box_category_data')) {
    $bakery_box = vpn_bakery_box_category_data();
    $archive_title = $bakery_box['heading'];
    $archive_description = $bakery_box['intro'];
    $archive_eyebrow = $bakery_box['eyebrow'];
    $archive_primary_cta = array('label' => $bakery_box['cta_label'], 'url' => home_url($bakery_box['quote_path']));
    $archive_hero_proof_points = $bakery_box['proof_points'];
    $bakery_reference = get_page_by_path($bakery_box['hero_product'], OBJECT, 'product');
    if ($bakery_reference && 'publish' === $bakery_reference->post_status) {
        $archive_hero_image_id = (int) get_post_thumbnail_id($bakery_reference);
        $archive_hero_alt = $archive_hero_image_id ? $bakery_box['hero_alt'] : '';
    }
}

$sidebar_categories = array();
$child_categories = array();
$landing_categories = array();
$hub_groups = function_exists('custom_box_get_packaging_hub_groups') ? custom_box_get_packaging_hub_groups(false) : array();
$landing_root_link = function_exists('custom_box_get_products_url') ? custom_box_get_products_url() : home_url('/products/');

if ($parent_term && !is_wp_error($parent_term)) {
    $parent_term_link = get_term_link($parent_term);
    if (!is_wp_error($parent_term_link)) {
        $landing_root_link = $parent_term_link;
    }
}

$sidebar_categories = custom_box_get_archive_sidebar_categories($current_term, 48);

if ($current_term && !is_wp_error($current_term)) {
    $is_packaging_parent = $parent_term && !is_wp_error($parent_term) && (int) $current_term->term_id === (int) $parent_term->term_id;

    if ($is_packaging_parent) {
        $landing_categories = $sidebar_categories;
    } else {
        $child_categories = get_terms(array(
            'taxonomy'   => 'product_cat',
            'parent'     => $current_term->term_id,
            'hide_empty' => false,
            'orderby'    => 'term_id',
            'order'      => 'ASC',
        ));

        if (is_wp_error($child_categories)) {
            $child_categories = array();
        }

        $landing_categories = $child_categories;
    }
}

if (is_shop() && $parent_term && !is_wp_error($parent_term)) {
    $archive_title = __('Custom Packaging Product Categories', 'custom-box-theme');
    $archive_description = __('Explore custom packaging product categories including paper boxes, rigid boxes, drawer boxes, food paper boxes, cosmetic packaging boxes, gift boxes, paper bags, and specialty packaging solutions from VPN Paper Box Manufacturer.', 'custom-box-theme');
    $landing_categories = $sidebar_categories;
}

if (is_shop()) {
    $archive_title = __('Custom Packaging Product Categories', 'custom-box-theme');
    $archive_description = __('Explore custom packaging product categories including paper boxes, rigid boxes, drawer boxes, food paper boxes, cosmetic packaging boxes, gift boxes, paper bags, and specialty packaging solutions from VPN Paper Box Manufacturer.', 'custom-box-theme');
}

$buying_profile = function_exists('vpn_packaging_current_buying_page') ? vpn_packaging_current_buying_page() : array();
if (isset($buying_profile['guide'])) {
    $archive_title = $buying_profile['heading'];
    $archive_description = $buying_profile['intro'];
    $archive_eyebrow = $buying_profile['eyebrow'] ?? $archive_eyebrow;
    $archive_hero_alt = $buying_profile['hero_alt'] ?? $archive_hero_alt;
    $archive_primary_cta = array(
        'label' => $buying_profile['cta_label'] ?? 'Request a Quote',
        'url'   => home_url(($archive_is_perfume || !empty($buying_profile['quote_product']))
            ? ($buying_profile['quote_path'] ?? '/contact/#quote')
            : '/contact/#quote'),
    );
    $archive_secondary_cta = array('label' => 'Compare Box Styles', 'url' => '#' . $buying_profile['anchor']);
    $archive_hero_proof_points = $buying_profile['proof_points'] ?? $archive_hero_proof_points;
    $custom_category_guide = $buying_profile['guide'];
}

if ($archive_is_perfume) {
    if (!$buying_profile && function_exists('vpn_packaging_buying_pages')) {
        $perfume_profile = vpn_packaging_buying_pages()['perfume-packaging-boxes'] ?? array();
        if ($perfume_profile) {
            $archive_primary_cta = array(
                'label' => $perfume_profile['cta_label'],
                'url'   => home_url($perfume_profile['quote_path'] ?? '/contact/#quote'),
            );
        }
    }
    $archive_secondary_cta = array('label' => 'Browse Perfume Boxes', 'url' => '#perfume-box-products');
}

$category_buying_profile = vpn_current_category_buying_profile();
if ($category_buying_profile) {
    $archive_title = $category_buying_profile['heading'];
    $archive_description = $category_buying_profile['intro'];
    $archive_hero_alt = $category_buying_profile['hero_alt'] ?? $archive_hero_alt;
    $archive_eyebrow = 'Made to order · Made in Vietnam';
    $archive_primary_cta = array(
        'label' => 'Request a ' . $category_buying_profile['label'] . ' Quote',
        'url' => vpn_category_buying_quote_url($current_term->slug),
    );
    $archive_secondary_cta = array(
        'label' => 'Browse Box Designs',
        'url' => '#' . ($category_buying_profile['catalog'] ?? 'box-designs'),
    );
    if (!$custom_category_guide) {
        $custom_category_guide = 'category-buying-guide';
    }
}

$archive_workshop_url = custom_box_factory_gallery_context() ? '#manufacturing-workshop' : '';
$archive_quote_url = ($category_buying_profile || !empty($buying_profile['quote_product']) || $archive_workshop_url
    || $archive_is_perfume || $archive_is_rigid)
    ? ($archive_primary_cta['url'] ?? '')
    : '';

$archive_context = compact(
    'current_term',
    'archive_is_folding',
    'archive_is_bakery_box',
    'archive_is_perfume',
    'archive_is_rigid',
    'archive_title',
    'archive_description',
    'archive_eyebrow',
    'archive_primary_cta',
    'archive_secondary_cta',
    'archive_hero_proof_points',
    'archive_hero_alt',
    'archive_hero_image_id',
    'archive_workshop_url',
    'custom_category_guide',
    'category_buying_profile',
    'buying_profile',
    'sidebar_categories',
    'landing_categories',
    'hub_groups',
    'landing_root_link',
    'parent_term'
);
?>

<main class="product-archive-page<?php echo $category_buying_profile ? ' vpn-category-buying-archive' : ''; ?><?php echo $archive_is_folding ? ' vpn-folding-category' : ''; ?><?php echo $archive_is_bakery_box ? ' vpn-bakery-category' : ''; ?><?php echo $archive_is_perfume ? ' vpn-perfume-category' : ''; ?><?php echo $archive_is_rigid ? ' vpn-rigid-category' : ''; ?>">
    <?php
    $archive_hero_part = 'drawer-boxes-guide' === $custom_category_guide ? 'drawer-boxes-hero' : 'archive-hero';
    if ($archive_is_perfume) {
        $archive_hero_part = 'perfume-category-hero';
    } elseif ('pizza-boxes-guide' === $custom_category_guide && $archive_is_first_page) {
        $archive_hero_part = 'pizza-category-hero';
    }
    get_template_part('template-parts/woocommerce/' . $archive_hero_part, null, $archive_context);
    ?>
    <?php if ($archive_is_rigid) : ?>
        <?php $rigid_page_base = $archive_is_first_page ? '' : custom_box_rigid_box_manufacturer_vietnam_category_url(); ?>
        <nav class="vpn-rigid-jump" aria-label="On this page">
            <div class="container">
                <a href="#rigid-box-products">Box designs</a>
                <a class="vpn-rigid-jump-wide" href="<?php echo esc_url($rigid_page_base . '#rigid-box-styles'); ?>">Styles &amp; inserts</a>
                <?php if ($archive_workshop_url || !$archive_is_first_page) : ?>
                    <a class="vpn-rigid-jump-wide" href="<?php echo esc_url($rigid_page_base . '#manufacturing-workshop'); ?>">Our workshop</a>
                <?php endif; ?>
                <a href="<?php echo esc_url($rigid_page_base . '#rigid-box-sample-approval'); ?>">Sample approval</a>
                <a href="<?php echo esc_url($rigid_page_base . '#rigid-box-quote'); ?>">MOQ &amp; quote</a>
            </div>
        </nav>
    <?php endif; ?>
    <?php if ('bakery-bread-paper-bags-guide' === $custom_category_guide && 1 === max(1, (int) get_query_var('paged'))) : ?>
        <nav class="vpn-bakery-category-nav" aria-label="Bakery bag buying guide"><div class="container">
            <a href="#bakery-bag-selection">Compare formats</a><a href="#bakery-specification">Size & printing</a><a href="#bakery-order-process">MOQ & samples</a><a href="#kraft-workshop">Our workshop</a><a href="#bakery-faq">FAQs</a>
        </div></nav>
    <?php endif; ?>

    <?php if (is_shop()) : ?>
        <?php get_template_part('template-parts/woocommerce/product-category-hub', null, $archive_context); ?>
        <?php
        get_template_part('template-parts/woocommerce/archive-copy', null, array_merge($archive_context, array(
            'copy_variant' => 'categories',
        )));
        ?>
    <?php else : ?>
        <?php if (!$category_buying_profile && 'drawer-boxes-guide' === $custom_category_guide && $archive_is_first_page) : ?>
            <?php get_template_part('template-parts/woocommerce/drawer-boxes-models'); ?>
        <?php endif; ?>
        <?php get_template_part('template-parts/woocommerce/product-list', null, $archive_context); ?>
        <?php if ($category_buying_profile) : ?>
            <?php if ($archive_is_first_page) : ?>
                <?php get_template_part('template-parts/woocommerce/category-buying-guide', null, $archive_context); ?>
            <?php endif; ?>
            <?php get_template_part('template-parts/woocommerce/related-categories', null, $archive_context); ?>
        <?php else : ?>
            <?php if ('perfume-box-buying-guide' === $custom_category_guide && $archive_is_first_page) : ?>
                <?php get_template_part('template-parts/woocommerce/perfume-box-selection', null, $archive_context); ?>
            <?php endif; ?>
            <?php if ($archive_is_rigid && $archive_is_first_page) : ?>
                <?php get_template_part('template-parts/woocommerce/' . $custom_category_guide, null, array('rigid_guide_part' => 'ordering')); ?>
                <?php get_template_part('template-parts/woocommerce/' . $custom_category_guide, null, array('rigid_guide_part' => 'selection')); ?>
            <?php endif; ?>
            <?php if ($archive_has_early_workshop) : ?>
                <?php if ((!$archive_is_perfume && !$archive_is_rigid) || $archive_is_first_page) { custom_box_render_factory_gallery($archive_quote_url); } ?>
                <?php if ($archive_is_bakery_box) { do_action('vpn_bakery_box_buyer_guide'); } ?>
            <?php elseif ($current_term && !is_wp_error($current_term) && 'pizza-boxes-guide' !== $custom_category_guide && empty($buying_profile['guide'])) : ?>
                <?php get_template_part('template-parts/woocommerce/related-categories', null, $archive_context); ?>
            <?php endif; ?>
            <?php if ($custom_category_guide && $archive_is_first_page) : ?>
                <?php get_template_part('template-parts/woocommerce/' . $custom_category_guide, null, $archive_is_rigid ? array('rigid_guide_part' => 'buying') : $archive_context); ?>
            <?php elseif (!$custom_category_guide) : ?>
                <?php
                get_template_part('template-parts/woocommerce/archive-copy', null, array_merge($archive_context, array(
                    'copy_variant' => 'products',
                )));
                ?>
            <?php endif; ?>
            <?php if ($archive_has_early_workshop || isset($buying_profile['guide'])) : ?>
                <?php get_template_part('template-parts/woocommerce/related-categories', null, $archive_context); ?>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!$custom_category_guide) : ?>
        <?php get_template_part('template-parts/home/faq'); ?>
    <?php endif; ?>
    <?php if ('pizza-boxes-guide' === $custom_category_guide) { get_template_part('template-parts/woocommerce/related-categories', null, $archive_context); } ?>
    <?php if (!$category_buying_profile && !$archive_has_early_workshop) { custom_box_render_factory_gallery($archive_quote_url); } ?>
    <?php if (!$category_buying_profile && !$archive_is_perfume && !$archive_is_rigid
        && 'paper-bags-with-logo-guide' !== $custom_category_guide
        && (!in_array($custom_category_guide, array('bakery-bread-paper-bags-guide', 'pizza-boxes-guide'), true)
            || 1 !== max(1, (int) get_query_var('paged'), (int) get_query_var('page')))) {
        get_template_part('template-parts/home/footer-cta');
    } ?>
</main>

<?php get_footer(null, array('archive_quote_url' => $archive_quote_url)); ?>
