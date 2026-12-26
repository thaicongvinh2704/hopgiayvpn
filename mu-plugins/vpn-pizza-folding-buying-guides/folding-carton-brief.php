<?php
defined('ABSPATH') || exit;

$reference = get_page_by_path('custom-lotion-bottle-packaging-box', OBJECT, 'product');
$reference_image = $reference && 'publish' === $reference->post_status
    ? get_the_post_thumbnail($reference, 'medium_large', array(
        'alt' => 'Finished printed folding carton beside a lotion pump bottle',
        'loading' => 'lazy',
        'sizes' => '(max-width: 520px) calc(100vw - 72px), (max-width: 900px) 42vw, 250px',
    ))
    : '';
?>
<section class="container vpn-buying-review" id="folding-carton-sample-approval" aria-labelledby="folding-carton-sample-approval-title">
    <h2 id="folding-carton-sample-approval-title">How Do You Check a Folding Carton Before Production?</h2>
    <p>Test fit with the largest version you plan to pack. If a different version is heavier, include it in the handling check. Agree on what passes before recording the sample and its artwork revision.</p>
    <div class="vpn-review-formats">
        <article class="vpn-folding-review-example">
            <div>
                <h3>Example to review with your product</h3>
                <p>For a single-bottle retail carton, measure the filled bottle at its widest point and include the cap. Check that the insert supports the bottle, the cap clears the closed flaps and the base stays shut when the packed carton is lifted.</p>
            </div>
            <?php if ($reference_image) : ?>
                <figure>
                    <?php echo $reference_image; // WordPress attachment markup. ?>
                    <figcaption><a href="<?php echo esc_url(get_permalink($reference)); ?>">View the lotion bottle carton</a></figcaption>
                </figure>
            <?php endif; ?>
        </article>
        <article>
            <h3>Checks to record on the sample</h3>
            <ol>
                <li><strong>Fit and closure.</strong> Measure the erected inside size, record the filled weight and check for product movement. Look for lifted tuck flaps, open seams and distortion at the base.</li>
                <li><strong>Packing method.</strong> For hand packing, have the operator erect, load and close the sample. For machine packing, agree on a line trial and record the settings and any misfeeds or damaged flaps.</li>
                <li><strong>Board and print.</strong> Log the selected board grade, caliper and grain direction. Fold the printed sample to check for cracking or scuffing and scan any required barcode on the assembled carton.</li>
            </ol>
            <p>Record the dieline and artwork revisions, the accepted sample and any changes needed before the first production run. <a href="<?php echo esc_url(home_url('/how-to-check-printed-packaging-samples-before-mass-production/')); ?>">Read the printed sample approval guide</a>.</p>
        </article>
    </div>
</section>
<section class="container vpn-buying-review" id="folding-carton-buyer-worksheet" aria-labelledby="folding-carton-buyer-worksheet-title">
    <h2 id="folding-carton-buyer-worksheet-title">Prepare a folding carton brief for several SKUs</h2>
    <p>Use one row for each sellable SKU, artwork version and order quantity. If two versions use the same product shape, mark them as candidates to share a structure. Ask the factory to confirm whether the drawing, board and creases can be shared before it prices the run.</p>
    <table>
        <caption>Buyer fields to send with your quote request</caption>
        <thead><tr><th scope="col">Field</th><th scope="col">What to send or approve</th></tr></thead>
        <tbody>
            <tr><th scope="row">SKU and quantities</th><td>SKU code, artwork revision, first-run and repeat quantities for each version, and the target delivery date.</td></tr>
            <tr><th scope="row">Product and carton size</th><td>Maximum packed product L × W × H, filled weight, protrusions, insert parts and the target inside size if known. Label the units and the filling direction.</td></tr>
            <tr><th scope="row">Closure and packing line</th><td>Hand or machine filling, opening edge, tuck flap or exact bottom construction, and the sample test for closing, lifting or passing through the line.</td></tr>
            <tr><th scope="row">Paperboard and creases</th><td>Required appearance and handling. Ask for the proposed grade, grammage and caliper. Confirm grain direction relative to the main folds, converting settings and any cracking on the printed or finished sample.</td></tr>
            <tr><th scope="row">Artwork and case packing</th><td>Dieline and artwork file revisions, print and finish, code placement if applicable, pieces per case, shipping marks and receiving ZIP code.</td></tr>
        </tbody>
    </table>
    <h3>Decide which SKUs can share tooling</h3>
    <p>Two artwork versions can be candidates for one structural drawing if their product fit, inside dimensions, closure and insert match. A taller product, different base or change in board caliper can affect clearances and crease requirements. Request a breakdown of tooling, artwork setup, samples and case packing by SKU before comparing quotes.</p>
    <p><a class="btn-primary" href="<?php echo esc_url(home_url('/custom-packaging-boxes-manufacturer/#factory-quote')); ?>">Send your SKU brief to the factory</a></p>
    <p><a href="<?php echo esc_url(home_url('/what-is-a-dieline-in-packaging/')); ?>">Review the dieline before releasing artwork</a></p>
</section>
