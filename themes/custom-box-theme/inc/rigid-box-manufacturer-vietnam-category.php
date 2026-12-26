<?php
/**
 * SEO, AIO/GEO content and deploy sync for the Rigid Boxes category.
 */

defined('ABSPATH') || exit;

function custom_box_rigid_box_manufacturer_vietnam_category_data(): array {
    return array(
        'slug'             => 'rigid-boxes',
        'term_name'        => 'Rigid Boxes',
        'archive_title'    => 'Custom Rigid Boxes from Vietnam',
        'seo_title'        => 'Rigid Box Manufacturer in Vietnam | VPN Packaging',
        'seo_description'  => 'VPN makes custom rigid boxes in Ho Chi Minh City, Vietnam. Compare lift-off, magnetic and drawer boxes, then plan inserts, samples and export packing.',
        'focus_keyword'    => 'rigid box manufacturer in vietnam',
        'hero_eyebrow'     => 'Made in Vietnam · Custom wrapped packaging',
        'hero_description' => 'VPN makes custom rigid boxes in Ho Chi Minh City, Vietnam for retail brands, gift sets and importers. Choose a lift-off lid, magnetic closure or sliding tray.',
        'hero_proof_points' => array('Fitted inserts', 'Custom paper wraps and finishes', 'Sample approval before production'),
        'reference_moq'    => '1,000 boxes',
        'sample_days'      => '7–15 days',
        'production_days'  => '7–45 days',
        'hero_alt'         => 'Custom navy rigid gift box manufactured in Vietnam with silver logo',
        'hero_image'       => array(
            'base'     => 'custom-rigid-gift-box-1',
            'relative' => '2026/05/custom-rigid-gift-box-1.webp',
            'alt'      => 'Custom navy rigid gift box manufactured in Vietnam with silver logo',
            'title'    => 'Custom Navy Rigid Gift Box',
            'caption'  => 'Custom navy rigid gift box with a premium wrapped paperboard structure and silver logo.',
        ),
        'primary_cta'      => array(
            'label' => 'Request a Rigid Box Quote',
            'url'   => home_url('/custom-packaging-boxes-manufacturer/#factory-quote'),
        ),
        'secondary_cta'    => array(
            'label' => 'Browse Rigid Box Designs',
            'url'   => '#rigid-box-products',
        ),
        'catalog_examples' => array(
            'custom-emerald-lid-base-rigid-gift-box' => array(
                'label'      => 'Lift-off lid',
                'detail'     => 'Two pieces · Shaped insert',
                'structure'  => 'Two-piece lid and base',
                'category'   => 'lid-and-base-boxes',
                'use'        => 'Choose a separate lid when you want the whole set visible once it lifts off. The emerald design has a fitted, velvet-lined compartment tray.',
                'sample'     => 'Lift the lid from both sides and check that the gap around the box is even and the products stay seated.',
                'example'    => 'View the emerald two-piece box',
            ),
            'custom-white-magnetic-gift-box-black-foam-insert' => array(
                'label'      => 'Magnetic closure',
                'detail'     => 'Hinged lid · Fitted foam',
                'structure'  => 'Magnetic closure',
                'category'   => 'magnetic-closure-boxes',
                'use'        => 'Choose a hinged lid to present a gift set in one view. The white design uses a fitted black foam insert.',
                'sample'     => 'Close the box with the tallest item in place. Check hinge movement, front-edge alignment and magnet engagement.',
                'example'    => 'View the white magnetic box',
            ),
            'custom-orange-drawer-gift-box-navy-tray-ribbon-pull' => array(
                'label'      => 'Sliding drawer',
                'detail'     => 'Sleeve and tray · Ribbon pull',
                'structure'  => 'Rigid drawer box',
                'category'   => 'drawer-boxes',
                'use'        => 'Choose a sliding tray for accessories or small gift sets. The orange sleeve houses a navy tray with a ribbon pull.',
                'sample'     => 'Slide the loaded tray open, check its resistance and remove each item without tipping the tray.',
                'example'    => 'View the orange drawer box',
            ),
        ),
        'faqs'             => array(
            array(
                'question' => 'Can I start a rigid box project without a dieline?',
                'answer'   => 'Yes. Send a dimensioned drawing or a physical product sample, the packed weight and preferred opening. VPN can develop a production layout for sample approval.',
            ),
            array(
                'question' => 'Can one rigid box hold different product sets?',
                'answer'   => 'Share the dimensions, weight and arrangement of every set. We can review a shared outer box with different inserts if each packed configuration has enough clearance and holds its contents securely.',
            ),
            array(
                'question' => 'Can a rigid gift box be used as the shipping carton?',
                'answer'   => 'For parcel or export orders, review the presentation box, protective packing and outer shipping carton together. Confirm the units per carton, packing orientation and any transit test on the complete packed unit.',
            ),
        ),
    );
}

