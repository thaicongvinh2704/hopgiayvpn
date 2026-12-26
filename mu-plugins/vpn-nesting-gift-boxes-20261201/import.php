<?php
/** Import the approved WooCommerce nesting gift box set. */

defined('ABSPATH') || exit;

function vpn_nesting_release_check($result, string $message) {
    if (is_wp_error($result)) {
        throw new RuntimeException($message . ' ' . $result->get_error_message());
    }
    if (!$result) {
        throw new RuntimeException($message);
    }
    return $result;
}

function vpn_nesting_release_body(string $category_url): string {
    $workshop = 'assets/images/supplier-factory-20261015/';
    $assembly = 'assets/images/pizza-box-landing/vpn-box-assembly-floor-800.webp';
    foreach ([$workshop . 'vpn-factory-tour-printing-floor-41s-640.webp',
        $workshop . 'vpn-factory-tour-printing-floor-41s-1280.webp',
        $workshop . 'vpn-factory-box-finishing-20261009.webp', $assembly] as $asset) {
        vpn_nesting_release_check(is_readable(trailingslashit(get_template_directory()) . $asset), 'Missing factory photo ' . $asset);
    }

    $theme_url = trailingslashit(get_template_directory_uri());
    $template = vpn_nesting_release_check(file_get_contents(__DIR__ . '/product.html'), 'The approved product description is missing.');
    $body = wp_kses_post(trim(strtr($template, [
        '{{FACTORY_ASSETS}}' => esc_url($theme_url . $workshop),
        '{{ASSEMBLY_IMAGE}}' => esc_url($theme_url . $assembly),
        '{{FACTORY_PAGE}}' => esc_url(home_url('/about/#about-factory')),
        '{{CATEGORY_PAGE}}' => esc_url($category_url),
    ])));
    vpn_nesting_release_check(
        substr_count($body, '<img ') === 2 && substr_count($body, 'scope="row"') === 7
        && str_contains($body, 'id="set-specifications"') && !str_contains($body, '{{'),
        'The approved product description is incomplete.'
    );
    return $body;
}

function vpn_nesting_release_attachment(array $image, int $product_id): int {
    $source = __DIR__ . '/webp/' . $image['source'];
    $filename = 'nesting-gift-box-set-' . $image['key'] . '.webp';
    $matches = get_posts([
        'post_type' => 'attachment', 'post_status' => 'inherit', 'post_parent' => $product_id,
        'meta_key' => '_vpn_nesting_artwork', 'meta_value' => $image['key'],
        'numberposts' => 2, 'fields' => 'ids',
    ]);
    vpn_nesting_release_check(count($matches) <= 1, 'Duplicate gallery image ' . $image['key']);
    if ($matches) {
        $id = (int) $matches[0];
        $original = wp_get_original_image_path($id) ?: get_attached_file($id);
        vpn_nesting_release_check(
            $original && is_file($original) && hash_file('sha256', $original) === $image['sha256'],
            'The existing gallery image differs from the approved file ' . $image['key']
        );
    } else {
        $upload = wp_get_upload_dir();
        vpn_nesting_release_check(empty($upload['error']), 'The WordPress uploads directory is unavailable.');
        $relative = 'vpn-nesting-gift-boxes-20261201/' . $filename;
        $target = trailingslashit($upload['basedir']) . $relative;
        vpn_nesting_release_check(wp_mkdir_p(dirname($target)), 'Cannot create the gallery uploads directory.');
        if (is_file($target)) {
            vpn_nesting_release_check(hash_file('sha256', $target) === $image['sha256'], 'A different image exists at ' . $relative);
        } else {
            $temporary = vpn_nesting_release_check(wp_tempnam($target, dirname($target)), 'Cannot prepare the gallery upload.');
            try {
                vpn_nesting_release_check(copy($source, $temporary) && rename($temporary, $target), 'Cannot copy gallery image ' . $filename);
            } finally {
                if (is_file($temporary)) {
                    wp_delete_file($temporary);
                }
            }
        }
        $id = (int) vpn_nesting_release_check(wp_insert_attachment([
            'post_parent' => $product_id,
            'post_status' => 'inherit',
            'post_mime_type' => 'image/webp',
            'post_title' => $image['title'],
            'post_excerpt' => $image['title'],
            'meta_input' => ['_vpn_nesting_artwork' => $image['key']],
        ], $target, $product_id, true), 'Cannot register gallery image ' . $filename);
    }
    if (!wp_get_attachment_metadata($id)) {
        $attached_file = vpn_nesting_release_check(get_attached_file($id), 'Missing gallery image path ' . $image['key']);
        wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $attached_file));
    }
    update_post_meta($id, '_wp_attachment_image_alt', $image['alt']);
    vpn_nesting_release_check(wp_attachment_is_image($id) && !empty(wp_get_attachment_metadata($id)['width']),
        'Cannot verify gallery image ' . $image['key']);
    return $id;
}

