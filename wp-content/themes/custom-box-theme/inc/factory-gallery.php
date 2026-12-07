<?php
/**
 * Contextual workshop images for selected commercial pages.
 * Attachment IDs are checked against filenames so the bundled assets also work
 * when the theme is deployed to a WordPress database with different media IDs.
 */
defined('ABSPATH') || exit;

function custom_box_factory_gallery_catalog(): array {
    static $catalog = null;
    if (null === $catalog) {
        $path = get_template_directory() . '/inc/factory-gallery-20261009.json';
        $catalog = is_readable($path) ? json_decode(file_get_contents($path), true) : array();
        $catalog = is_array($catalog) ? $catalog : array();
    }
    return $catalog;
}

function custom_box_factory_gallery_context(): array {
    if (is_admin() || is_feed() || is_search() || is_404()) {
        return array();
    }
    if (!is_tax('product_cat') || 1 !== max(1, (int) get_query_var('paged'), (int) get_query_var('page'))) {
        return array();
    }
    $term = get_queried_object();
    $contexts = array(
        'folding-carton-boxes' => array(
            'title' => 'Printing and Converting Equipment',
            'description' => 'Folding carton planning starts with your dieline, artwork, material and finish. Discuss these production stages with our team and approve the carton construction before placing a bulk order.',
            'images' => array('printing', 'laminating', 'die-cutting'),
        ),
        'rigid-boxes' => array(
            'title' => 'Inside the VPN Packaging Workshop in Vietnam',
            'description' => 'See the production floor, paper cutting equipment, box finishing workstations and carton storage at our Ho Chi Minh City workshop.',
            'images' => array('production-floor-overview', 'factory-aerial', 'finishing', 'cutting', 'printing', 'storage'),
        ),
        'drawer-boxes' => array(
            'title' => 'Cutting, Box Finishing and Carton Storage',
            'description' => 'Discuss your drawer, sleeve and insert layout alongside the material and finishing choices. Our team can review your product dimensions and prepare the sample plan for your packaging project.',
            'images' => array('die-cutting', 'finishing', 'storage'),
        ),
        'bakery-packaging-boxes' => array(
            'title' => 'Printing and Die-Cutting at the VPN Workshop',
            'description' => 'See equipment in our paper-packaging workshop. For a bakery box order, tell us whether the box will touch the food, what goes inside and how it will be packed. We can review the material and construction with you.',
            'images' => array('printing', 'die-cutting'),
        ),
        'cosmetic-paper-boxes' => array(
            'title' => 'Printing and Finishing at the VPN Workshop',
            'description' => 'These photos show our paper-packaging workshop. Review colour and fine print on the actual board, and check the fit of the filled bottle or jar before approving your cosmetic carton.',
            'images' => array('printing', 'finishing'),
        ),
        'perfume-packaging-boxes' => array(
            'title' => 'Inside the VPN Paper Packaging Workshop',
            'description' => 'See the production floor, offset printing press and box finishing stations at our workshop in Ho Chi Minh City, Vietnam.',
            'images' => array('printing-floor-overview', 'factory-aerial', 'production-floor-overview', 'printing', 'cutting', 'die-cutting', 'laminating', 'finishing', 'storage'),
        ),
        'bird-nest-packaging-boxes' => array(
            'title' => 'Box Finishing and Carton Storage at the VPN Workshop',
            'description' => 'These photos show our paper-packaging workshop. For a bird’s nest gift set, review the sample with the sealed jars inside and confirm how many finished gift boxes fit in the shipping carton.',
            'images' => array('finishing', 'storage'),
        ),
    );
    return isset($term->slug, $contexts[$term->slug]) ? $contexts[$term->slug] : array();
}

function custom_box_factory_gallery_attachment_id(array $image): int {
    $id = (int) ($image['media_id'] ?? 0);
    if ($id && 'attachment' === get_post_type($id) && wp_basename((string) get_attached_file($id)) === ($image['media_filename'] ?? '')) {
        return $id;
    }
    return 0;
}

function custom_box_factory_gallery_image(string $key): array {
    $catalog = custom_box_factory_gallery_catalog();
    if (empty($catalog[$key])) {
        return array();
    }
    $image = $catalog[$key];
    $id = custom_box_factory_gallery_attachment_id($image);
    if ($id) {
        $image['url'] = wp_get_attachment_image_url($id, 'full');
        $image['html'] = wp_get_attachment_image($id, 'medium_large', false, array(
            'alt' => $image['alt'],
            'class' => 'vpn-factory-gallery__image',
            'loading' => 'lazy',
            'decoding' => 'async',
            'sizes' => '(max-width: 639px) calc(100vw - 40px), (max-width: 959px) calc(50vw - 40px), 380px',
        ));
    } else {
        $relative = '/assets/images/' . ($image['folder'] ?? 'factory-20261009/') . wp_basename($image['file']);
        if (!is_readable(get_template_directory() . $relative)) {
            return array();
        }
        $image['url'] = get_template_directory_uri() . $relative;
        $image['html'] = sprintf(
            '<img class="vpn-factory-gallery__image" src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">',
            esc_url($image['url']), esc_attr($image['alt']), (int) $image['width'], (int) $image['height']
        );
    }
    return !empty($image['html']) && !empty($image['url']) ? $image : array();
}

function custom_box_render_factory_gallery(string $quote_url = ''): void {
    $context = custom_box_factory_gallery_context();
    if (!$context) {
        return;
    }
    $images = array_filter(array_map('custom_box_factory_gallery_image', $context['images']));
    if (!$images) {
        return;
    }
    get_template_part('template-parts/factory-gallery', null, array('context' => $context, 'images' => $images, 'quote_url' => $quote_url));
}

function custom_box_enqueue_factory_gallery(): void {
    if (!custom_box_factory_gallery_context()) {
        return;
    }
    $relative = '/assets/css/factory-gallery.css';
    wp_enqueue_style('vpn-factory-gallery', get_template_directory_uri() . $relative, array('main-style'), (string) filemtime(get_template_directory() . $relative));
}
add_action('wp_enqueue_scripts', 'custom_box_enqueue_factory_gallery', 30);
