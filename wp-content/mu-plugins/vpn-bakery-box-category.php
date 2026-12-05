<?php
/**
 * Plugin Name: VPN Bakery Box Category
 * Description: Adds the wholesale buying guide and SEO copy to the bakery box category.
 */

defined('ABSPATH') || exit;

function vpn_bakery_box_category_data(): array {
    return [
        'title' => 'Custom Bakery Boxes with Windows & Inserts | VPN',
        'description' => 'Source custom bakery boxes from Vietnam. Compare window pastry boxes, slide-out trays and mooncake boxes with inserts, then request a bulk quote.',
        'heading' => 'Custom Bakery Boxes',
        'intro' => 'VPN manufactures custom bakery boxes in Ho Chi Minh City, Vietnam for bakeries, foodservice distributors and retail brands. Choose a box around the finished pastry, how staff load it and how customers will carry it.',
        'eyebrow' => 'Made in Vietnam · Custom printed packaging',
        'proof_points' => ['Sized to the baked goods', 'Window and insert options', 'Loaded sample approval'],
        'hero_product' => 'custom-kraft-bakery-box-with-window',
        'hero_alt' => 'Open kraft bakery box with a window lid and assorted pastries',
        'anchor' => 'bakery-box-buyer',
        'cta_label' => 'Request a Bakery Box Quote',
        'quote_path' => '/custom-packaging-boxes-manufacturer/#factory-quote',
    ];
}

add_action('template_redirect', static function () {
    if (!function_exists('is_product_category') || !is_product_category('bakery-packaging-boxes') || is_paged() || (int) get_query_var('page') > 1) {
        return;
    }

    $profile = vpn_bakery_box_category_data();
    $title = $profile['title'];
    $description = $profile['description'];
    foreach (array('pre_get_document_title', 'rank_math/frontend/title', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/twitter_title') as $hook) {
        add_filter($hook, static function () use ($title) { return $title; }, 99);
    }
    foreach (array('rank_math/frontend/description', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description') as $hook) {
        add_filter($hook, static function () use ($description) { return $description; }, 99);
    }
    add_filter('rank_math/json_ld', static function (array $entities) use ($profile): array {
        if (isset($entities['WebPage']['name'])) {
            $entities['WebPage']['name'] = $profile['heading'];
        }
        return $entities;
    }, 99);

    add_action('get_template_part_template-parts/woocommerce/product-list', static function () use ($profile) {
        $formats = [
            [
                'Window pastry and croissant boxes',
                '/product/custom-kraft-bakery-box-with-window/',
                'Send the layout of the pastries or the outside size of the filled tray. Leave room between the tallest pastry and the window when the lid is closed.',
            ],
            [
                'Kraft pastry drawer box with insert',
                '/product/custom-kraft-pastry-drawer-box-with-insert/',
                'Choose a pull-out tray for a pastry assortment. Check that the loaded tray clears the sleeve and that each pastry can be lifted out without catching on the insert.',
            ],
            [
                'Mooncake gift box with insert',
                '/product/custom-luxury-mooncake-gift-box-with-insert/',
                'Use a fitted insert for a gift set. Send the sizes of the individually wrapped mooncakes and check the fit and lift-out with the complete assortment.',
            ],
        ];
        ?>
        <section id="<?php echo esc_attr($profile['anchor']); ?>" class="container" aria-labelledby="bakery-box-buyer-title">
            <style>
                #bakery-box-buyer{padding-block:1.25rem 2rem}
                #bakery-box-buyer .vpn-bakery-formats{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,225px),1fr));gap:1rem;margin:1rem 0}
                #bakery-box-buyer article{border:1px solid #dce6eb;border-radius:8px;padding:1rem;background:#f7fafc;overflow-wrap:anywhere}
                #bakery-box-buyer h3{font-size:1.05rem;line-height:1.3;margin:0 0 .45rem}
                #bakery-box-buyer p{margin:.55rem 0}
                #bakery-box-buyer a{text-decoration:underline;text-underline-offset:3px}
            </style>
            <h2 id="bakery-box-buyer-title">Choose a bakery box before requesting a wholesale quote</h2>
            <p>Choose a window for counter display, a slide-out tray for an assortment or a fitted gift insert when each piece needs its own position.</p>
            <div class="vpn-bakery-formats">
                <?php foreach ($formats as [$label, $path, $fit]) : ?>
                    <article>
                        <h3><a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a></h3>
                        <p><?php echo esc_html($fit); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <h3>What to confirm on the sample and case pack</h3>
            <p>For a six-donut box, check both rows with the largest finished donuts and leave room above the toppings. For a cupcake insert, send the liner base and rim diameters and the tallest frosting height. Use your finished baked goods when checking fit and closing the sample.</p>
            <p>Tell us whether the paperboard will touch food directly or a separate liner or tray will sit between them. Confirm the materials for that use before approving the sample.</p>
            <p>For pricing by size, send inside dimensions (L × W × H), units per box, artwork, quantities and the delivery ZIP code. If you need a retail multipack of empty boxes, include the number of flat boxes per sellable set and any labels. Ask for pieces per master carton and packed carton dimensions before comparing landed costs.</p>
            <p><a class="btn btn-primary" href="<?php echo esc_url(home_url($profile['quote_path'])); ?>">Request a wholesale bakery box quote</a></p>
            <p><a href="<?php echo esc_url(home_url('/about/')); ?>">See the VPN workshop and sampling process</a> · <a href="<?php echo esc_url(home_url('/products/custom-bakery-bread-paper-bags/')); ?>">Compare bakery paper bags</a></p>
        </section>
        <?php
    });
}, 10);