function custom_box_rigid_catalog_example_url(string $slug, int $term_id): string {
    $post = get_page_by_path($slug, OBJECT, 'product');
    if (!$post instanceof WP_Post || 'publish' !== $post->post_status || !has_term($term_id, 'product_cat', $post)) {
        return '';
    }

    return (string) get_permalink($post);
}

function custom_box_rigid_catalog_card_detail(WC_Product $product, array $examples): string {
    $example = $examples[$product->get_slug()] ?? array();
    if ($example) {
        return $example['detail'];
    }

    $specs = get_post_meta($product->get_id(), '_custom_box_product_specs', true);
    foreach (is_array($specs) ? $specs : array() as $spec) {
        if ('box type' !== strtolower(trim($spec['label'] ?? ''))) {
            continue;
        }

        foreach (explode(' / ', wp_strip_all_tags($spec['value'] ?? '')) as $value) {
            $type = trim($value);
            if ($type && 0 !== strcasecmp($type, $product->get_name())) {
                return $type;
            }
        }
    }

    return '';
}

add_action('wp_enqueue_scripts', static function (): void {
    if (!custom_box_is_rigid_box_manufacturer_vietnam_category()) {
        return;
    }

    $file = '/assets/css/rigid-box-category.css';
    wp_enqueue_style(
        'vpn-rigid-box-category',
        get_template_directory_uri() . $file,
        array('product-archive-fix-style'),
        (string) filemtime(get_template_directory() . $file)
    );
}, 35);

function custom_box_is_rigid_box_manufacturer_vietnam_category($term = null): bool {
    if (null === $term) {
        if (!function_exists('is_product_category') || !is_product_category()) {
            return false;
        }

        $term = get_queried_object();
    }

    return $term
        && !is_wp_error($term)
        && isset($term->taxonomy, $term->slug)
        && 'product_cat' === $term->taxonomy
        && 'rigid-boxes' === $term->slug;
}

function custom_box_rigid_box_manufacturer_vietnam_category_url(): string {
    $term = get_term_by('slug', 'rigid-boxes', 'product_cat');
    $url = $term && !is_wp_error($term) ? get_term_link($term) : '';

    return !is_wp_error($url) && $url ? $url : home_url('/products/rigid-boxes/');
}