function vpn_publish_nesting_gift_box_release(): array {
    vpn_nesting_release_check(class_exists('WC_Product_Simple') && defined('RANK_MATH_VERSION') && taxonomy_exists('product_cat'),
        'Activate WooCommerce and Rank Math before publishing.');
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $manifest = json_decode(file_get_contents(__DIR__ . '/product.json'), true, 512, JSON_THROW_ON_ERROR);
    $category_data = $manifest['category'];
    $product_data = $manifest['product'];
    foreach ($manifest['images'] as $image) {
        $source = __DIR__ . '/webp/' . $image['source'];
        vpn_nesting_release_check(is_file($source) && hash_file('sha256', $source) === $image['sha256'],
            'The approved image file is missing or changed ' . $image['source']);
    }
    $parent = vpn_nesting_release_check(get_term_by('slug', 'rigid-boxes', 'product_cat'), 'The Rigid Boxes category is missing.');
    $lid_base = vpn_nesting_release_check(get_term_by('slug', 'lid-and-base-boxes', 'product_cat'), 'The Lid and Base Boxes category is missing.');
    $category = get_term_by('slug', $category_data['slug'], 'product_cat');
    if ($category) {
        vpn_nesting_release_check(get_term_meta($category->term_id, '_vpn_nesting_assortment', true) === 'v1'
            && (int) $category->parent === (int) $parent->term_id, 'The nesting category slug already belongs to a different category.');
    }

    global $wpdb;
    $matches = $wpdb->get_col($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'product' AND post_name IN (%s, %s)",
        $product_data['slug'], $product_data['slug'] . '__trashed'
    ));
    vpn_nesting_release_check(is_array($matches) && !$wpdb->last_error && count($matches) <= 1, 'Cannot verify ownership of the product slug.');
    $product_id = $matches ? (int) $matches[0] : 0;
    if ($product_id) {
        $post = get_post($product_id);
        vpn_nesting_release_check($post && in_array($post->post_status, ['draft', 'publish'], true)
            && $post->post_name === $product_data['slug']
            && get_post_meta($product_id, '_vpn_nesting_assortment', true) === 'v1',
            'The nesting product slug already belongs to a different or retired product.');
    }
    if (!$category) {
        $created = vpn_nesting_release_check(wp_insert_term($category_data['name'], 'product_cat', [
            'slug' => $category_data['slug'], 'parent' => (int) $parent->term_id, 'description' => $category_data['intro'],
        ]), 'Cannot create the nesting gift box category.');
        add_term_meta((int) $created['term_id'], '_vpn_nesting_assortment', 'v1', true);
        $category = vpn_nesting_release_check(get_term((int) $created['term_id'], 'product_cat'), 'Cannot load the nesting gift box category.');
    }
    $category_id = (int) $category->term_id;
    $category_url = vpn_nesting_release_check(get_term_link($category), 'Cannot load the nesting gift box category link.');
    $body = vpn_nesting_release_body($category_url);

    if (!$product_id) {
        $product_id = (int) vpn_nesting_release_check(wp_insert_post([
            'post_type' => 'product', 'post_status' => 'draft',
            'post_name' => $product_data['slug'], 'post_title' => $product_data['name'],
            'meta_input' => ['_vpn_nesting_assortment' => 'v1'],
        ], true), 'Cannot create the nesting gift box set.');
    }
    vpn_nesting_release_check(get_post_field('post_name', $product_id) === $product_data['slug'], 'WordPress changed the approved product slug.');

    $images = [];
    foreach ($manifest['images'] as $image) {
        $images[] = vpn_nesting_release_attachment($image, $product_id);
    }
    vpn_nesting_release_check(count(array_unique($images)) === 5, 'The product requires five different gallery images.');
    $product = new WC_Product_Simple($product_id);
    $product->set_name($product_data['name']);
    $product->set_slug($product_data['slug']);
    $product->set_description($body);
    $product->set_short_description($product_data['intro']);
    $product->set_catalog_visibility('visible');
    $product->set_reviews_allowed(false);
    $product->set_image_id($images[0]);
    $product->set_gallery_image_ids(array_slice($images, 1));
    $product->set_category_ids([$category_id, (int) $parent->term_id, (int) $lid_base->term_id]);
    $product->save();

    $specifications = [];
    foreach ($product_data['specifications'] as $label => $value) {
        $specifications[] = ['label' => $label, 'value' => $value];
    }
    update_post_meta($product_id, '_custom_box_product_specs', $specifications);
    update_post_meta($product_id, '_vpn_visual_status', 'AI-generated design preview');
    update_post_meta($product_id, 'rank_math_primary_product_cat', $category_id);
    update_term_meta($category_id, 'thumbnail_id', $images[0]);
    vpn_nesting_release_check(wp_update_term($category_id, 'product_cat', ['description' => $category_data['intro']]), 'Cannot save the nesting category description.');
    foreach (['title' => 'rank_math_title', 'description' => 'rank_math_description', 'keyword' => 'rank_math_focus_keyword'] as $field => $key) {
        update_post_meta($product_id, $key, $product_data[$field]);
        update_term_meta($category_id, $key, $category_data[$field]);
        vpn_nesting_release_check(get_post_meta($product_id, $key, true) === $product_data[$field]
            && get_term_meta($category_id, $key, true) === $category_data[$field], 'Cannot verify the saved search metadata ' . $key);
    }

    $stored = wc_get_product($product_id);
    vpn_nesting_release_check($stored && $stored->get_description('edit') === $body
        && array_map('intval', array_merge([$stored->get_image_id()], $stored->get_gallery_image_ids())) === $images
        && in_array($category_id, $stored->get_category_ids(), true)
        && (int) get_term_meta($category_id, 'thumbnail_id', true) === $images[0], 'Cannot verify the saved details, gallery or category.');
    if ($stored->get_status() !== 'publish') {
        $stored->set_status('publish');
        $stored->save();
    }
    vpn_nesting_release_check(get_post_status($product_id) === 'publish', 'The product was not published.');
    wc_delete_product_transients($product_id);

    return [
        'product_id' => $product_id, 'category_id' => $category_id, 'media_ids' => $images,
        'product_url' => get_permalink($product_id), 'category_url' => $category_url,
    ];
}
