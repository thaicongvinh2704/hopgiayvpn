<?php
defined('ABSPATH') || exit;
// Keep the instructions and original buyer paths available even without JavaScript.
?>
<section id="buying-brief" class="vpb-section vpn-plan" aria-labelledby="buying-brief-title">
    <div class="vpb-shell">
        <div class="vpn-plan-heading">
            <div>
                <p class="vpb-eyebrow">For restaurant chains &amp; distributors</p>
                <h2 id="buying-brief-title"><span id="vpn-plan-title">Plan one delivery across several sizes</span></h2>
                <p>Enter a separate line for each box size and print version going to the same destination. Use the quantity for one delivery. Keep your annual forecast separate so it doesn’t inflate the order.</p>
            </div>
            <svg class="vpn-stack" viewBox="0 0 214 122" aria-hidden="true" fill="none" stroke="#296487" stroke-width="1.6" stroke-linejoin="round">
                <path fill="#dbecf2" d="M9 73l108-27 87 29v16l-107 27L9 89Z"/>
                <path fill="#f3fafb" d="M9 73l108-27 87 29-107 27Z"/><path d="M97 102v16M39 83l1 6 20 7v-6"/>
                <path fill="#c8deeb" d="M24 53l90-23 75 24v16L99 93 24 69Z"/>
                <path fill="white" d="M24 53l90-23 75 24-90 23Z"/><path d="M99 77v16M50 62v6l19 6v-6"/>
                <path fill="#dbecf2" d="M41 24L114 6l58 19v16l-73 19-58-20Z"/>
                <path fill="#fff" d="M41 24L114 6l58 19-73 19Z"/><path d="M99 44v16M61 31v6l17 6v-6"/>
                <path stroke="#14806e" stroke-width="2.3" d="M89 23l20-5 15 5-20 5zM97 31l13 4 18-5"/>
            </svg>
        </div>
        <div class="vpn-plan-tools" hidden>
            <div class="vpn-order-panel">
                <div class="vpn-order-lines">
                    <div id="vpn-order-items"></div>
                    <button type="button" class="vpn-soft" data-act="add">+ Add a size or design</button>
                    <details class="vpn-fit">
                        <summary>Need help estimating the inside size?</summary>
                        <p>Measure the widest baked pizza, including any liner or board. Enter the clearance you want for each side and above the toppings. A round pizza uses a square footprint.</p>
                        <div class="vpn-fields">
                            <label>Format<select id="vpn-shape"><option value="round">Round pizza</option><option value="rect">Flatbread</option></select></label>
                            <label>Units<select id="vpn-unit"><option value="in">Inches</option><option value="mm">Millimeters</option></select></label>
                            <label><span id="vpn-length-label">Diameter</span><input type="number" step="any" inputmode="decimal" id="vpn-length"></label>
                            <label hidden>Width<input type="number" step="any" inputmode="decimal" id="vpn-width"></label>
                            <label>Food height<input type="number" step="any" inputmode="decimal" id="vpn-height"></label>
                            <label>Gap per side<input type="number" step="any" inputmode="decimal" id="vpn-gap"></label>
                            <label>Gap above<input type="number" step="any" inputmode="decimal" id="vpn-top"></label>
                        </div>
                        <button type="button" class="vpn-soft" data-act="fit">Estimate inside size</button>
                        <p id="vpn-fit-answer" role="status"></p>
                        <button type="button" hidden class="vpn-soft" data-act="use">Use this size</button>
                        <p class="vpn-note">Add twice the side gap to each footprint dimension and the top gap to the height. These are target inside dimensions. Confirm the folded sample before approving the cutting layout.</p>
                    </details>
                </div>
                <aside class="vpn-total" aria-label="Order summary">
                    <p class="vpb-eyebrow">Boxes per delivery</p>
                    <output id="vpn-order-count" aria-live="polite">0</output>
                    <p id="vpn-order-summary">Add the size and quantity for your first run.</p>
                    <label>Delivery schedule <span>(optional)</span><input id="vpn-schedule" type="text" maxlength="100" placeholder="e.g. Every six weeks"></label>
                    <button type="button" class="vpb-button" data-act="apply">Add to my quote <span aria-hidden="true">↑</span></button>
                    <p class="vpn-note">Review and edit the details in the quote form before sending.</p>
                    <p id="vpn-order-alert" role="alert"></p>
                </aside>
            </div>
            <template id="vpn-item-template">
                <div class="vpn-item">
                    <label>Inside size or pizza size<input data-field="size" maxlength="72" placeholder="e.g. 14-inch pizza"></label>
                    <label>Print version <span>(optional)</span><input data-field="art" maxlength="60" placeholder="e.g. Main logo"></label>
                    <label>Boxes<input data-field="qty" type="number" min="1" step="1" inputmode="numeric"></label>
                    <button type="button" data-act="remove" class="vpn-remove">Remove</button>
                </div>
            </template>
        </div>
        <div class="vpn-plan-foot">
            <p>For a repeat run, send your approved artwork revision and any changes to the board, print faces or vents. For a new design, a photo of your existing box is a useful starting point.</p>
            <div><a href="<?php echo esc_url(wp_make_link_relative(home_url('/contact/'))); ?>">Get a pizza-box quote →</a>
            <a href="<?php echo esc_url(wp_make_link_relative($args['category_url'])); ?>">Compare pizza box formats →</a></div>
        </div>
    </div>
</section>
