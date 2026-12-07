<?php
/**
 * Selection, sample approval and ordering guide for the Rigid Boxes category.
 */

defined('ABSPATH') || exit;

$data = custom_box_rigid_box_manufacturer_vietnam_category_data();
$guide_part = $args['rigid_guide_part'] ?? '';
$quote_url = $data['primary_cta']['url'];
$magnetic_example_url = home_url('/product/custom-burgundy-magnetic-perfume-gift-box-velvet-insert/');
?>

<?php if (!$guide_part || 'ordering' === $guide_part) : ?>
    <section id="rigid-box-quote" class="container vpn-rigid-guide" aria-labelledby="rigid-box-rfq-title">
        <h2 id="rigid-box-rfq-title">MOQ, Lead Time and Rigid Box Quotes</h2>
        <p class="vpn-rigid-guide-intro">Use the featured designs to start your brief. The written quote confirms the minimum, costs and schedule for your exact box.</p>
        <dl class="vpn-rigid-order-facts">
            <div>
                <dt>Reference MOQ</dt>
                <dd><strong><?php echo esc_html($data['reference_moq']); ?></strong> for the featured styles. Confirm the minimum by structure, size and artwork.</dd>
            </div>
            <div>
                <dt>Custom sample</dt>
                <dd><strong><?php echo esc_html($data['sample_days']); ?></strong> as a general planning range. Confirm the start date and sample fee for your design.</dd>
            </div>
            <div>
                <dt>Bulk production</dt>
                <dd><strong><?php echo esc_html($data['production_days']); ?></strong> after sample approval, depending on the order. Allow separate time for transit.</dd>
            </div>
        </dl>
        <div class="vpn-rigid-quote-layout">
            <div class="vpn-rigid-quote-action">
                <h3>What to confirm in your quote</h3>
                <p>Ask for the unit price at your quantities, plus any sample, tooling, insert, export packing and freight charges that apply. Ask whether sizes or artwork versions can share a minimum or tooling.</p>
                <a class="btn-primary" href="<?php echo esc_url($quote_url); ?>"><?php echo esc_html($data['primary_cta']['label']); ?></a>
            </div>
            <div class="vpn-rigid-quote-brief">
                <h3>What to send VPN</h3>
                <dl class="vpn-rigid-quote-inputs">
                    <dt>Product</dt>
                    <dd>Dimensions and packed weight of each item, with units, orientation and any fragile surfaces.</dd>
                    <dt>Box</dt>
                    <dd>Opening style, insert, wrap and finish, artwork status and sample requirements.</dd>
                    <dt>Order</dt>
                    <dd>Quantity per box size and artwork version, delivery destination and required arrival date.</dd>
                </dl>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!$guide_part || 'selection' === $guide_part) : ?>
    <div id="rigid-box-manufacturer-vietnam-guide" class="rigid-box-manufacturer-vietnam-guide">
        <section id="rigid-box-styles" class="container vpn-rigid-guide" aria-labelledby="rigid-box-manufacturer-vietnam-guide-title">
            <h2 id="rigid-box-manufacturer-vietnam-guide-title">Compare Three Rigid Box Styles</h2>
            <p class="vpn-rigid-guide-intro">A rigid setup box uses a stiff board core and a printed or specialty wrap. Choose how the box opens, then check how the insert holds the actual products.</p>
            <table id="rigid-box-selection-title" class="vpn-rigid-compare" role="table" aria-labelledby="rigid-box-manufacturer-vietnam-guide-title">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Structure</th>
                        <th scope="col" role="columnheader">When to choose it</th>
                        <th scope="col" role="columnheader">What to check on the sample</th>
                        <th scope="col" role="columnheader">Catalog example</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    <?php foreach ($data['catalog_examples'] as $slug => $example) : ?>
                        <?php $example_url = custom_box_rigid_catalog_example_url($slug, get_queried_object_id()); ?>
                        <tr role="row">
                            <th scope="row" role="rowheader"><a href="<?php echo esc_url(home_url('/products/' . $example['category'] . '/')); ?>"><?php echo esc_html($example['structure']); ?></a></th>
                            <td role="cell"><span class="vpn-rigid-compare-label" aria-hidden="true">When to choose it</span><?php echo esc_html($example['use']); ?></td>
                            <td role="cell"><span class="vpn-rigid-compare-label" aria-hidden="true">What to check</span><?php echo esc_html($example['sample']); ?></td>
                            <td role="cell">
                                <?php if ($example_url) : ?>
                                    <a href="<?php echo esc_url($example_url); ?>"><?php echo esc_html($example['example']); ?> <span aria-hidden="true">&rarr;</span></a>
                                <?php else : ?>
                                    <span>See designs in this category.</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h3 id="rigid-box-inserts">Choose the Wrap and Insert Together</h3>
            <div class="vpn-rigid-insert-grid">
                <div>
                    <h4>Wrapped greyboard</h4>
                    <p>Approve the proposed board grade and thickness on the packed sample. Ask how the board, wrap and adhesive hold the corners square and the panels flat. Review foil or embossing on the chosen paper.</p>
                </div>
                <div>
                    <h4>Paper-based inserts</h4>
                    <p>Consider folded paperboard or molded pulp when the shape can hold the product in position. Check each contact point and leave enough room for fingers or a lift ribbon.</p>
                </div>
                <div>
                    <h4>Fitted foam inserts</h4>
                    <p>Consider shaped foam or EVA for irregular or fragile items that need more support. Check movement with the full set inside, and confirm the surface that touches the product.</p>
                </div>
            </div>
            <p class="vpn-rigid-guide-followup">The <a href="<?php echo esc_url($magnetic_example_url); ?>">burgundy magnetic box</a> is a catalog example of a wrapped greyboard shell, concealed magnets and a velvet-lined tray. The insert cavity is developed around the actual products.</p>
            <p id="rigid-format-comparison-title" class="vpn-rigid-guide-followup">Compare a <a href="<?php echo esc_url(home_url('/products/folding-carton-boxes/')); ?>">folding carton</a> for lightweight retail packs or a <a href="<?php echo esc_url(home_url('/products/corrugated-mailer-boxes/')); ?>">corrugated mailer</a> for parcel delivery. <a href="<?php echo esc_url(home_url('/rigid-box-vs-folding-carton/')); ?>">Read the full structure comparison</a>.</p>
        </section>
    </div>
