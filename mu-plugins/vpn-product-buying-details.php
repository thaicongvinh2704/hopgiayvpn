<?php
/**
 * Plugin Name: VPN Product Buying Details
 * Description: Buying guides, workshop photos and quote forms for two catalog products.
 * Version: 2.1
 */

defined('ABSPATH') || exit;

add_action('template_redirect', static function (): void {
    if (is_admin() || is_preview() || is_embed() || is_feed() || (!is_singular('product') && !is_page('contact'))) {
        return;
    }
    $folder = 'vpn-product-buying-details/';
    $enqueue_quote = static function () use ($folder): void {
        $js = $folder . 'quote.js';
        wp_enqueue_script('vpn-product-brief', plugins_url($js, __FILE__), [], filemtime(__DIR__ . '/' . $js), true);
    };
    if (is_page('contact')) {
        add_action('wp_enqueue_scripts', $enqueue_quote, 110);
        return;
    }
    $product = get_queried_object();
    if (!$product instanceof WP_Post || 'publish' !== $product->post_status) {
        return;
    }
    $profiles = require __DIR__ . '/' . $folder . 'profiles.php';
    $profile = $profiles[$product->post_name] ?? null;
    if (!$profile) {
        return;
    }

    $id = $product->ID;
    $url = get_permalink($id);
    $is_main = static fn(): bool => is_main_query() && in_the_loop() && get_the_ID() === $id;
    add_filter('body_class', static fn($classes) => array_merge($classes, ['vpn-product-brief']));
    add_action('wp_enqueue_scripts', $enqueue_quote, 110);
    add_action('wp_enqueue_scripts', static function () use ($folder): void {
        $gallery = '/assets/css/factory-gallery.css';
        if (is_readable(get_template_directory() . $gallery)) {
            wp_enqueue_style('vpn-factory-gallery', get_template_directory_uri() . $gallery, ['main-style'], filemtime(get_template_directory() . $gallery));
        }
        if (wp_script_is('vpn-chat-launcher', 'enqueued')) {
            wp_add_inline_script('vpn-chat-launcher', 'if(window.VPNChatLauncher){window.VPNChatLauncher.greeting_enabled=false;}', 'before');
        }
        $css = $folder . 'product-design.css';
        wp_enqueue_style('vpn-product-design', plugins_url($css, __FILE__), [], filemtime(__DIR__ . '/' . $css));
    }, 110);

    foreach (['pre_get_document_title', 'rank_math/frontend/title', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/twitter_title'] as $hook) {
        add_filter($hook, static fn(): string => $profile['title'], 100);
    }
    foreach (['rank_math/frontend/description', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description'] as $hook) {
        add_filter($hook, static fn(): string => $profile['description'], 100);
    }
    add_filter('the_title', static fn($title, $post_id) => $post_id === $id ? $profile['name'] : $title, 20, 2);
    add_filter('rank_math/json_ld', static function (array $data) use ($profile, $url): array {
        foreach ($data as $key => $item) {
            if (!is_array($item) || !in_array('Product', (array) ($item['@type'] ?? []), true)) {
                continue;
            }
            if (isset($item['@id']) && strtok($item['@id'], '#') !== $url) {
                continue;
            }
            $data[$key]['name'] = $profile['name'];
            $data[$key]['description'] = $profile['intro'];
            if (isset($item['image']) && is_array($item['image']) && isset($item['image'][0])) {
                $data[$key]['image'] = array_values(array_filter($item['image'], static function ($image) {
                    $src = is_array($image) ? ($image['url'] ?? '') : (string) $image;
                    return !str_contains($src, 'custom-tea-paper-tube-packaging-set-composition');
                }));
            }
        }
        return $data;
    }, 300);
    if ('custom-tea-paper-tube-packaging' === $product->post_name) {
        // Omit the loose-tea-in-contact view until the liner is specified.
        add_filter('woocommerce_product_get_gallery_image_ids', static function ($ids, $wc) use ($id) {
            if ((int) $wc->get_id() !== $id) {
                return $ids;
            }
            return array_values(array_filter($ids, static fn($img) =>
                !str_contains((string) wp_get_attachment_url($img), 'custom-tea-paper-tube-packaging-set-composition')
            ));
        }, 20, 2);
        add_filter('wp_get_attachment_image_attributes', static function ($attrs) {
            if (!str_contains($attrs['class'] ?? '', 'product-gallery-image')) {
                return $attrs;
            }
            $labels = [
                'hero-shot' => 'Green paper tea tubes with one lift-off lid removed',
                'open-tube' => 'Sealed pouch inside an ivory paper canister beside its lid',
                'print-detail' => 'Gold lettering and wrap detail on a green paper tea tube',
            ];
            foreach ($labels as $suffix => $alt) {
                if (str_contains($attrs['src'] ?? '', 'custom-tea-paper-tube-packaging-' . $suffix)) {
                    $attrs['alt'] = $alt;
                }
            }
            return $attrs;
        }, 30);
    }

    add_filter('woocommerce_short_description', static function ($original) use ($is_main, $profile) {
        return $is_main() ? '<p>' . esc_html($profile['intro']) . '</p>' : $original;
    }, 100);
    add_filter('custom_box_product_specifications', static function ($rows, $post_id) use ($id, $profile) {
        if ($post_id !== $id) {
            return $rows;
        }
        $rows = [];
        foreach ($profile['specs'] as $label => $value) {
            $rows[] = compact('label', 'value');
        }
        return $rows;
    }, 100, 2);

    // Supply the two meta fields read by the theme without writing to postmeta.
    add_filter('get_post_metadata', static function ($value, $post_id, $key, $single) use ($id, $profile) {
        if ($post_id !== $id || !$single) {
            return $value;
        }
        if ('_custom_box_product_hero_bullets' === $key) {
            return [$profile['bullets']];
        }
        if ('_custom_box_product_faq_html' !== $key) {
            return $value;
        }
        $html = '<section class="product-faq vpn-buying-faq"><div class="container"><h2>Questions before you order</h2>';
        foreach ($profile['faq'] as $question => $answer) {
            $html .= '<details class="faq-item"><summary>' . esc_html($question) . '</summary><div class="vpn-buying-answer"><p>' . esc_html($answer) . '</p></div></details>';
        }
        return $html . '</div></section>';
    }, 20, 4);

    add_filter('the_content', static function ($old) use ($is_main, $profile, $folder, $id) {
        if (!$is_main()) {
            return $old;
        }
        $asset = $folder . $profile['fit_image'];
        $path = __DIR__ . '/' . $asset;
        $size = is_readable($path) ? wp_getimagesize($path) : false;
        $html = '<div class="vpn-buyer-guide"><h2 id="sample-fit-check">' . esc_html($profile['fit_heading']) . '</h2>';
        $html .= '<div class="vpn-fit' . ($size ? ' vpn-fit-with-image' : '') . '">';
        if ($size) {
            $html .= sprintf(
                '<figure class="wp-block-image"><img src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async"><figcaption>%s</figcaption></figure>',
                esc_url(plugins_url($asset, __FILE__)), esc_attr($profile['fit_alt']), $size[0], $size[1], esc_html($profile['fit_caption'])
            );
        }
        $html .= '<ol>';
        foreach ($profile['steps'] as $label => $detail) {
            $html .= '<li><strong>' . esc_html($label) . '</strong> ' . esc_html($detail) . '</li>';
        }
        $html .= '</ol></div>';
        $decision = $profile['decision'];
        $html .= '<h2 id="configuration-options">' . esc_html($decision['heading']) . '</h2><p>' . esc_html($decision['lead']) . '</p>';
        $html .= '<dl class="vpn-options">';
        foreach ($decision['choices'] as $label => $advice) {
            $html .= '<div><dt>' . esc_html($label) . '</dt><dd>' . esc_html($advice) . '</dd></div>';
        }
        $html .= '</dl><p>' . esc_html($decision['end']) . '</p>';

        // The close-up must belong to this product's own gallery. Keep the text if the image changes.
        $detail = $profile['detail'];
        $wc = wc_get_product($id);
        $photo = '';
        foreach ($wc ? $wc->get_gallery_image_ids() : [] as $attachment) {
            if (str_starts_with(wp_basename((string) get_attached_file($attachment)), $detail['match'])) {
                $photo = wp_get_attachment_image($attachment, 'medium_large', false, [
                    'alt' => $detail['alt'], 'loading' => 'lazy', 'decoding' => 'async',
                    'sizes' => '(max-width: 740px) 85vw, 340px',
                ]);
                break;
            }
        }
        $html .= '<div id="artwork-review" class="vpn-artwork' . ($photo ? ' vpn-artwork-pair' : '') . '"><div><h2>' . esc_html($detail['title']) . '</h2>';
        foreach ($detail['body'] as $text) {
            $html .= '<p>' . esc_html($text) . '</p>';
        }
        $html .= '</div>';
        if ($photo) {
            $html .= '<figure class="wp-block-image">' . $photo . '<figcaption>' . esc_html($detail['caption']) . '</figcaption></figure>';
        }
        $html .= '</div>';
        foreach ($profile['sections'] as $heading => $paragraphs) {
            $html .= '<h2>' . esc_html($heading) . '</h2>';
            foreach ($paragraphs as $text) {
                $html .= '<p>' . esc_html($text) . '</p>';
            }
        }
        $html .= '<h2 id="compare-formats">' . esc_html($profile['compare_heading']) . '</h2><div class="vpn-compare">';
        foreach ($profile['links'] as $relative => [$label, $reason]) {
            $html .= sprintf(
                '<a href="%s"><span><strong>%s</strong><span>%s</span></span><span class="vpn-link-arrow" aria-hidden="true">&rarr;</span></a>',
                esc_url(home_url($relative)), esc_html($label), esc_html($reason)
            );
        }
        $html .= '</div><a class="vpn-rfq" href="#quote">' . esc_html($profile['rfq']) . ' <span aria-hidden="true">&rarr;</span></a></div>';
        return $html;
    }, 100);

    add_filter('woocommerce_related_products', static function ($ids, $post_id, $args) use ($id, $profile) {
        if ($post_id !== $id) {
            return $ids;
        }
        $choices = get_posts([
            'post_type' => 'product', 'post_status' => 'publish', 'post_name__in' => $profile['related'],
            'numberposts' => count($profile['related']), 'post__not_in' => $args['excluded_ids'] ?? [],
        ]);
        $results = [];
        foreach ($choices as $choice) {
            $item = wc_get_product($choice);
            if ($item && $item->is_visible()) {
                $results[] = $choice->ID;
            }
        }
        return $results;
    }, 100, 3);
    add_filter('custom_box_product_quote_context', static function ($context, $post_id) use ($product, $profile, $url) {
        if ($post_id === $product->ID) {
            $context['url'] = $context['sample_url'] = $context['mobile_url'] = '#quote';
            $context['product_workshop'] = $profile['workshop'];
            $context['footer_brief'] = $profile['footer'];
            $context['form_args'] = array_merge($context['form_args'], [
                'sample_image_id' => get_post_thumbnail_id($product->ID),
                'product_value' => $profile['name'],
                'product_brief' => $profile['brief'],
                'quote_source' => $product->post_name,
                'form_location' => 'product-detail',
                'current_page_url' => $url,
            ]);
        }
        return $context;
    }, 30, 2);
}, 9);