function custom_box_find_rigid_box_manufacturer_vietnam_hero_attachment(): int {
    global $wpdb;

    $data = custom_box_rigid_box_manufacturer_vietnam_category_data();
    $image = $data['hero_image'];
    $like = '%' . $wpdb->esc_like($image['base']) . '%';
    $candidate_ids = $wpdb->get_col($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id ASC",
        $like
    ));

    foreach ($candidate_ids as $candidate_id) {
        $attached_file = (string) get_post_meta((int) $candidate_id, '_wp_attached_file', true);
        if ($image['base'] === pathinfo(wp_basename($attached_file), PATHINFO_FILENAME)) {
            return (int) $candidate_id;
        }
    }

    $uploads = wp_upload_dir();
    if (!empty($uploads['error'])) {
        return 0;
    }

    $upload_path = trailingslashit($uploads['basedir']) . $image['relative'];
    $bundle_path = get_template_directory()
        . '/inc/product-sample-deploy-assets/uploads/'
        . $image['relative'];

    if (!file_exists($upload_path) && file_exists($bundle_path)) {
        if (!wp_mkdir_p(dirname($upload_path)) || !copy($bundle_path, $upload_path)) {
            return 0;
        }
    }

    if (!file_exists($upload_path)) {
        return 0;
    }

    $filetype = wp_check_filetype(wp_basename($upload_path), null);
    $attachment_id = wp_insert_attachment(
        array(
            'post_mime_type' => $filetype['type'],
            'post_title'     => $image['title'],
            'post_content'   => '',
            'post_excerpt'   => $image['caption'],
            'post_status'    => 'inherit',
        ),
        $upload_path,
        0,
        true
    );

    if (is_wp_error($attachment_id)) {
        return 0;
    }

    update_post_meta((int) $attachment_id, '_wp_attached_file', $image['relative']);
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $metadata = wp_generate_attachment_metadata((int) $attachment_id, $upload_path);
    if (!is_wp_error($metadata) && !empty($metadata)) {
        wp_update_attachment_metadata((int) $attachment_id, $metadata);
    }

    return (int) $attachment_id;
}

function custom_box_update_rigid_box_manufacturer_vietnam_hero_attachment(int $attachment_id): void {
    if (!$attachment_id) {
        return;
    }

    $image = custom_box_rigid_box_manufacturer_vietnam_category_data()['hero_image'];
    wp_update_post(array(
        'ID'           => $attachment_id,
        'post_title'   => $image['title'],
        'post_excerpt' => $image['caption'],
    ));
    update_post_meta($attachment_id, '_wp_attachment_image_alt', $image['alt']);
}

function custom_box_rigid_box_manufacturer_vietnam_category_is_complete($term, array &$failures = array()): bool {
    $data = custom_box_rigid_box_manufacturer_vietnam_category_data();

    if (!$term || is_wp_error($term)) {
        $failures[] = 'target category';
        return false;
    }

    if ($data['term_name'] !== $term->name) {
        $failures[] = 'category name';
    }

    if ($data['hero_description'] !== $term->description) {
        $failures[] = 'category description';
    }

    $expected_meta = array(
        'rank_math_title'         => $data['seo_title'],
        'rank_math_description'   => $data['seo_description'],
        'rank_math_focus_keyword' => $data['focus_keyword'],
        'rank_math_canonical_url' => custom_box_rigid_box_manufacturer_vietnam_category_url(),
    );

    foreach ($expected_meta as $key => $value) {
        if ($value !== (string) get_term_meta((int) $term->term_id, $key, true)) {
            $failures[] = $key;
        }
    }

    $thumbnail_id = (int) get_term_meta((int) $term->term_id, 'thumbnail_id', true);
    $attached_file = $thumbnail_id ? (string) get_post_meta($thumbnail_id, '_wp_attached_file', true) : '';
    $image = $data['hero_image'];

    if (!$thumbnail_id || $image['base'] !== pathinfo(wp_basename($attached_file), PATHINFO_FILENAME)) {
        $failures[] = 'category hero image';
    } elseif (
        $image['alt'] !== (string) get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true)
        || $image['title'] !== (string) get_post_field('post_title', $thumbnail_id)
        || $image['caption'] !== (string) get_post_field('post_excerpt', $thumbnail_id)
    ) {
        $failures[] = 'category hero image metadata';
    }

    return empty($failures);
}

