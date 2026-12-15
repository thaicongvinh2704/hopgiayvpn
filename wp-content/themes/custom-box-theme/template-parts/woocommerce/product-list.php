<?php
/**
 * Product archive listing view.
 */

defined('ABSPATH') || exit;

$current_term = isset($args['current_term']) ? $args['current_term'] : null;
$category_buying_profile = $args['category_buying_profile'] ?? array();
$catalog_id = $category_buying_profile['catalog'] ?? 'box-designs';
$catalog_details = $category_buying_profile['priority'] ?? array();
foreach ($category_buying_profile['options'] ?? array() as $option) {
    if (!empty($option[2])) {
        $catalog_details[$option[2]] ??= $option[0];
    }
}
$folding_listing = !empty($args['archive_is_folding']);
$bakery_box_listing = !empty($args['archive_is_bakery_box']);
$perfume_listing = !empty($args['archive_is_perfume']);
$perfume_card_details = $perfume_listing ? require get_template_directory() . '/inc/perfume-catalog-details.php' : array();
$rigid_listing = !empty($args['archive_is_rigid']);
$rigid_examples = $rigid_listing ? custom_box_rigid_box_manufacturer_vietnam_category_data()['catalog_examples'] : array();
$sidebar_categories = isset($args['sidebar_categories']) && is_array($args['sidebar_categories']) ? $args['sidebar_categories'] : array();
$landing_root_link = isset($args['landing_root_link']) ? $args['landing_root_link'] : (function_exists('custom_box_get_products_url') ? custom_box_get_products_url() : home_url('/products/'));
$product_fallback_image_url = get_template_directory_uri() . '/assets/images/Cardboard-Packaging.webp';

$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$pizza_listing = $current_term && !is_wp_error($current_term) && 'pizza-boxes' === $current_term->slug;
$drawer_listing = $current_term && 'drawer-boxes' === $current_term->slug && function_exists('vpn_drawer_listing_ids');
$default_orderby = function_exists('wc_get_loop_prop') && wc_get_loop_prop('is_search')
    ? 'relevance'
    : apply_filters('woocommerce_default_catalog_orderby', get_option('woocommerce_default_catalog_orderby', 'menu_order'));
$orderby_value = isset($_GET['orderby'])
    ? wc_clean(wp_unslash($_GET['orderby']))
    : $default_orderby;
$catalog_orderby_options = apply_filters(
    'woocommerce_catalog_orderby',
    array(
        'menu_order' => __('Default sorting', 'woocommerce'),
        'popularity' => __('Sort by popularity', 'woocommerce'),
        'rating'     => __('Sort by average rating', 'woocommerce'),
        'date'       => __('Sort by latest', 'woocommerce'),
        'price'      => __('Sort by price: low to high', 'woocommerce'),
        'price-desc' => __('Sort by price: high to low', 'woocommerce'),
    )
);

if (function_exists('wc_review_ratings_enabled') && !wc_review_ratings_enabled()) {
    unset($catalog_orderby_options['rating']);
}
if ($pizza_listing) {
    $catalog_orderby_options = array('menu_order' => 'Recommended formats', 'date' => 'Newest formats');
    if (!isset($catalog_orderby_options[$orderby_value])) { $orderby_value = 'menu_order'; }
}
if ($drawer_listing) {
    $catalog_orderby_options = array('menu_order' => 'Recommended designs', 'date' => 'Newest designs');
    if (!isset($catalog_orderby_options[$orderby_value])) { $orderby_value = 'menu_order'; }
}

$product_query_args = array(
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'paged'          => $paged,
);

if ($current_term && !is_wp_error($current_term)) {
    $product_query_args['tax_query'] = array(
        array(
            'taxonomy'         => 'product_cat',
            'field'            => 'term_id',
            'terms'            => (int) $current_term->term_id,
            'include_children' => true,
        ),
    );
}

if (function_exists('WC') && WC()->query) {
    $ordering_args = WC()->query->get_catalog_ordering_args($orderby_value);

    if (!empty($ordering_args['orderby'])) {
        $product_query_args['orderby'] = $ordering_args['orderby'];
    }

    if (!empty($ordering_args['order'])) {
        $product_query_args['order'] = $ordering_args['order'];
    }

    if (!empty($ordering_args['meta_key'])) {
        $product_query_args['meta_key'] = $ordering_args['meta_key'];
    }
}

