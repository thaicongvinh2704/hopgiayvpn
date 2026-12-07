<?php
/** Box structures and inserts for the Perfume Packaging Boxes catalog. */
defined('ABSPATH') || exit;
?>

<section id="perfume-box-styles" class="vpn-perfume-guide container" aria-labelledby="perfume-box-styles-title">
    <h2 id="perfume-box-styles-title">Choose a Perfume Box for Your Product</h2>
    <p class="vpn-perfume-guide-intro">Start with how the bottle will be sold and packed. Use the widest dimensions of the filled bottle, its weight and its height with the cap fitted to compare structures.</p>
    <dl class="vpn-perfume-format-list">
        <?php foreach ($args['buying_profile']['formats'] as $slug => [$name, $use, $check]) : ?>
            <?php
            $product = get_page_by_path($slug, OBJECT, 'product');
            $product_url = $product instanceof WP_Post && 'publish' === $product->post_status ? get_permalink($product) : '';
            ?>
            <div>
                <dt>
                    <?php if ($product_url) : ?>
                        <a href="<?php echo esc_url($product_url); ?>"><?php echo esc_html($name); ?> <span aria-hidden="true">&rarr;</span></a>
                    <?php else : ?>
                        <?php echo esc_html($name); ?>
                    <?php endif; ?>
                </dt>
                <dd>
                    <p><?php echo esc_html($use); ?></p>
                    <p><strong>Sample check.</strong> <?php echo esc_html($check); ?></p>
                </dd>
            </div>
        <?php endforeach; ?>
    </dl>

    <h3 id="perfume-insert-selection" class="vpn-perfume-guide-subheading">Perfume Boxes with Paperboard or EVA Inserts</h3>
    <p class="vpn-perfume-guide-intro">Two bottles marked 50 mL can have different base shapes, cap heights and filled weights. Check each bottle before sharing a tray across sizes or designs.</p>
    <div class="vpn-perfume-guide-pair">
        <div class="vpn-perfume-guide-card">
            <h4><a href="<?php echo esc_url(home_url('/product/custom-perfume-box-with-paper-insert/')); ?>">Paperboard insert</a></h4>
            <p>Start here if folded supports can hold the bottle at the base and shoulders. Lift the filled pack and check that the supports keep their shape and the bottle stays in position.</p>
        </div>
        <div class="vpn-perfume-guide-card">
            <h4><a href="<?php echo esc_url(home_url('/product/custom-perfume-box-with-eva-foam-insert/')); ?>">EVA foam insert</a></h4>
            <p>Compare a shaped EVA cavity for a heavier glass bottle or an irregular profile. Test the grip, finger clearance and contact with any decorated surface on the actual bottle.</p>
        </div>
    </div>
</section>