function custom_box_sync_rigid_box_manufacturer_vietnam_category(): void {
    if (!taxonomy_exists('product_cat')) {
        return;
    }

    $data = custom_box_rigid_box_manufacturer_vietnam_category_data();
    $version = '2026-12-05.1';
    $version_option = 'custom_box_rigid_box_manufacturer_vietnam_category_sync_version';
    $term = get_term_by('slug', $data['slug'], 'product_cat');
    $failures = array();

    if (
        $version === (string) get_option($version_option)
        && custom_box_rigid_box_manufacturer_vietnam_category_is_complete($term, $failures)
    ) {
        return;
    }

    $failures = array();

    if (!$term || is_wp_error($term)) {
        delete_option($version_option);
        custom_box_set_rigid_box_manufacturer_vietnam_category_notice('warning', array('target category'));
        return;
    }

    $updated = wp_update_term(
        (int) $term->term_id,
        'product_cat',
        array(
            'name'        => $data['term_name'],
            'description' => $data['hero_description'],
        )
    );

    if (is_wp_error($updated)) {
        delete_option($version_option);
        custom_box_set_rigid_box_manufacturer_vietnam_category_notice('warning', array('category update: ' . $updated->get_error_message()));
        return;
    }

    update_term_meta((int) $term->term_id, 'rank_math_title', $data['seo_title']);
    update_term_meta((int) $term->term_id, 'rank_math_description', $data['seo_description']);
    update_term_meta((int) $term->term_id, 'rank_math_focus_keyword', $data['focus_keyword']);
    update_term_meta((int) $term->term_id, 'rank_math_canonical_url', custom_box_rigid_box_manufacturer_vietnam_category_url());

    $thumbnail_id = custom_box_find_rigid_box_manufacturer_vietnam_hero_attachment();
    if (!$thumbnail_id) {
        delete_option($version_option);
        custom_box_set_rigid_box_manufacturer_vietnam_category_notice('warning', array('category hero image'));
        return;
    }

    custom_box_update_rigid_box_manufacturer_vietnam_hero_attachment($thumbnail_id);
    update_term_meta((int) $term->term_id, 'thumbnail_id', $thumbnail_id);

    clean_term_cache((int) $term->term_id, 'product_cat');
    $term = get_term((int) $term->term_id, 'product_cat');

    if (custom_box_rigid_box_manufacturer_vietnam_category_is_complete($term, $failures)) {
        update_option($version_option, $version, false);
        custom_box_set_rigid_box_manufacturer_vietnam_category_notice(
            'success',
            array(),
            array(
                'term_id'       => (int) $term->term_id,
                'product_count' => (int) $term->count,
                'thumbnail_id'  => $thumbnail_id,
            )
        );
        return;
    }

    delete_option($version_option);
    custom_box_set_rigid_box_manufacturer_vietnam_category_notice('warning', $failures);
}

function custom_box_maybe_sync_rigid_box_manufacturer_vietnam_category(): void {
    if (
        !is_admin()
        || !current_user_can('manage_options')
        || (function_exists('wp_doing_ajax') && wp_doing_ajax())
        || (defined('REST_REQUEST') && REST_REQUEST)
        || (defined('DOING_CRON') && DOING_CRON)
    ) {
        return;
    }

    if (function_exists('custom_box_admin_task_due') && !custom_box_admin_task_due(__FUNCTION__, __FILE__)) {
        return;
    }
    custom_box_sync_rigid_box_manufacturer_vietnam_category();
}
add_action('admin_init', 'custom_box_maybe_sync_rigid_box_manufacturer_vietnam_category', 37);

function custom_box_set_rigid_box_manufacturer_vietnam_category_notice(string $type, array $failures = array(), array $details = array()): void {
    if (!function_exists('get_current_user_id') || !get_current_user_id()) {
        return;
    }

    set_transient(
        'custom_box_rigid_box_manufacturer_vietnam_notice_' . get_current_user_id(),
        array(
            'type'     => $type,
            'failures' => array_values(array_unique($failures)),
            'details'  => $details,
        ),
        120
    );
}

