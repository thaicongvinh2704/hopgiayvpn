<?php defined('ABSPATH') || exit; ?>
<section class="vpb-section vpn-plan vpn-export" id="vpb-export" aria-labelledby="vpn-export-title">
    <div class="vpb-shell">
        <div class="vpb-section-heading">
            <p class="vpb-eyebrow">Shipping from Vietnam</p>
            <h2 id="vpn-export-title">Compare the cost per box at your warehouse</h2>
            <p>For a US delivery, send the receiving ZIP code, the warehouse appointment requirements and the date the boxes must arrive. Ask for the production date and transit estimate separately.</p>
        </div>
        <div class="vpn-buy-grid">
            <div>
                <h3>Check the pack before comparing freight</h3>
                <p>A finished pizza box and the carton holding flat blanks have different dimensions. Ask for the number of blanks per shipping carton, its outside dimensions, gross weight and whether the shipment uses pallets.</p>
                <p>If two quotes use different pack counts, compare the cost for the same number of boxes delivered to the same address. Include setup and sample charges, freight and any destination costs outside the supplier’s quote. Count each cost once.</p>
            </div>
            <div class="vpn-example">
                <p class="vpb-eyebrow">Worked example · One box size</p>
                <h3>How many cartons for 24,050 boxes?</h3>
                <p>At 200 boxes per carton, you need 120 full cartons and one partly filled carton. If all 121 measure 50 × 40 × 30 cm outside, each occupies 0.06 m³.</p>
                <strong>121 cartons × 0.06 m³ = 7.26 m³</strong>
                <p class="vpn-note">Illustrative packing only. Use the confirmed packing list for your order, including any pallet or overhang.</p>
            </div>
        </div>
        <details class="vpn-shipping-tool vpn-plan-tools" hidden>
            <summary>Calculate shipping volume and container fit</summary>
            <div class="vpn-ship-body">
                <p>Use one uniform carton size per calculation. Include any partial carton at its actual outer size. For mixed loads, calculate each group separately and add the volumes.</p>
                <div class="vpn-fields">
                    <label>Total boxes<input id="vpn-ship-count" type="number" inputmode="numeric" min="1"></label>
                    <label>Boxes per carton<input id="vpn-pack" type="number" inputmode="numeric" min="1"></label>
                    <label>Length (cm)<input id="vpn-cl" type="number" inputmode="decimal" step="any"></label>
                    <label>Width (cm)<input id="vpn-cw" type="number" inputmode="decimal" step="any"></label>
                    <label>Height (cm)<input id="vpn-ch" type="number" inputmode="decimal" step="any"></label>
                </div>
                <button type="button" class="vpn-soft" data-act="volume">Calculate CBM</button>
                <p id="vpn-volume-answer" role="status"></p>
                <details class="vpn-load">
                    <summary>Estimate a floor-loaded container</summary>
                    <p>Use the available space after allowing for the door, handling clearance and securing materials. Ask your forwarder for the remaining cargo weight allowance and confirm the stacking limit for these cartons.</p>
                    <div class="vpn-fields">
                        <label>Usable length (cm)<input id="vpn-l" type="number" inputmode="decimal" step="any"></label>
                        <label>Usable width (cm)<input id="vpn-w" type="number" inputmode="decimal" step="any"></label>
                        <label>Usable height (cm)<input id="vpn-h" type="number" inputmode="decimal" step="any"></label>
                        <label>Max. layers<input id="vpn-layers" type="number" inputmode="numeric" min="1"></label>
                        <label>Gross kg per carton<input id="vpn-mass" type="number" inputmode="decimal" step="any"></label>
                        <label>Available kg<input id="vpn-payload" type="number" inputmode="decimal" step="any"></label>
                    </div>
                    <button type="button" class="vpn-soft" data-act="load">Estimate carton count</button>
                    <p id="vpn-load-answer" role="status"></p>
                    <p class="vpn-note">This estimate compares two uniform upright layouts, with all cartons facing the same way in each layout. It excludes pallets, mixed orientations and weight distribution. Have the forwarder verify the loading plan before booking.</p>
                </details>
            </div>
        </details>
    </div>
</section>