if ($drawer_listing && 'menu_order' === $orderby_value) {
    $drawer_ids = vpn_drawer_listing_ids();
    $product_query_args['post__in'] = $drawer_ids ?: array(0);
    $product_query_args['orderby'] = 'post__in';
    unset($product_query_args['meta_key']);
} elseif (!empty($category_buying_profile['priority']) && 'menu_order' === $orderby_value) {
    $product_query_args['vpn_category_catalog'] = $category_buying_profile;
}
$product_query_args = apply_filters('custom_box_archive_product_query_args', $product_query_args, $current_term, $orderby_value);
$product_query = new WP_Query($product_query_args);
update_post_thumbnail_cache($product_query);
?>

<section class="product-category-landing-section product-listing-category-section<?php echo $category_buying_profile ? ' vpn-category-buying-catalog-section' : ''; ?>" <?php if ($category_buying_profile) { printf('id="%s" aria-labelledby="%s"', esc_attr($catalog_id), esc_attr($catalog_id . '-title')); } elseif ($folding_listing) { echo 'id="folding-carton-products" aria-labelledby="folding-carton-products-title"'; } elseif ($bakery_box_listing) { echo 'id="bakery-box-products" aria-labelledby="bakery-box-products-title"'; } elseif ($perfume_listing) { echo 'id="perfume-box-products" aria-labelledby="perfume-box-products-title"'; } elseif ($rigid_listing) { echo 'id="rigid-box-products" aria-labelledby="rigid-box-products-title"'; } elseif ($drawer_listing) { echo 'id="drawer-all-products"'; } ?>>
    <?php if ($category_buying_profile) : ?>
        <header class="container vpn-category-buying-catalog">
            <?php if ($drawer_listing) : ?><span id="drawer-designs"></span><?php endif; ?>
            <h2 id="<?php echo esc_attr($catalog_id . '-title'); ?>"><?php echo esc_html($category_buying_profile['label'] . ' Designs'); ?></h2>
            <?php if (!empty($category_buying_profile['catalog_note'])) : ?>
                <p class="vpn-category-buying__intro"><?php echo esc_html($category_buying_profile['catalog_note']); ?></p>
            <?php endif; ?>
        </header>
    <?php elseif ($folding_listing) : ?>
        <header class="container vpn-folding-catalog-heading">
            <h2 id="folding-carton-products-title">Folding Carton Designs</h2>
        </header>
    <?php elseif ($bakery_box_listing) : ?>
        <header class="container vpn-bakery-catalog-heading">
            <h2 id="bakery-box-products-title">Bakery Box Designs</h2>
        </header>
    <?php elseif ($perfume_listing) : ?>
        <header class="container vpn-perfume-catalog-heading">
            <h2 id="perfume-box-products-title">Perfume Box Designs</h2>
            <?php if (1 === $paged) { get_template_part('template-parts/woocommerce/perfume-catalog-navigation', null, array('current_term' => $current_term)); } ?>
        </header>
    <?php elseif ($rigid_listing) : ?>
        <header class="container vpn-rigid-catalog-heading">
            <h2 id="rigid-box-products-title">Rigid Box Designs</h2>
            <?php if (1 === $paged) { get_template_part('template-parts/woocommerce/rigid-catalog-navigation', null, array('current_term' => $current_term, 'examples' => $rigid_examples)); } ?>
        </header>
    <?php endif; ?>
    <?php if ($drawer_listing && !$category_buying_profile) : ?>
    <div class="container vpn-drawer-catalog-heading"><div><p class="product-eyebrow">The design collection</p><h2>Explore all drawer box designs</h2><p>Choose a reference, then make it your own.</p></div><span>Made to order · MOQ 1,000</span></div>
    <?php endif; ?>
    <div class="container product-category-landing-layout product-listing-layout">
        <div class="product-archive-main product-category-products product-listing-products" data-product-list>
            <div class="product-archive-toolbar">
                <div>
                    <?php if ($product_query->have_posts()) : ?>
                        <p class="woocommerce-result-count">
                            <?php
                            if ($drawer_listing) {
                                printf('Showing %1$d–%2$d of %3$d designs', ($paged - 1) * 12 + 1, min($paged * 12, (int) $product_query->found_posts), (int) $product_query->found_posts);
                            } else { printf(
                                esc_html(_n('Showing %d product', 'Showing %d products', (int) $product_query->found_posts, 'custom-box-theme')),
                                (int) $product_query->found_posts
                            ); }
                            ?>
                        </p>
                    <?php else : ?>
                        <p><?php esc_html_e('No products found yet.', 'custom-box-theme'); ?></p>
                    <?php endif; ?>
                </div>
                <div class="product-archive-ordering">
                    <form class="woocommerce-ordering" method="get"<?php if ($rigid_listing) : ?> action="<?php echo esc_url(custom_box_rigid_box_manufacturer_vietnam_category_url()); ?>"<?php endif; ?>>
                        <label class="screen-reader-text" for="product-archive-orderby">
                            <?php esc_html_e('Sort products', 'custom-box-theme'); ?>
                        </label>
                        <select
                            id="product-archive-orderby"
                            class="orderby"
                            name="orderby"
                            aria-label="<?php esc_attr_e('Sort products', 'custom-box-theme'); ?>"
                        >
                            <?php foreach ($catalog_orderby_options as $option_id => $option_name) : ?>
                                <option value="<?php echo esc_attr($option_id); ?>" <?php selected($orderby_value, $option_id); ?>>
                                    <?php echo esc_html($option_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="paged" value="1">
                        <?php wc_query_string_form_fields(null, array('orderby', 'submit', 'paged', 'product-page'), '', true); ?>
                    </form>
                </div>
            </div>

            <?php if ($product_query->have_posts()) : ?>
                <div class="custom-product-grid">
                    <?php while ($product_query->have_posts()) : ?>
                        <?php
                        $product_query->the_post();
                        global $product;

                        if (!$product) {
                            continue;
                        }

                        $product_link = get_permalink();
                        $product_image_id = (int) $product->get_image_id();
                        $product_image_path = $product_image_id ? get_attached_file($product_image_id) : '';
                        $product_image_url = $product_image_id ? wp_get_attachment_url($product_image_id) : '';
                        $product_image_size = $product_image_path && is_file($product_image_path) ? wp_getimagesize($product_image_path) : false;

                        if ($product_image_id && (!$product_image_path || !is_file($product_image_path) || !$product_image_url || !$product_image_size)) {
                            $product_image_id = 0;
                        }

                        $product_title_id = 'product-card-title-' . get_the_ID();
                        $card_detail = $rigid_listing
                            ? custom_box_rigid_catalog_card_detail($product, $rigid_examples)
                            : ($perfume_card_details[$product->get_slug()] ?? $catalog_details[$product->get_slug()] ?? '');
                        if ($category_buying_profile && $drawer_listing) {
                            $drawer_product = vpn_drawer_product_profile(get_the_ID());
                            $card_detail = $drawer_product['audience'] ?? $card_detail;
                        }
                        ?>

                        <article <?php wc_product_class('custom-product-card', $product); ?> data-product-card>
                            <a
                                class="custom-product-card-link"
                                href="<?php echo esc_url($product_link); ?>"
                                aria-labelledby="<?php echo esc_attr($product_title_id); ?>"
                                <?php if ($card_detail) : ?>aria-describedby="<?php echo esc_attr($product_title_id . '-detail'); ?>"<?php endif; ?>
                            >
                                <span class="custom-product-image">
                                    <?php $drawer_image = $drawer_listing ? vpn_drawer_card_image(get_the_ID()) : ''; ?>
                                    <?php if ($drawer_image) : echo $drawer_image; else : ?>
                                    <?php
                                    if ($product_image_id) {
                                        ?>
                                        <img
                                            src="<?php echo esc_url($product_image_url); ?>"
                                            srcset="<?php echo esc_url($product_image_url); ?> <?php echo esc_attr((int) $product_image_size[0]); ?>w"
                                            alt="<?php echo esc_attr(($drawer_listing || $pizza_listing || (function_exists('vpn_bakery_is_category') && vpn_bakery_is_category($current_term))) ? get_the_title() : ''); ?>"
                                            width="<?php echo esc_attr((int) $product_image_size[0]); ?>"
                                            height="<?php echo esc_attr((int) $product_image_size[1]); ?>"
                                            loading="lazy"
                                            decoding="async"
                                            sizes="(max-width: 379px) calc(100vw - 36px), (max-width: 767px) calc(50vw - 28px), (max-width: 1200px) 33vw, 360px"
                                        >
                                        <?php
                                    } else {
                                        ?>
                                        <img
                                            src="<?php echo esc_url($product_fallback_image_url); ?>"
                                            alt=""
                                            width="506"
                                            height="277"
                                            loading="lazy"
                                            decoding="async"
                                            sizes="(max-width: 379px) calc(100vw - 36px), (max-width: 767px) calc(50vw - 28px), (max-width: 1200px) 33vw, 360px"
                                        >
                                        <?php
                                    }
                                    ?>
                                    <?php endif; ?>
                                </span>
                                <div class="custom-product-body">
                                    <?php if ($perfume_listing || $rigid_listing || $category_buying_profile) : ?>
                                        <h3 id="<?php echo esc_attr($product_title_id); ?>" class="custom-product-title"><?php
                                        if ($category_buying_profile) {
                                            echo esc_html(vpn_category_buying_card_title(get_the_title()));
                                        } else {
                                            the_title();
                                        }
                                        ?></h3>
                                        <?php if ($card_detail) : ?>
                                            <span id="<?php echo esc_attr($product_title_id . '-detail'); ?>" class="custom-product-detail"><?php echo esc_html($card_detail); ?></span>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <h2 id="<?php echo esc_attr($product_title_id); ?>" class="custom-product-title"><?php
                                            if ($pizza_listing && 'custom-fold-flat-pizza-delivery-box-full-color-print' === get_post_field('post_name', get_the_ID())) {
                                                echo esc_html('Custom Printed Pizza Box');
                                            } else { the_title(); }
                                        ?></h2>
                                        <?php $drawer_product = $drawer_listing ? vpn_drawer_product_profile(get_the_ID()) : array(); ?>
                                        <?php if ($drawer_product) : ?><span class="custom-product-detail"><?php echo esc_html($drawer_product['audience']); ?></span><?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <?php if ($pizza_listing) : ?>
                                <div class="vpc-card-actions"><a class="vpc-button"<?php if (apply_filters('custom_box_pizza_quote_prefill', false)) : ?> data-quote-model="<?php echo esc_attr(get_the_title()); ?>"<?php endif; ?> href="<?php echo esc_url(home_url('/custom-pizza-boxes-manufacturer/#vpb-quote')); ?>">Request a quote →</a><a class="vpc-secondary" href="<?php echo esc_url($product_link); ?>">View details →</a></div>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                $pagination = paginate_links(array(
                    'current' => $paged,
                    'total'   => (int) $product_query->max_num_pages,
                    'type'    => 'list',
                ));
                ?>
                <?php if ($pagination) : ?>
                    <nav class="product-archive-pagination" aria-label="<?php esc_attr_e('Product results pages', 'custom-box-theme'); ?>">
                        <?php echo wp_kses_post($pagination); ?>
                    </nav>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="product-archive-empty">
                    <h2><?php esc_html_e('Products are coming soon', 'custom-box-theme'); ?></h2>
                    <p><?php esc_html_e('This category is ready. Add WooCommerce products and assign them here to show them in this grid.', 'custom-box-theme'); ?></p>
                    <a class="btn-primary" href="<?php echo esc_url(home_url('/contact/#quote')); ?>"><?php esc_html_e('Request a Custom Quote', 'custom-box-theme'); ?></a>
                </div>
            <?php endif; ?>
        </div>

        <details
            class="product-category-tabs-disclosure product-listing-taxonomy"
            data-archive-categories-disclosure
            <?php if (!$drawer_listing) { echo 'data-responsive-disclosure'; } ?>
        >
            <summary class="product-category-tabs-summary"><?php echo esc_html($drawer_listing ? 'Explore other packaging categories' : __('Browse Categories', 'custom-box-theme')); ?></summary>
            <nav class="product-category-tabs product-listing-tabs" aria-label="<?php esc_attr_e('Product categories', 'custom-box-theme'); ?>">
                <a href="<?php echo esc_url($landing_root_link); ?>">
                    <i class="fas fa-border-all" aria-hidden="true"></i>
                    <span><?php esc_html_e('All Categories', 'custom-box-theme'); ?></span>
                </a>
                <?php if (!empty($sidebar_categories)) : ?>
                    <?php foreach ($sidebar_categories as $category) : ?>
                        <?php
                        $category_link = get_term_link($category);
                        if (is_wp_error($category_link)) {
                            continue;
                        }

                        $is_current = $current_term && !is_wp_error($current_term) && (int) $current_term->term_id === (int) $category->term_id;
                        ?>
                        <a
                            class="<?php echo $is_current ? 'is-active' : ''; ?>"
                            href="<?php echo esc_url($category_link); ?>"
                            <?php echo $is_current ? 'aria-current="page"' : ''; ?>
                        >
                            <i class="fas fa-box-open" aria-hidden="true"></i>
                            <span><?php echo esc_html($category->name); ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </nav>
        </details>
    </div>
</section>
