<?php
/** Sourcing example for the paper bag manufacturer landing. */
defined('ABSPATH') || exit;

$retail_bag = get_page_by_path('custom-twisted-handle-kraft-paper-bags', OBJECT, 'product');
$retail_bag_url = $retail_bag && 'publish' === $retail_bag->post_status ? get_permalink($retail_bag) : '';
$retail_bag_image = '';
if ($retail_bag_url && function_exists('wc_get_product')) {
    $product = wc_get_product($retail_bag->ID);
    foreach ($product ? $product->get_gallery_image_ids() : array() as $image_id) {
        $file = (string) get_post_meta($image_id, '_wp_attached_file', true);
        if ('P01-04-kraft-twisted-handle-detail.webp' === wp_basename($file)) {
            $retail_bag_image = wp_get_attachment_image($image_id, 'medium_large', false, array(
                'alt' => 'Twisted paper handles and inner patches on a kraft retail bag reference',
                'loading' => 'lazy',
                'decoding' => 'async',
                'sizes' => '(max-width: 380px) calc(100vw - 40px), 300px',
            ));
            break;
        }
    }
}
?>
<section class="cpb-section cpb-section--soft" id="retail-paper-bag-approval" aria-labelledby="retail-paper-bag-approval-title">
    <div class="cpb-shell cpb-two-column">
        <div>
            <h2 id="retail-paper-bag-approval-title">Approve a printed retail paper bag before bulk production</h2>
            <p class="cpb-section-lead">For a retail chain importing logo bags from Vietnam, a brown kraft bag with twisted paper handles is one starting point. A representative sample lets you check the packed fit, the logo on the chosen paper and how the handles and base behave when carried.</p>
            <?php if ($retail_bag_url) : ?>
                <a class="cpb-text-link" href="<?php echo esc_url($retail_bag_url); ?>">View the kraft twisted-handle bag reference <span aria-hidden="true">→</span></a>
            <?php endif; ?>
            <?php if ($retail_bag_image) : ?>
                <figure class="cpb-workshop-picture cpb-retail-bag-reference">
                    <?php echo $retail_bag_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <figcaption>Catalog reference for reviewing handle attachment and reinforcement.</figcaption>
                </figure>
            <?php endif; ?>
            <p><a class="cpb-text-link" href="#workshop">See VPN’s printing and finishing areas in Vietnam <span aria-hidden="true">→</span></a></p>
        </div>
        <div class="cpb-info-list">
            <article>
                <h3>Size the bag around the purchase</h3>
                <p>Send the largest item or packed set, its weight and the bag’s finished width × height × gusset. Check the base footprint and that staff can load the bag comfortably at checkout.</p>
            </article>
            <article>
                <h3>Review artwork and handles together</h3>
                <p>Approve the logo on the chosen kraft liner. Inspect the inside handle patches and base seam, then carry the packed sample using your agreed weight and handling method.</p>
            </article>
            <article>
                <h3>Quote each size and artwork separately</h3>
                <p>List units per size and artwork, reorders, shipping destination and required receiving date. Confirm sample fees, approved construction, units per carton and shipment terms in the written quote.</p>
            </article>
            <a class="cpb-button cpb-cta" href="#quote"<?php if ($retail_bag_url) : ?> data-bag-type="<?php echo esc_attr(get_the_title($retail_bag)); ?>"<?php endif; ?>>
                <span class="cpb-cta-label">Discuss a printed retail bag</span>
                <span class="cpb-cta-arrow" aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>