function custom_box_rigid_box_manufacturer_vietnam_category_notice(): void {
    if (!current_user_can('manage_options')) {
        return;
    }

    $key = 'custom_box_rigid_box_manufacturer_vietnam_notice_' . get_current_user_id();
    $notice = get_transient($key);

    if (!$notice || !is_array($notice)) {
        return;
    }

    delete_transient($key);

    if ('success' === $notice['type']) {
        $details = isset($notice['details']) && is_array($notice['details']) ? $notice['details'] : array();
        printf(
            '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
            esc_html(sprintf(
                'Rigid Boxes category synced and verified: term ID %d, %d products, thumbnail ID %d, canonical and Rank Math fields complete.',
                isset($details['term_id']) ? (int) $details['term_id'] : 0,
                isset($details['product_count']) ? (int) $details['product_count'] : 0,
                isset($details['thumbnail_id']) ? (int) $details['thumbnail_id'] : 0
            ))
        );
        return;
    }

    $failures = !empty($notice['failures']) ? implode(', ', array_map('sanitize_text_field', $notice['failures'])) : 'unknown validation failure';
    printf(
        '<div class="notice notice-warning"><p>%s</p></div>',
        esc_html('Rigid Boxes category sync is incomplete and will retry. Check: ' . $failures . '.')
    );
}
add_action('admin_notices', 'custom_box_rigid_box_manufacturer_vietnam_category_notice');

function custom_box_rigid_box_manufacturer_vietnam_paged_canonical($canonical) {
    if (!custom_box_is_rigid_box_manufacturer_vietnam_category()) {
        return $canonical;
    }

    $url = custom_box_rigid_box_manufacturer_vietnam_category_url();
    $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
    if ($paged < 2) {
        return $url;
    }

    global $wp_rewrite;
    if (!$wp_rewrite->using_permalinks()) {
        return add_query_arg('paged', $paged, $url);
    }

    return user_trailingslashit(trailingslashit($url) . $wp_rewrite->pagination_base . '/' . $paged, 'paged');
}
add_filter('rank_math/frontend/canonical', 'custom_box_rigid_box_manufacturer_vietnam_paged_canonical', 42);
add_filter('get_canonical_url', 'custom_box_rigid_box_manufacturer_vietnam_paged_canonical', 42);

add_action('template_redirect', static function () {
    if (!custom_box_is_rigid_box_manufacturer_vietnam_category() || is_paged() || (int) get_query_var('page') > 1) {
        return;
    }

    $data = custom_box_rigid_box_manufacturer_vietnam_category_data();
    $title = static function () use ($data) { return $data['seo_title']; };
    $description = static function () use ($data) { return $data['seo_description']; };
    foreach (array('pre_get_document_title', 'rank_math/frontend/title', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/twitter_title') as $hook) {
        add_filter($hook, $title, 80);
    }
    foreach (array('rank_math/frontend/description', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description') as $hook) {
        add_filter($hook, $description, 80);
    }
});

function custom_box_rigid_box_manufacturer_vietnam_schema_entities(): array {
    if (!custom_box_is_rigid_box_manufacturer_vietnam_category()) {
        return array();
    }

    $data = custom_box_rigid_box_manufacturer_vietnam_category_data();
    $term = get_queried_object();
    $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
    $page_url = custom_box_rigid_box_manufacturer_vietnam_paged_canonical(custom_box_rigid_box_manufacturer_vietnam_category_url());
    $item_list_id = $page_url . '#product-list';
    $query_args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged'          => $paged,
        'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
        'tax_query'      => array(
            array(
                'taxonomy'         => 'product_cat',
                'field'            => 'term_id',
                'terms'            => (int) $term->term_id,
                'include_children' => true,
            ),
        ),
    );
    $default_orderby = function_exists('wc_get_loop_prop') && wc_get_loop_prop('is_search')
        ? 'relevance'
        : get_option('woocommerce_default_catalog_orderby', 'menu_order');
    $orderby_value = isset($_GET['orderby'])
        ? (function_exists('wc_clean') ? wc_clean(wp_unslash($_GET['orderby'])) : sanitize_text_field(wp_unslash($_GET['orderby'])))
        : $default_orderby;

    if (function_exists('WC') && WC()->query) {
        $ordering_args = WC()->query->get_catalog_ordering_args($orderby_value);

        if (!empty($ordering_args['orderby'])) {
            $query_args['orderby'] = $ordering_args['orderby'];
        }

        if (!empty($ordering_args['order'])) {
            $query_args['order'] = $ordering_args['order'];
        }

        if (!empty($ordering_args['meta_key'])) {
            $query_args['meta_key'] = $ordering_args['meta_key'];
        }
    }

    $products = new WP_Query($query_args);
    $items = array();
    $position = (($paged - 1) * 12) + 1;

    update_post_thumbnail_cache($products);
    foreach ($products->posts as $product_post) {
        $item = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'url'      => get_permalink($product_post),
            'name'     => get_the_title($product_post),
        );
        $image_url = get_the_post_thumbnail_url($product_post, 'large');
        if ($image_url) {
            $item['image'] = $image_url;
        }
        $items[] = $item;
    }

    $entities = array(
        'collection' => array(
            '@type'        => 'CollectionPage',
            '@id'          => $page_url . '#webpage',
            'url'          => $page_url,
            'name'         => $paged > 1 ? sprintf('%s - Page %d', $data['archive_title'], $paged) : $data['archive_title'],
            'description'  => $data['seo_description'],
            'inLanguage'   => 'en-US',
            'about'        => array(
                '@type'       => 'Thing',
                'name'        => 'Custom rigid box manufacturing in Vietnam',
                'description' => 'Made-to-order rigid setup boxes developed around product fit, opening action, wrapping, inserts, finishes and export requirements.',
            ),
            'mainEntity'   => array('@id' => $item_list_id),
            'isPartOf'     => array('@id' => home_url('/#website')),
            'publisher'    => array('@id' => home_url('/#organization')),
            'dateModified' => '2026-12-07',
        ),
        'items' => array(
            '@type'           => 'ItemList',
            '@id'             => $item_list_id,
            'name'            => $data['archive_title'] . ' product range',
            'numberOfItems'   => count($items),
            'itemListElement' => $items,
        ),
    );

    if (1 === $paged) {
        $faq_entities = array();
        foreach ($data['faqs'] as $faq) {
            $faq_entities[] = array(
                '@type'          => 'Question',
                'name'           => $faq['question'],
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text'  => $faq['answer'],
                ),
            );
        }

        $entities['faq'] = array(
            '@type'      => 'FAQPage',
            '@id'        => $page_url . '#faq',
            'url'        => $page_url . '#faq',
            'inLanguage' => 'en-US',
            'mainEntity' => $faq_entities,
        );
    }

    return $entities;
}

