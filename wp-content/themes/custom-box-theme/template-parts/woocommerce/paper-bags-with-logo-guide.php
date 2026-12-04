<?php
/** Comparison for customers choosing a custom printed paper bag. */
defined('ABSPATH') || exit;
$quote_url = custom_box_custom_paper_bags_url() . '#quote';
?>
<section class="corrugated-mailer-guide" id="compare-printed-paper-bags" aria-labelledby="compare-printed-paper-bags-title">
    <div class="container">
        <div class="corrugated-mailer-guide-intro">
            <h2 id="compare-printed-paper-bags-title">Compare custom paper bags with logo by handle and use</h2>
            <p class="corrugated-mailer-answer">For wholesale orders, start with what the bag will carry and how staff will fill it. Use these catalog references to compare handle and body styles, then agree paper, print, dimensions and reinforcement on a representative sample.</p>
            <div class="corrugated-mailer-facts">
                <article>
                    <h3><a href="<?php echo esc_url(home_url('/product/custom-twisted-handle-kraft-paper-bags/')); ?>">Twisted paper handles</a></h3>
                    <p>A starting point for branded retail shopping bags. Check the logo against the kraft colour, the inside handle patches and the packed base at your intended carry weight.</p>
                </article>
                <article>
                    <h3><a href="<?php echo esc_url(home_url('/product/custom-flat-handle-kraft-paper-bags/')); ?>">Flat paper handles</a></h3>
                    <p>Consider this style for takeaway or quick-service counters. Check the gusset against your largest sealed container and see how quickly staff can open and load the bag.</p>
                </article>
                <article>
                    <h3><a href="<?php echo esc_url(home_url('/product/custom-luxury-paper-gift-bag-with-ribbon-handles/')); ?>">Ribbon handles</a></h3>
                    <p>Compare this style for boxed gifts or premium retail sets. Approve the ribbon colour and finish together with the printed bag, then test the handle and rim with the filled set.</p>
                </article>
            </div>
        </div>
        <div class="corrugated-mailer-rfq-card">
            <h3>Share one line per design and size</h3>
            <p>Send the finished width, height and gusset (side depth) with units, plus artwork, filled weight, units per design and delivery destination. Sample fees depend on the design. Confirm the schedule and carton packing in your quote, with transit time agreed separately.</p>
            <p>For heavier items, use our <a href="<?php echo esc_url(home_url('/how-to-make-paper-bags-stronger/')); ?>">guide to testing the handles and base</a> when you review the filled sample.</p>
            <a class="btn-primary" href="<?php echo esc_url($quote_url); ?>">Request a Paper Bag Quote</a>
        </div>
    </div>
</section>
<?php
get_template_part('template-parts/woocommerce/kraft-workshop', null, array(
    'quote_url' => $quote_url,
    'order_intro' => 'For a printed bag order, review the logo and paper together, then check the bag with the products it will carry. Use your project sample to confirm:',
    'order_cta' => 'Discuss Your Paper Bag Order',
));
