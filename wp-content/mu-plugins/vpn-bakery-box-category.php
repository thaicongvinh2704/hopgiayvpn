<?php
/**
 * Plugin Name: VPN Bakery Box Category
 * Description: Adds the wholesale buying guide and SEO copy to the bakery box category.
 */

defined('ABSPATH') || exit;

add_action('template_redirect', static function () {
    if (!function_exists('is_product_category') || !is_product_category('bakery-packaging-boxes') || is_paged()) {
        return;
    }

    $title = 'Custom Bakery Boxes Wholesale from Vietnam | VPN';
    $description = 'Source custom bakery boxes from Vietnam. Compare window pastry cartons, donut boxes and cupcake boxes with inserts. Send sizes and quantities for a quote.';
    foreach (array('pre_get_document_title', 'rank_math/frontend/title', 'rank_math/opengraph/facebook/title', 'rank_math/opengraph/twitter/title') as $hook) {
        add_filter($hook, static function () use ($title) { return $title; }, 99);
    }
    foreach (array('rank_math/frontend/description', 'rank_math/opengraph/facebook/description', 'rank_math/opengraph/twitter/description') as $hook) {
        add_filter($hook, static function () use ($description) { return $description; }, 99);
    }

    add_action('get_template_part_template-parts/woocommerce/product-list', static function () {
        $formats = [
            [
                'Window pastry and croissant boxes',
                '/product/custom-kraft-bakery-box-with-window/',
                'Send the layout of the pastries or the outside size of the filled tray. Leave room between the tallest pastry and the window when the lid is closed.',
            ],
            [
                'Four-cupcake boxes with inserts',
                '/product/custom-cupcake-boxes-with-inserts/',
                'Send the liner base and rim diameters, the tallest frosting height and the spacing you need. Approve the insert fit with your real liners.',
            ],
            [
                'Six-donut boxes',
                '/product/custom-six-donut-boxes/',
                'Send the maximum donut diameter across the toppings and the height of the finished product. Check the two-row layout and lid clearance with six donuts loaded.',
            ],
        ];
        ?>
        <section id="bakery-box-buyer" class="container" aria-labelledby="bakery-box-buyer-title">
            <style>
                #bakery-box-buyer{padding-block:1.25rem 2rem}
                #bakery-box-buyer .vpn-bakery-formats{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,225px),1fr));gap:1rem;margin:1rem 0}
                #bakery-box-buyer article{border:1px solid #dce6eb;border-radius:8px;padding:1rem;background:#f7fafc;overflow-wrap:anywhere}
                #bakery-box-buyer h3{font-size:1.05rem;line-height:1.3;margin:0 0 .45rem}
                #bakery-box-buyer p{margin:.55rem 0}
                #bakery-box-buyer a{text-decoration:underline;text-underline-offset:3px}
            </style>
            <h2 id="bakery-box-buyer-title">Choose a bakery box before requesting a wholesale quote</h2>
            <p>VPN makes custom bakery boxes in Vietnam for bakery chains, foodservice distributors and packaging buyers. Start with how your team loads the box and how the baked goods fit inside it. Use one line per size, print design and order quantity.</p>
            <div class="vpn-bakery-formats">
                <?php foreach ($formats as [$label, $path, $fit]) : ?>
                    <article>
                        <h3><a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a></h3>
                        <p><?php echo esc_html($fit); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <h3>What to confirm on the sample and case pack</h3>
            <p>Ask for a sample that your staff can load, close and stack with the real product. Tell us if the paperboard will touch food directly or if a separate liner or tray will sit between them. Confirm the materials for that use before signature.</p>
            <p>For pricing by size, send inside dimensions (L × W × H), units per box, artwork, quantities and the delivery ZIP code. If you need a retail multipack of empty boxes, include the number of flat boxes per sellable set and any labels. Ask for pieces per master carton and packed carton dimensions before comparing landed costs.</p>
            <p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/custom-packaging-boxes-manufacturer/#factory-quote')); ?>">Request a wholesale bakery box quote</a></p>
            <p><a href="<?php echo esc_url(home_url('/about/')); ?>">See the VPN workshop and sampling process</a> · <a href="<?php echo esc_url(home_url('/products/custom-bakery-bread-paper-bags/')); ?>">Compare bakery paper bags</a></p>
        </section>
        <?php
    });
}, 10);