function custom_box_rigid_box_manufacturer_vietnam_rank_math_schema($schema) {
    if (!is_array($schema) || !custom_box_is_rigid_box_manufacturer_vietnam_category()) {
        return $schema;
    }

    $entities = custom_box_rigid_box_manufacturer_vietnam_schema_entities();
    $collection_key = null;

    foreach ($schema as $key => $entity) {
        if (!is_array($entity)) {
            continue;
        }

        $types = isset($entity['@type']) ? (array) $entity['@type'] : array();
        if (in_array('CollectionPage', $types, true)) {
            $collection_key = $key;
            break;
        }
    }

    if (null !== $collection_key) {
        $schema[$collection_key] = array_merge($schema[$collection_key], $entities['collection']);
    } else {
        $schema['schema-rigidBoxManufacturerVietnamCollection'] = $entities['collection'];
    }

    $schema['schema-rigidBoxManufacturerVietnamItems'] = $entities['items'];
    if (!empty($entities['faq'])) {
        $schema['schema-rigidBoxManufacturerVietnamFaq'] = $entities['faq'];
    }

    return $schema;
}
add_filter('rank_math/json_ld', 'custom_box_rigid_box_manufacturer_vietnam_rank_math_schema', 32);

function custom_box_rigid_box_manufacturer_vietnam_schema_fallback(): void {
    if (defined('RANK_MATH_VERSION') || !custom_box_is_rigid_box_manufacturer_vietnam_category()) {
        return;
    }

    $entities = custom_box_rigid_box_manufacturer_vietnam_schema_entities();
    echo '<script type="application/ld+json">' . wp_json_encode(
        array(
            '@context' => 'https://schema.org',
            '@graph'   => array_values($entities),
        ),
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    ) . '</script>' . "\n";
}
add_action('wp_head', 'custom_box_rigid_box_manufacturer_vietnam_schema_fallback', 26);
