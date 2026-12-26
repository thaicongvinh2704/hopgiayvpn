<?php
/** Sample approval and quote preparation for the Perfume Packaging Boxes catalog. */
defined('ABSPATH') || exit;

$profile = $args['buying_profile'];
$quote_url = home_url($profile['quote_path']);
$fit_illustration = get_template_directory_uri() . '/assets/images/category-studio-20261010/perfume-fit-check-workbench-no-lid.webp';
?>

<section id="perfume-sample-approval" class="vpn-perfume-guide container" aria-labelledby="perfume-sample-approval-title">
    <h2 id="perfume-sample-approval-title">Approve Your Perfume Box Sample</h2>
    <p class="vpn-perfume-guide-intro">Start with a structural sample and test it with the actual filled, capped bottles. If the project calls for a printed sample, review the artwork and finish on the assembled box after confirming the fit.</p>
    <div class="vpn-perfume-sample-layout">
        <figure class="vpn-perfume-sample-figure">
            <img src="<?php echo esc_url($fit_illustration); ?>" alt="An open perfume box on a workbench with a capped bottle lying flat in a fitted paperboard tray" width="1200" height="800" loading="lazy" decoding="async">
            <figcaption>Fit-check illustration showing a fitted tray and finger notch.</figcaption>
        </figure>
        <ol class="vpn-perfume-sample-checks">
            <li>
                <h3>Check fit and closure on the structural sample</h3>
                <p>Check that each bottle stays in its assigned position and lifts out easily. Close the box to check clearance over the tallest cap, then look for contact marks on the cap or decorated glass.</p>
            </li>
            <li>
                <h3>Approve the printed sample</h3>
                <p>Check colour, finish, scent name and language against the approved artwork. Scan the barcode on the assembled box after finishing.</p>
            </li>
            <li>
                <h3>Keep an approved reference</h3>
                <p>Record the dieline, artwork revision and packing method with the approved sample. If shipping boxes with bottles inside, confirm the outer packing and any transport tests.</p>
            </li>
        </ol>
    </div>
    <p class="vpn-perfume-guide-followup"><a href="<?php echo esc_url(home_url('/how-to-choose-paper-box-structure-for-perfume-packaging/')); ?>">Read the perfume box structure and quality-check guide</a></p>
</section>

<section id="perfume-quote-by-sku" class="vpn-perfume-guide container" aria-labelledby="perfume-quote-by-sku-title">
    <h2 id="perfume-quote-by-sku-title">Request a Quote by SKU</h2>
    <p class="vpn-perfume-guide-intro">Use the Additional message field to list one line per bottle size, scent and artwork version.</p>
    <div class="vpn-perfume-quote-layout">
        <div id="perfume-box-moq" class="vpn-perfume-guide-card vpn-perfume-quote-minimum">
            <h3>What’s the MOQ per design?</h3>
            <p><strong>1,000 boxes</strong> is the reference minimum for the folding carton, discovery set and burgundy magnetic box shown above. Your written quote confirms the minimum and whether quantities can be combined across scents or artwork versions.</p>
            <div class="vpn-perfume-buyer-actions">
                <a class="btn-primary" href="<?php echo esc_url($quote_url); ?>"><?php echo esc_html($profile['cta_label']); ?></a>
            </div>
        </div>
        <dl class="vpn-perfume-quote-inputs">
            <dt>Bottle</dt>
            <dd>Dimensions with cap, filled weight and number of bottles per box. Share a drawing or photo if available.</dd>
            <dt>Box</dt>
            <dd>Preferred box style, insert and finish. Share the artwork version and print requirements if available.</dd>
            <dt>Order</dt>
            <dd>Quantity per SKU, any packing requirements, delivery destination and required arrival date.</dd>
        </dl>
    </div>
    <section id="perfume-price-and-schedule" class="vpn-perfume-order-planning" aria-labelledby="perfume-price-and-schedule-title">
        <h3 id="perfume-price-and-schedule-title" class="vpn-perfume-guide-subheading">Price, Lead Time and Shipping</h3>
        <dl class="vpn-perfume-order-facts">
            <div>
                <dt>Price</dt>
                <dd>Unit price depends on size, board, insert, printing, finish and quantity. Ask us to itemise any sample or tooling fees and confirm case packing and freight.</dd>
            </div>
            <div>
                <dt>Lead time</dt>
                <dd><a href="<?php echo esc_url(home_url('/#faq')); ?>">VPN’s general planning ranges</a> are 7–15 days for sampling and 7–45 days for production after sample approval. Confirm the schedule for your design and quantity in the quote. Transit time is separate.</dd>
            </div>
            <div>
                <dt>Shipping form</dt>
                <dd>The folding carton can ship flat for assembly on your packing line. The burgundy magnetic rigid box ships assembled. Confirm the number of boxes per case and shipping terms for your order.</dd>
            </div>
        </dl>
    </section>
</section>

<section id="<?php echo esc_attr($profile['faq_anchor']); ?>" class="container" aria-labelledby="<?php echo esc_attr($profile['faq_anchor'] . '-title'); ?>">
    <h2 id="<?php echo esc_attr($profile['faq_anchor'] . '-title'); ?>">Perfume box buying questions</h2>
    <?php foreach ($profile['buyer_questions'] as $question => $answer) : ?>
        <details>
            <summary><?php echo esc_html($question); ?></summary>
            <p><?php echo esc_html($answer); ?></p>
        </details>
    <?php endforeach; ?>
    <div class="vpn-perfume-buyer-actions">
        <a href="<?php echo esc_url(home_url('/about/')); ?>">See VPN's packaging factory in Vietnam</a>
    </div>
</section>