<?php endif; ?>

<?php if (!$guide_part || 'buying' === $guide_part) : ?>
    <section id="rigid-box-sample-approval" class="container vpn-rigid-guide" aria-labelledby="rigid-box-sample-title">
        <h2 id="rigid-box-sample-title">Approve the Rigid Box Sample</h2>
        <p class="vpn-rigid-guide-intro">Pack the actual products in the physical sample. Check the fit, closure and finish, then record what bulk production must match.</p>
        <div class="vpn-rigid-sample-layout">
            <figure class="vpn-rigid-sample-figure">
                <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/category-studio-20261010/rigid-magnetic-sample-workbench.webp')); ?>"
                    alt="An open navy magnetic rigid box with a leather cardholder in a fitted tray"
                    width="1200" height="800" loading="lazy" decoding="async">
                <figcaption>Illustrated fit check for a magnetic rigid box.</figcaption>
            </figure>
            <ol class="vpn-rigid-sample-list">
                <li>
                    <h3>Load and close the box</h3>
                    <p>Check usable inside dimensions and clearance above the tallest item. Open and close the loaded sample, then check whether the insert prevents movement and lets each item lift out cleanly.</p>
                </li>
                <li>
                    <h3>Check the wrap and decoration</h3>
                    <p>Approve the color and foil on the chosen paper. Examine wrap seams and corners, then record the artwork revision and agreed color reference.</p>
                </li>
                <li>
                    <h3>Keep the approved sample and packing specification</h3>
                    <p>Keep photos of the open and closed box, the accepted fit and any agreed measurements. Approve the outer carton and protective layers with the finished box packed inside.</p>
                </li>
            </ol>
        </div>
        <p class="vpn-rigid-guide-followup">If your order requires a material claim, confirm the exact claim and documents for the selected paper and finished box. See the <a href="https://fsc.org/en/chain-of-custody" target="_blank" rel="noopener noreferrer">FSC chain-of-custody requirements</a>.</p>
    </section>

    <section id="rigid-us-shipping" class="container vpn-rigid-guide" aria-labelledby="rigid-us-shipping-title">
        <h2 id="rigid-us-shipping-title">Shipping Rigid Boxes to the US</h2>
        <p class="vpn-rigid-guide-intro">Confirm the shipped form and carton specifications before comparing freight or scheduling delivery.</p>
        <dl class="vpn-rigid-order-facts">
            <div>
                <dt>Do rigid boxes ship flat?</dt>
                <dd>The <a href="<?php echo esc_url($magnetic_example_url); ?>">burgundy magnetic setup box</a> ships assembled. Ask about an <a href="<?php echo esc_url(home_url('/collapsible-rigid-boxes/')); ?>">engineered collapsible box</a> if you need flat delivery. Confirm whether the insert ships installed or separately.</dd>
            </div>
            <div>
                <dt>What goes into the freight estimate?</dt>
                <dd>Request units per outer carton, carton dimensions, gross weight, carton count and any pallet requirements. Ask which packing and freight charges the quote includes.</dd>
            </div>
            <div>
                <dt>What should US buyers send?</dt>
                <dd>Enter United States in the Country or region field. Add the delivery city, state, ZIP code and required arrival date in the message. Include any pallet or <a href="https://www.ista.org/test_procedures.php" target="_blank" rel="noopener noreferrer">transit test</a> requirements for the packed shipment.</dd>
            </div>
        </dl>
        <?php $wholesale_guide = get_page_by_path('wholesale-rigid-boxes', OBJECT, 'post'); ?>
        <?php if ($wholesale_guide instanceof WP_Post && 'publish' === $wholesale_guide->post_status) : ?>
            <p class="vpn-rigid-guide-followup"><a href="<?php echo esc_url(get_permalink($wholesale_guide)); ?>">See how to compare wholesale rigid box costs and packing terms</a>.</p>
        <?php endif; ?>
        <a class="btn-primary vpn-rigid-shipping-cta" href="<?php echo esc_url($quote_url); ?>"><?php echo esc_html($data['primary_cta']['label']); ?></a>
    </section>

    <?php if (!empty($data['faqs'])) : ?>
        <section id="faq" class="container vpn-rigid-guide corrugated-mailer-faq rigid-box-manufacturer-vietnam-faq" aria-labelledby="rigid-box-manufacturer-vietnam-faq-title">
            <h2 id="rigid-box-manufacturer-vietnam-faq-title">Rigid Box Buying Questions</h2>
            <div class="corrugated-mailer-faq-list">
                <?php foreach ($data['faqs'] as $faq) : ?>
                    <details>
                        <summary><?php echo esc_html($faq['question']); ?></summary>
                        <p><?php echo esc_html($faq['answer']); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
