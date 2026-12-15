<?php
/**
 * Custom single product template.
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();

    global $product;

    $product_id = get_the_ID();
    $drawer_profile = function_exists('vpn_drawer_product_profile') ? vpn_drawer_product_profile($product_id) : array();
    $product_quote_url = $drawer_profile ? vpn_drawer_quote_url($drawer_profile['slug']) : home_url('/contact/#quote');
    $product_slug = $product ? $product->get_slug() : '';
    $is_vial_product = 'custom-vial-packaging-box' === $product_slug;
    $is_nesting_gift_box_set = 'custom-nesting-gift-box-set' === $product_slug;
    if ($is_vial_product || $is_nesting_gift_box_set || 'custom-pizza-packaging-box' === $product_slug) {
        $product_quote_url = '#quote';
    }
    $product_sample_url = $drawer_profile ? vpn_drawer_quote_url($drawer_profile['slug'], true) : home_url('/contact/#quote');
    $buying_profile = function_exists('vpn_packaging_current_buying_page') ? vpn_packaging_current_buying_page() : array();
    $has_buying_guide = !$drawer_profile && isset($buying_profile['file']);
    if ($has_buying_guide) {
        $product_quote_url = '#quote-form-panel';
    }
    $buying_quote_args = ($has_buying_guide || $is_nesting_gift_box_set) ? array(
        'quote_source' => $product_slug,
        'form_location' => 'product-detail',
        'current_page_url' => get_permalink($product_id),
        'form_panel_id' => $has_buying_guide ? 'quote-form-panel' : '',
    ) : array();
    $quote_context = apply_filters('custom_box_product_quote_context', array(
        'url' => $product_quote_url,
        'sample_url' => $product_sample_url,
        'form_args' => $buying_quote_args,
    ), $product_id);
    $product_quote_url = $quote_context['url'];
    $product_sample_url = $quote_context['sample_url'];
    $buying_quote_args = $quote_context['form_args'];
    $product_workshop = $quote_context['product_workshop'] ?? [];
    $workshop_images = !empty($product_workshop['images']) && function_exists('custom_box_factory_gallery_image')
        ? array_filter(array_map('custom_box_factory_gallery_image', $product_workshop['images']))
        : [];
    $factory_gallery_preview = reset($workshop_images);
    $image_id = $product ? $product->get_image_id() : 0;
    $gallery_ids = $product ? $product->get_gallery_image_ids() : array();
    $gallery_ids = array_unique(array_merge($image_id ? array($image_id) : array(), $gallery_ids));
    _prime_post_caches($gallery_ids, false, true);
    $product_gallery_ids = array_values(array_filter($gallery_ids, 'wp_attachment_is_image'));
    $short_description = $product ? apply_filters('woocommerce_short_description', $product->get_short_description()) : '';
    $primary_product_category = function_exists('custom_box_get_primary_product_category') ? custom_box_get_primary_product_category($product_id) : null;
    $products_url = function_exists('custom_box_get_products_url') ? custom_box_get_products_url() : home_url('/products/');
    $product_specs = function_exists('custom_box_get_product_specifications') ? custom_box_get_product_specifications($product_id) : array();
    $product_long_content = get_the_content();
    $product_long_content_html = $product_long_content ? apply_filters('the_content', $product_long_content) : '';
    $product_hero_bullets = get_post_meta($product_id, '_custom_box_product_hero_bullets', true);
    $product_faq_html = get_post_meta($product_id, '_custom_box_product_faq_html', true);
    $hide_auto_description_heading = (bool) get_post_meta($product_id, '_custom_box_hide_auto_description_heading', true);

    if (!is_array($product_hero_bullets)) {
        $product_hero_bullets = array();
    }

    $product_benefits = array_values(
        array_filter(
            array_map(
                static function ($benefit) {
                    return sanitize_text_field((string) $benefit);
                },
                $product_hero_bullets
            )
        )
    );

    if (empty($product_benefits) && !empty($product_specs)) {
        foreach ($product_specs as $product_spec) {
            if (empty($product_spec['label']) || empty($product_spec['value'])) {
                continue;
            }

            $product_benefits[] = sprintf(
                '%1$s: %2$s',
                sanitize_text_field((string) $product_spec['label']),
                sanitize_text_field((string) $product_spec['value'])
            );

            if (count($product_benefits) >= 4) {
                break;
            }
        }
    }

    $product_benefits = array_slice($product_benefits, 0, 4);
    $product_proof_items = array();

    foreach ($product_specs as $product_spec) {
        $spec_label = isset($product_spec['label']) ? sanitize_text_field((string) $product_spec['label']) : '';
        $spec_value = isset($product_spec['value']) ? sanitize_text_field((string) $product_spec['value']) : '';

        if (
            !$spec_label
            || !$spec_value
            || !preg_match('/minimum|moq|quantity|custom|size/i', $spec_label)
        ) {
            continue;
        }

        $product_proof_items[] = sprintf('%1$s: %2$s', $spec_label, $spec_value);

        if (count($product_proof_items) >= 2) {
            break;
        }
    }

    if (empty($product_proof_items) && $short_description) {
        $short_description_text = trim(wp_strip_all_tags($short_description));

        if ($short_description_text) {
            $product_proof_items[] = wp_trim_words($short_description_text, 24, '…');
        }
    }

    $gallery_main_id = 'product-gallery-main-' . $product_id;
    $product_specifications_id = 'product-specifications-' . $product_id;

    if ($product_long_content_html && function_exists('custom_box_enhance_blog_article_images')) {
        $product_long_content_html = custom_box_enhance_blog_article_images($product_long_content_html);
    }

    $product_long_content_output = $product_long_content_html ? wp_kses_post($product_long_content_html) : '';

    if ($is_vial_product && function_exists('custom_box_custom_vial_boxes_restore_inline_image_attributes')) {
        $product_long_content_output = custom_box_custom_vial_boxes_restore_inline_image_attributes($product_long_content_output);
        $product_long_content_output = custom_box_custom_vial_boxes_show_workshop($product_long_content_output);
    }

    $related_ids = $product ? wc_get_related_products($product_id, 8) : array();
    _prime_post_caches($related_ids, true, true);
    $related_products = array_filter(array_map('wc_get_product', $related_ids));
    $related_image_ids = array_map(static function ($related_product) {
        return $related_product->get_image_id();
    }, $related_products);
    _prime_post_caches(array_unique(array_filter($related_image_ids)), false, true);
?>

<main class="product-detail-page wc-product-detail-page">

    <section class="product-detail-hero">
        <div class="container product-detail-hero-grid product-detail-mobile-order" data-product-mobile-order>
            <div class="product-detail-content product-detail-heading" data-product-heading>
                <nav class="product-breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'custom-box-theme'); ?>">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'custom-box-theme'); ?></a>
                    <a href="<?php echo esc_url($products_url); ?>"><?php esc_html_e('Products', 'custom-box-theme'); ?></a>
                    <?php if ($primary_product_category) : ?>
                        <?php $primary_product_category_link = get_term_link($primary_product_category); ?>
                        <?php if (!is_wp_error($primary_product_category_link)) : ?>
                            <a href="<?php echo esc_url($primary_product_category_link); ?>"><?php echo esc_html($primary_product_category->name); ?></a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <span aria-current="page"><?php the_title(); ?></span>
                </nav>

                <h1><?php the_title(); ?></h1>

                <?php if (!empty($product_proof_items)) : ?>
                    <p class="product-proof-line" data-product-proof>
                        <?php foreach ($product_proof_items as $proof_index => $product_proof_item) : ?>
                            <?php if ($proof_index > 0) : ?>
                                <span class="product-proof-separator" aria-hidden="true">&middot;</span>
                            <?php endif; ?>
                            <span><?php echo esc_html($product_proof_item); ?></span>
                        <?php endforeach; ?>
                    </p>
                <?php endif; ?>

                <?php if ($short_description) : ?>
                    <div class="product-hero-short-description" data-product-short-description>
                        <?php echo wp_kses_post($short_description); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div
                class="product-detail-media product-gallery-slider"
                data-product-gallery
                data-gallery-autoplay="false"
                aria-label="<?php echo esc_attr(sprintf(__('%s image gallery', 'custom-box-theme'), get_the_title())); ?>"
            >
                <div class="product-gallery-main" id="<?php echo esc_attr($gallery_main_id); ?>">
                    <?php if (!empty($product_gallery_ids)) : ?>
                        <?php foreach ($product_gallery_ids as $gallery_index => $gallery_id) : ?>
                            <?php
                            $is_active_gallery_image = 0 === $gallery_index;
                            $gallery_alt = trim((string) get_post_meta($gallery_id, '_wp_attachment_image_alt', true));
                            $gallery_alt = $gallery_alt ? $gallery_alt : get_the_title() . ' image ' . ($gallery_index + 1);
                            $gallery_slide_id = 'product-gallery-slide-' . $product_id . '-' . $gallery_index;
                            $gallery_thumb_id = 'product-gallery-thumb-' . $product_id . '-' . $gallery_index;
                            $gallery_attributes = array(
                                'class'    => 'product-gallery-image',
                                'alt'      => $gallery_alt,
                                'loading'  => $is_active_gallery_image ? 'eager' : 'lazy',
                                'decoding' => 'async',
                                'sizes'    => '(max-width: 767px) calc(100vw - 36px), (max-width: 1200px) 45vw, 620px',
                            );

                            if ($is_active_gallery_image) {
                                $gallery_attributes['fetchpriority'] = 'high';
                            }

                            ?>
                            <div
                                id="<?php echo esc_attr($gallery_slide_id); ?>"
                                class="product-gallery-panel product-gallery-slide <?php echo $is_active_gallery_image ? 'is-active' : ''; ?>"
                                role="<?php echo count($product_gallery_ids) > 1 ? 'tabpanel' : 'group'; ?>"
                                aria-hidden="<?php echo $is_active_gallery_image ? 'false' : 'true'; ?>"
                                <?php echo $is_active_gallery_image ? '' : 'hidden'; ?>
                                <?php if (count($product_gallery_ids) > 1) : ?>
                                    aria-labelledby="<?php echo esc_attr($gallery_thumb_id); ?>"
                                <?php else : ?>
                                    aria-label="<?php echo esc_attr($gallery_alt); ?>"
                                <?php endif; ?>
                                data-gallery-slide="<?php echo esc_attr($gallery_index); ?>"
                                data-gallery-panel="<?php echo esc_attr($gallery_index); ?>"
                            >
                                <?php
                                echo wp_get_attachment_image(
                                    $gallery_id,
                                    'large',
                                    false,
                                    $gallery_attributes
                                );
                                ?>
                            </div>
                        <?php endforeach; ?>
                    <?php elseif (function_exists('wc_placeholder_img')) : ?>
                        <div
                            id="<?php echo esc_attr('product-gallery-slide-' . $product_id . '-0'); ?>"
                            class="product-gallery-panel product-gallery-slide is-active"
                            role="group"
                            aria-label="<?php echo esc_attr(get_the_title()); ?>"
                            aria-hidden="false"
                            data-gallery-slide="0"
                            data-gallery-panel="0"
                        >
                            <?php
                            echo wc_placeholder_img(
                                'woocommerce_single',
                                array(
                                    'class'         => 'product-gallery-image',
                                    'alt'           => get_the_title(),
                                    'loading'       => 'eager',
                                    'fetchpriority' => 'high',
                                    'decoding'      => 'async',
                                )
                            );
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if (count($product_gallery_ids) > 1) : ?>
                        <button
                            class="product-gallery-arrow product-gallery-prev"
                            type="button"
                            aria-label="<?php esc_attr_e('Previous product image', 'custom-box-theme'); ?>"
                            aria-controls="<?php echo esc_attr($gallery_main_id); ?>"
                            data-gallery-action="previous"
                        >
                            <i class="fas fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button
                            class="product-gallery-arrow product-gallery-next"
                            type="button"
                            aria-label="<?php esc_attr_e('Next product image', 'custom-box-theme'); ?>"
                            aria-controls="<?php echo esc_attr($gallery_main_id); ?>"
                            data-gallery-action="next"
                        >
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <?php if (count($product_gallery_ids) > 1) : ?>
                    <div class="product-gallery-strip" role="tablist" aria-label="<?php esc_attr_e('Choose a product image', 'custom-box-theme'); ?>">
                        <?php foreach ($product_gallery_ids as $gallery_index => $gallery_id) : ?>
                            <?php
                            $is_active_gallery_thumb = 0 === $gallery_index;
                            $gallery_slide_id = 'product-gallery-slide-' . $product_id . '-' . $gallery_index;
                            $gallery_thumb_id = 'product-gallery-thumb-' . $product_id . '-' . $gallery_index;
                            ?>
                            <button
                                id="<?php echo esc_attr($gallery_thumb_id); ?>"
                                class="product-gallery-thumb <?php echo $is_active_gallery_thumb ? 'is-active' : ''; ?>"
                                type="button"
                                role="tab"
                                data-gallery-index="<?php echo esc_attr($gallery_index); ?>"
                                aria-label="<?php echo esc_attr(sprintf(__('View product image %d', 'custom-box-theme'), $gallery_index + 1)); ?>"
                                aria-controls="<?php echo esc_attr($gallery_slide_id); ?>"
                                aria-selected="<?php echo $is_active_gallery_thumb ? 'true' : 'false'; ?>"
                                aria-current="<?php echo $is_active_gallery_thumb ? 'true' : 'false'; ?>"
                                tabindex="<?php echo $is_active_gallery_thumb ? '0' : '-1'; ?>"
                            >
                                <?php
                                echo wp_get_attachment_image(
                                    $gallery_id,
                                    'thumbnail',
                                    false,
                                    array(
                                        'alt'      => '',
                                        'loading'  => 'lazy',
                                        'decoding' => 'async',
                                        'sizes'    => '64px',
                                    )
                                );
                                ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="product-detail-content product-detail-summary" data-product-summary>
                <?php if (!empty($product_benefits)) : ?>
                <ul class="product-benefit-list">
                    <?php foreach ($product_benefits as $product_benefit) : ?>
                        <li><i class="fas fa-check-circle" aria-hidden="true"></i> <?php echo esc_html($product_benefit); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>

                <div class="product-detail-actions" role="group" aria-label="<?php esc_attr_e('Product quote actions', 'custom-box-theme'); ?>">
                    <a href="<?php echo esc_url($product_quote_url); ?>" class="btn-primary" data-product-primary-action><?php echo $has_buying_guide ? esc_html__('Request a Quote or Sample', 'custom-box-theme') : esc_html__('Request Custom Packaging Quote', 'custom-box-theme'); ?></a>
                    <?php if (!$has_buying_guide) : ?>
                        <a href="<?php echo esc_url($product_sample_url); ?>" class="btn-outline" data-product-secondary-action><?php esc_html_e('Discuss a Structural Sample', 'custom-box-theme'); ?></a>
                    <?php endif; ?>
                </div>
                <?php if ($factory_gallery_preview) : ?>
                    <a class="vpn-factory-preview" href="#manufacturing-workshop">
                        <img src="<?php echo esc_url($factory_gallery_preview['url']); ?>" alt="" width="54" height="36" loading="lazy" decoding="async">
                        <strong><?php esc_html_e('See Our Workshop', 'custom-box-theme'); ?></strong>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if (!empty($product_specs) && (!$is_nesting_gift_box_set || !str_contains($product_long_content_output, 'id="set-specifications"'))) : ?>
        <section class="product-specifications-section">
            <div class="container">
                <details
                    class="product-spec-card product-spec-card-wide product-specifications-disclosure"
                    data-product-specifications
                    data-mobile-collapsed
                    open
                >
                    <summary class="product-specifications-summary">
                        <?php esc_html_e('Specifications', 'custom-box-theme'); ?>
                    </summary>
                    <div id="<?php echo esc_attr($product_specifications_id); ?>" class="product-specifications-content">
                        <dl class="product-specification-list">
                            <?php foreach ($product_specs as $product_spec) : ?>
                                <?php
                                $spec_label = isset($product_spec['label']) ? trim((string) $product_spec['label']) : '';
                                $spec_value = isset($product_spec['value']) ? trim((string) $product_spec['value']) : '';

                                if (!$spec_label || !$spec_value) {
                                    continue;
                                }
                                ?>
                                <div class="product-specification-row">
                                    <dt><span><?php echo esc_html($spec_label); ?></span></dt>
                                    <dd><strong><?php echo esc_html($spec_value); ?></strong></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                </details>
            </div>
        </section>
    <?php endif; ?>

    <section class="product-detail-overview product-story-section">
        <div class="container">
            <div class="product-detail-description product-content-body blog-content blog-article-content">
                <?php if (!$product_long_content_html && !$hide_auto_description_heading) : ?>
                    <h2><?php echo esc_html(get_the_title()); ?> That Balance Presentation and Function</h2>
                <?php endif; ?>
                <?php if ($product_long_content_output) : ?>
                    <?php echo $product_long_content_output; ?>
                <?php else : ?>
                    <p>
                        This product can be customized by size, material, printing method, finishing option, and order quantity.
                        Share your artwork or packaging idea and our team will prepare a clear quote for production.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ($product_faq_html) : ?>
        <?php echo wp_kses_post($product_faq_html); ?>
    <?php endif; ?>

    <?php
    if ($workshop_images) {
        get_template_part('template-parts/factory-gallery', null, [
            'context' => $product_workshop, 'images' => $workshop_images, 'quote_url' => $product_quote_url,
        ]);
    }
    $quote_product_title = get_the_title();
    $quote_heading_prefix = 0 === stripos($quote_product_title, 'Custom ')
        ? 'Request a Quote for Your'
        : 'Request a Quote for Your Custom';
    ?>
    <section class="product-quote-intro">
        <div class="container">
            <h2><?php echo esc_html($quote_heading_prefix); ?><br><?php echo esc_html($quote_product_title); ?> Today</h2>
        </div>
    </section>

    <?php get_template_part('template-parts/home/quote-form', null, $drawer_profile ? array(
        'product_value' => $drawer_profile['name'], 'quote_source' => 'drawer_boxes',
        'form_location' => 'drawer-product', 'current_page_url' => get_permalink($product_id),
    ) : $buying_quote_args); ?>

    <section class="product-workflow-band">
        <div class="container product-workflow-inner">
            <div class="product-workflow-heading">
                <span>How We Work</span>
                <strong>Your Packaging Order Happens Here</strong>
            </div>
            <div class="product-workflow-steps">
                <div><i class="fas fa-ruler-combined"></i><span>Pick Your Size</span></div>
                <div><i class="fas fa-palette"></i><span>Finalize Design</span></div>
                <div><i class="fas fa-print"></i><span>Start Printing</span></div>
                <div><i class="fas fa-box"></i><span>QC, Packed & Shipped</span></div>
                <div><i class="fas fa-truck"></i><span>Track & Receive</span></div>
            </div>
        </div>
    </section>

    <?php if (!empty($related_ids)) : ?>
        <section class="product-related-section">
            <div class="container">
                <div class="product-related-header">
                    <span>Packaging Catalog</span>
                    <h2>Related Packaging Solutions You May Need</h2>
                    <p>Explore similar custom packaging options that can support your product line, campaign, or next bulk order.</p>
                </div>
                <div class="product-related-grid">
                    <?php foreach ($related_products as $index => $related_product) : ?>
                        <?php
                        $related_id = $related_ids[$index];
                        $related_image_id = (int) $related_image_ids[$index];
                        $related_image_path = $related_image_id ? get_attached_file($related_image_id) : '';
                        $related_image_url = $related_image_id ? wp_get_attachment_url($related_image_id) : '';
                        $related_image_size = ($related_image_path && is_file($related_image_path))
                            ? wp_getimagesize($related_image_path)
                            : false;

                        if (!$related_image_url || !$related_image_size) {
                            $related_image_path = get_template_directory() . '/assets/images/Cardboard-Packaging.webp';
                            $related_image_url = get_template_directory_uri() . '/assets/images/Cardboard-Packaging.webp';
                            $related_image_size = wp_getimagesize($related_image_path);
                        }
                        ?>
                        <a class="product-category-card product-related-card" href="<?php echo esc_url(get_permalink($related_id)); ?>">
                            <span class="product-category-card-image product-related-image">
                                <img
                                    src="<?php echo esc_url($related_image_url); ?>"
                                    alt=""
                                    width="<?php echo esc_attr(!empty($related_image_size[0]) ? (int) $related_image_size[0] : 506); ?>"
                                    height="<?php echo esc_attr(!empty($related_image_size[1]) ? (int) $related_image_size[1] : 277); ?>"
                                    loading="lazy"
                                    decoding="async"
                                    sizes="(max-width: 379px) calc(100vw - 36px), (max-width: 767px) calc(50vw - 28px), 260px"
                                >
                            </span>
                            <span class="product-category-card-title product-related-title"><?php echo esc_html($related_product->get_name()); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($quote_context['footer_brief'])) : ?>
        <section class="about-cta" aria-labelledby="home-quote-cta-title">
            <div class="container">
                <div class="about-content">
                    <h2 id="home-quote-cta-title">Request a Quote for Your Packaging Order</h2>
                    <p><?php echo esc_html($quote_context['footer_brief']); ?></p>
                    <div class="about-buttons">
                        <a href="<?php echo esc_url($product_quote_url); ?>" class="btn-primary">Request a Factory Quote</a>
                        <a href="<?php echo esc_url(home_url('/catalog/')); ?>" class="btn-outline">Browse the Catalog</a>
                    </div>
                </div>
            </div>
        </section>
    <?php else : ?>
        <?php get_template_part('template-parts/home/footer-cta'); ?>
    <?php endif; ?>

</main>

<?php
endwhile;

if (!empty($quote_context['footer_brief']) && !empty($quote_context['mobile_url'])) {
    get_footer(null, ['archive_quote_url' => $quote_context['mobile_url']]);
} else {
    get_footer();
}
