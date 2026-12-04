<?php defined('ABSPATH') || exit; ?>
<section class="vpn-retail-set" id="retail-set-case-pack-guide">
        <p>Order by sellable set, count every matching lid and base, and calculate shipment volume from the measured outside size of each master carton. An order for 5,000 three-packs contains 15,000 complete boxes. With separate lids and bases, it contains 30,000 pieces before allowances.</p>

        <h2>Define what the retailer sells</h2>
        <p>A sellable set is the bundle a shopper buys. In a three-pack, that bundle contains three complete gift boxes. In a mixed set, record both the number of boxes and the quantity at each size. For a 4–4–2 mix with separate parts, the pack needs four pairs of small lid and base, four shirt-size pairs and two large pairs.</p>
        <p>For each configuration, record the size labels, artwork revision, outer band or sleeve and assembly instructions. Confirm the barcode with the brand owner or retailer for the retail set and for the shipping case where required. Check the packaging level again if the count per case changes. <a href="https://ref.gs1.org/standards/gtin-management/1.1.0/">GS1 GTIN Management Standard</a></p>

        <h2>Turn the order into a component and case count</h2>
        <ol>
            <li>Multiply sellable sets by boxes per set to get the number of complete boxes. For mixed sizes, repeat the calculation for each size.</li>
            <li>Multiply the complete boxes for each size by one lid and one base if the design uses two pieces. Record any agreed spare or replacement parts separately.</li>
            <li>Divide sellable sets by the approved sets per shipping case and round up for the booked carton count. Label any partial case with the actual number of sets it holds.</li>
            <li>Multiply the outside case dimensions in centimetres and divide by 1,000,000 to get cubic metres per case. Multiply by the number of those cases. Add any pallet dimensions, overhang or other case size as measured for the shipment.</li>
        </ol>

        <h2>Compare two pack specifications for 5,000 sellable sets</h2>
        <p>These are worked examples using assumed case dimensions and count. Use a packed production sample to obtain the values for a real quotation.</p>
        <table>
            <caption>Example counts and case volume</caption>
            <thead><tr><th scope="col">Measure</th><th scope="col">Same-size 3-pack</th><th scope="col">4–4–2 assortment</th></tr></thead>
            <tbody>
                <tr><th scope="row">Complete boxes</th><td>15,000</td><td>50,000</td></tr>
                <tr><th scope="row">Parts before spares</th><td>15,000 lids and 15,000 bases</td><td>50,000 lids and 50,000 bases</td></tr>
                <tr><th scope="row">Sets per case</th><td>40</td><td>20</td></tr>
                <tr><th scope="row">Cases</th><td>125</td><td>250</td></tr>
                <tr><th scope="row">Outside case L × W × H</th><td>48 × 36 × 30 cm</td><td>52 × 38 × 32 cm</td></tr>
                <tr><th scope="row">Case volume total</th><td>6.480 m³</td><td>15.808 m³</td></tr>
            </tbody>
        </table>
        <p>In the example assortment, 5,000 sets need 20,000 small, 20,000 shirt-size and 10,000 large boxes. Count lids and bases by size while checking one complete set. At 40 sets per case, an order of 5,050 sets needs 126 full cases and one case with 10 sets. Book the partial case at its actual outside size and weight.</p>

        <h2>Approve the packing sheet at the factory</h2>
        <p>Use a representative set and the agreed wrapper or band. Confirm that the size legend, barcode and count are readable with the pack closed. Open a packed case, remove a set and build one box of each size. Check again after opening if lids and bases remain easy to match. Record the approved case dimensions, gross weight, sets per case, partial-case instructions and any restrictions at the receiving warehouse.</p>
        <p>Ask each factory to quote the same units. List cost per complete retail set and ask for tooling, artwork setup, kitting, band or sleeve, outer cartons and delivery as separate lines. Use the same destination ZIP and shipment scope to compare quotes. <a href="<?php echo esc_url(vpn_seo_1212_apparel_catalog_url()); ?>">Compare folding carton styles for retail gift sets</a> or <a href="<?php echo esc_url(home_url('/custom-packaging-boxes-manufacturer/#factory-quote')); ?>">send your assortment and case limits to the factory</a>.</p>
</section>
