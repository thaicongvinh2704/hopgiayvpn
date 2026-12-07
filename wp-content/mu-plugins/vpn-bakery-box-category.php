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
    if (function_exists('vpn_current_category_buying_profile') && vpn_current_category_buying_profile()) {
        return;
    }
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
        $food_packaging_guide = get_page_by_path('packaging-for-baked-goods', OBJECT, 'post');
        $food_packaging_guide_url = $food_packaging_guide && 'publish' === $food_packaging_guide->post_status
            ? get_permalink($food_packaging_guide)
            : 'https://hopgiayvpn.com/packaging-for-baked-goods/';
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
                #bakery-box-buyer .vpn-bakery-liner-options{list-style:disc;margin:.65rem 0 .9rem;padding-inline-start:1.25rem}
                #bakery-box-buyer .vpn-bakery-liner-options li+li{margin-top:.5rem}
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
            <h3 id="bakery-liner-and-ventilation">When do bakery boxes need a liner or ventilation?</h3>
            <p>Choose the liner or tray for the surface that touches the food. Decide on ventilation separately by checking how much steam the product releases between packing and handoff.</p>
            <ul class="vpn-bakery-liner-options">
                <li><strong>Warm or greasy pastries.</strong> Trial a grease-resistant liner specified for direct contact if oil can reach the board. If the pastry releases steam, compare a vented sample with the usual closure and check for grease marks, softened board and window fogging.</li>
                <li><strong>Chilled or frosted cakes.</strong> Use a suitably sized cake board or tray. Check where the cake touches the board or liner, whether condensation softens the base, and whether the top decoration clears the lid or window when the box is lifted and stacked.</li>
                <li><strong>Individually wrapped gifts.</strong> If the wraps stay closed through handling, they form the direct-contact layer. Choose dividers or an insert for fit and easy removal, and check whether movement or a torn wrap could expose food to the tray or carton.</li>
            </ul>
            <p>Test the samples with the same finished product, packing temperature, holding time and load. Compare grease, condensation, clearance and stacking before approval. For a quote, name the layer that touches the food and the destination market, and ask which documentation applies to that exact material and use. <a href="<?php echo esc_url($food_packaging_guide_url); ?>">See the four sample checks for baked goods</a>.</p>
            <h3>What to confirm on the sample and case pack</h3>
            <p>For a six-donut box, check both rows with the largest finished donuts and leave room above the toppings. For a cupcake insert, send the liner base and rim diameters and the tallest frosting height. Use your finished baked goods when checking fit and closing the sample.</p>
            <p>For pricing by size, send inside dimensions (L × W × H), units per box, artwork, quantities and the delivery ZIP code. If you need a retail multipack of empty boxes, include the number of flat boxes per sellable set and any labels. Ask for pieces per master carton and packed carton dimensions before comparing landed costs.</p>
            <p><a class="btn btn-primary" href="<?php echo esc_url(home_url($profile['quote_path'])); ?>">Request a wholesale bakery box quote</a></p>
            <p><a href="<?php echo esc_url(home_url('/about/')); ?>">See the VPN workshop and sampling process</a> · <a href="<?php echo esc_url(home_url('/products/custom-bakery-bread-paper-bags/')); ?>">Compare bakery paper bags</a></p>
        </section>
        <?php
    });
}, 10);
