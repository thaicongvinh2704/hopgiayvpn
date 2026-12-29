<?php
/**
 * Plugin Name: VPN Approved Buyer SEO
 * Description: Publishes the five buyer pages approved on 30 November 2026.
 */

defined('ABSPATH') || exit;

function vpn_buyer_seo_apply_20261130(): void {
    $home = wp_parse_url(home_url('/'));
    $host = strtolower((string) ($home['host'] ?? ''));
    if (!in_array($host, array('hopgiayvpn.com', 'www.hopgiayvpn.com', 'localhost', '127.0.0.1'), true)
        || !in_array($_SERVER['REQUEST_METHOD'] ?? '', array('GET', 'HEAD'), true)
        || is_404() || is_feed() || is_preview() || is_embed()
        || (is_singular() && post_password_required())) {
        return;
    }

    $base = rtrim((string) ($home['path'] ?? ''), '/');
    $request = (string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if (strpos($request, $base . '/') !== 0) {
        return;
    }

    $path = trailingslashit(substr($request, strlen($base)));
    if ('/products/folding-carton-boxes/' === $path
        && function_exists('vpn_current_category_buying_profile')
        && vpn_current_category_buying_profile()) {
        return;
    }
    $source = __DIR__ . '/vpn-buyer-seo-20261130/content.json';
    if (!is_readable($source)) {
        return;
    }

    $pages = json_decode(file_get_contents($source), true);
    if (!isset($pages[$path])) {
        return;
    }
    $page = $pages[$path];

    // Keep links relative to the WordPress installation, including the /hopgiayvpn local subdirectory.
    $page['panel'] = preg_replace_callback('~href="(/[^"/][^"]*)"~', static function ($match) use ($base) {
        return 'href="' . esc_attr($base . $match[1]) . '"';
    }, $page['panel']);
    // Catalogue views omit the workshop form. Keep the landing page's in-page link.
    if ($path === '/products/custom-kraft-paper-bags/'
        && function_exists('vpn_kraft_bakery_is_landing') && !vpn_kraft_bakery_is_landing()) {
        $page['panel'] = str_replace('href="#kb-quote-form"',
            'href="' . esc_url(home_url($path) . '#kb-quote-form') . '"', $page['panel']);
    }

    if (in_array($host, array('localhost', '127.0.0.1'), true)) {
        nocache_headers();
        if (($_GET['vpn_seo_review'] ?? null) === '3011') {
            header('X-Robots-Tag: noindex, nofollow', true);
        }
    }

    add_filter('pre_get_document_title', static function () use ($page) {
        return $page['title'];
    }, PHP_INT_MAX);
    add_filter('rank_math/frontend/title', static function () use ($page) {
        return $page['title'];
    }, PHP_INT_MAX);
    // On the grocery bag page the reviewed product profile supplies the final description.
    $description_priority = $path === '/product/custom-brown-kraft-grocery-bags/' ? 1000 : PHP_INT_MAX;
    add_filter('rank_math/frontend/description', static function () use ($page) {
        return $page['description'];
    }, $description_priority);

    if ('/products/folding-carton-boxes/' === $path) {
        add_action('get_template_part_template-parts/woocommerce/folding-cartons-vietnam-guide', static function () use ($page) {
            echo $page['panel']; // Versioned buyer copy from this plugin.
        }, 5);
        return;
    }

    // The pizza template now owns this section. Preserve the title and description filters above.
    if ($path === '/custom-pizza-boxes-manufacturer/' && is_readable(get_template_directory() . '/template-parts/pizza-order-planner.php')) {
        return;
    }

    ob_start(static function ($markup) use ($page) {
        if (!preg_match('~<main\b[^>]*>~i', $markup, $main, PREG_OFFSET_CAPTURE)) {
            return $markup;
        }

        $start = $main[0][1] + strlen($main[0][0]);
        $end = stripos($markup, '</main>', $start);
        if ($end === false) {
            return $markup;
        }

        $content = substr($markup, $start, $end - $start);
        if ($page['replace_h1'] !== '') {
            $content = preg_replace_callback('~(<h1\b[^>]*>).*?(</h1>)~is', static function ($match) use ($page) {
                return $match[1] . esc_html($page['replace_h1']) . $match[2];
            }, $content, 1);
        }

        $hero_end = stripos($content, '</section>');
        $position = $hero_end === false ? 0 : $hero_end + strlen('</section>');
        if ($page['kind'] === 'blog' && preg_match('~<h2\b~i', $content, $first_heading, PREG_OFFSET_CAPTURE)) {
            $position = $first_heading[0][1];
        }

        $style = '<style>.seo-review-panel{max-width:1100px;margin:24px auto;padding:20px;background:#f2f7f2;border:1px solid #cbd9cc;border-radius:8px;overflow-wrap:anywhere}.seo-review-panel p,.seo-review-panel h2,.seo-review-panel li{margin:.6rem 0}.seo-review-panel th,.seo-review-panel td{text-align:left;padding:6px}.seo-review-panel a{color:#125a48;text-decoration:underline}</style>';
        return substr($markup, 0, $start)
            . substr($content, 0, $position) . $style . $page['panel'] . substr($content, $position)
            . substr($markup, $end);
    });
}
add_action('template_redirect', 'vpn_buyer_seo_apply_20261130', 9);
