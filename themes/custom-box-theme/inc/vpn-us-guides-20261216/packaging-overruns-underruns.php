<?php
defined('ABSPATH') || exit;
return <<<'VPN_GUIDE'
<p>A delivery of 10,000 printed boxes can leave you 200 boxes short. If the printer sends 200 extra cartons for one product and 200 too few for another, the total on the receiving slip looks perfect. Your packing team still has 200 units of the second product with nowhere to go.</p>
<p>To check packaging overruns and underruns, compare the delivered count with the purchase order for each stock keeping unit (SKU). Apply the quantity tolerance at the level stated in the agreement. Then check whether the usable quantity meets the launch plan. Those two checks can give you different answers.</p>
<h2>What does a printer mean by an overrun or an underrun?</h2>
<p>An overrun means the quantity for a job exceeds the ordered amount. An underrun means it falls short. Ask which count the printer is referring to. A press operator can run extra sheets to allow for setup and rejects without ever shipping an extra finished box. The figure a buyer needs is the number of conforming boxes available for each design.</p>
<p>For example, a converter might print two versions together on a large sheet. A scuff on one part of the sheet can affect one version more often than the other. Later operations can also change the yield. By the time the factory counts glued cartons, the split between versions can differ from the planned split even when both started on the same sheet.</p>
<!-- vpn-us-image:stacks -->
<figure class="wp-block-image size-full"><img src="{{asset:stacks}}" width="1672" height="941" loading="lazy" decoding="async" alt="A worker records counts beside separate blue and gold carton samples"><figcaption>Identify each design before counting bundles. The carton colors stand for two separate SKUs in the example.</figcaption></figure>
<p>Ask for a count after conversion, sorted by the code your packing team uses. Two cartons can have identical dimensions and different ingredient panels, shade names or retailer artwork. The warehouse might have room for either carton, but a line packing the second product needs its own approved artwork.</p>
<h2>Does the quantity tolerance apply to each design or the whole order?</h2>
<p>Read the line that defines the allowance. If it says only “plus or minus 4%,” ask what the percentage applies to. The answer might be each purchase order line, each artwork version, a production run or the combined order. Resolve that question while both parties can still change the specification.</p>
<p>Consider an illustrative order for two printed designs. The buyer orders 6,000 blue cartons for product A and 4,000 gold cartons for product B. Assume the parties have agreed to a symmetrical 4% allowance on each design. All boxes in the receiving count have passed the agreed product checks. The percentage is an example for the calculation. Your supplier’s written terms determine the actual allowance.</p>
<table><thead><tr><th scope="col">Design</th><th scope="col">Ordered</th><th scope="col">Delivered</th><th scope="col">Variance</th></tr></thead><tbody>
<tr><td>A · Blue</td><td>6,000</td><td>6,200</td><td>+3.33%</td></tr>
<tr><td>B · Gold</td><td>4,000</td><td>3,800</td><td>−5.00%</td></tr>
<tr><td>Combined</td><td>10,000</td><td>10,000</td><td>0.00%</td></tr>
</tbody></table>
<p>Calculate each line’s variance as <strong>(delivered quantity − ordered quantity) ÷ ordered quantity × 100</strong>. Keep the unrounded counts for the acceptance decision. A percentage rounded to one decimal place can hide a difference of several cartons on a long run.</p>
<!-- vpn-us-image:range -->
<figure class="wp-block-image size-full"><img src="{{asset:range}}" width="1440" height="840" loading="lazy" decoding="async" alt="Design A at 6,200 falls inside its example range. Design B at 3,800 falls below 3,840."><figcaption>The shaded ranges use a hypothetical allowance of 4% in each direction, calculated separately for each design.</figcaption></figure>
<p>For A, 4% of 6,000 is 240. The permitted range runs from 5,760 to 6,240. The 6,200 delivered cartons fall inside the range. For B, 4% of 4,000 is 160. The lower limit is 3,840 and the upper limit is 4,160. A delivery of 3,800 falls below that lower limit.</p>
<p>If either boundary lands between whole boxes, agree how to round it before ordering. A packing line that loads full sleeves of cartons may also need the supplier to state whether it can send a partial sleeve. Record the count in individual boxes alongside the sleeve count.</p>
<h3>Should the buyer request 40 more boxes or 200?</h3>
<p>The answer depends on the decision. Forty more B cartons would bring the delivery to the agreed lower limit. Two hundred more would cover the planned 4,000 product units. If the supplier offers to make up 40, purchasing still needs a plan for 160 units of B.</p>
<!-- vpn-us-image:gap -->
<figure class="wp-block-image size-full"><img src="{{asset:gap}}" width="1440" height="840" loading="lazy" decoding="async" alt="Forty boxes reach the agreed floor while 200 are needed to meet the launch plan"><figcaption>Ask which gap a proposed makeup run will close.</figcaption></figure>
<p>This distinction works in the other direction too. If the factory had delivered 3,900 B cartons, that quantity would be within the example allowance. The brand would still have to postpone packing 100 units or find suitable inventory from an earlier delivery. A buyer can accept a shipment under the agreed terms and still face a launch shortage.</p>
<h2>How do you specify a hard minimum before printing?</h2>
<p>Work backward from the number of finished products you must release by a particular date. Check how many approved cartons are already free for that SKU. Ask the packer whether setup, line trials or retained samples will consume any units. A carton already reserved for a different retailer cannot count toward this launch.</p>
<p>Suppose you need 4,000 packed units on Monday, the packer requests 30 additional cartons for setup, and you have 80 usable cartons in storage. That leaves a requirement for 3,950 new B cartons before Monday. An agreement allowing delivery down to 3,840 leaves a possible gap of 110. Send those numbers to the printer before accepting the quote.</p>
<table><thead><tr><th scope="col">Your constraint</th><th scope="col">What to ask the printer to confirm</th></tr></thead><tbody>
<tr><td>A minimum number must arrive by a date</td><td>The minimum usable count per design, the delivery point and the date it must be there</td></tr>
<tr><td>Extra printed stock will be unusable</td><td>The maximum you can receive and whether exact-count production changes price or timing</td></tr>
<tr><td>You can accept a limited surplus</td><td>The cap for each SKU, the billing basis and who can authorize an exception</td></tr>
</tbody></table>
<p>Published policies differ. <a href="https://www.okgopackaging.com/learn/overruns-underruns/">Ok-Go Packaging’s explanation of box counts</a> describes why plants allow for setup and inspection losses. <a href="https://usaboxmaker.com/terms-conditions/">USA Box Maker’s terms</a> discuss a possible charge for an exact count. Treat these as examples of questions worth asking your own converter. Neither establishes the terms for a VPN Paper Box order.</p>
<h2>Which quantity belongs on the invoice?</h2>
<p>Start with the billing basis in the accepted quote. Some arrangements use actual accepted units at a stated unit price. Others specify a fixed job price. If the language is unclear, ask the supplier to show a worked invoice for one line that runs high and one that runs low. A correct physical count alone cannot resolve a pricing disagreement.</p>
<!-- vpn-us-image:invoice -->
<figure class="wp-block-image size-full"><img src="{{asset:invoice}}" width="1440" height="840" loading="lazy" decoding="async" alt="Two hundred additional A cartons add $80 while 200 fewer B cartons remove $110"><figcaption>Illustrative prices for accepted units. The same total quantity can produce a different invoice.</figcaption></figure>
<p>Even with the same total number of boxes, the invoice can change. Suppose the agreed unit prices are $0.40 for A and $0.55 for B. The original order value is $2,400 plus $2,200, or $4,600. If the buyer explicitly accepts both delivered quantities and the agreement bills those units, the calculation becomes $2,480 plus $2,090, or $4,570. The $30 difference says nothing about the cost of stopping the B packing line.</p>
<p>These are hypothetical unit prices, excluding freight, tooling, taxes and any corrective work. Keep the supplier’s proposed charge for resolving the shortage on a separate line so you can see what the decision will cost.</p>
<h3>What changes if some cartons are damaged?</h3>
<p>Keep the physical receipt and the quality decision in separate columns. If 3,800 B cartons arrived and 60 are on hold, record 3,800 received and 3,740 available pending review. Preserve the affected bundle references and photos. Use the agreed <a href="{{site}}/paper-box-quality-control-checklist/">paper box quality checks</a> to resolve that hold. Combining the 60 with the original shortage would make it harder to identify whether the next step is a recount, a quality review or additional production.</p>
<h2>What should you put in writing before the factory ships?</h2>
<p>Ask for an exception report while the cartons are still at the factory. Name the person who can accept a variance and set a deadline for a decision. A warehouse receiving clerk may be able to verify the count without having authority to approve extra charges or a change to the product mix.</p>
<p>Here is a short message a buyer could send for the two-design example.</p>
<blockquote><p>Please show the final usable count for blue A and gold B separately. We need 4,000 B cartons for the launch. Your count of 3,800 is 40 below the agreed lower limit and 200 below our packing plan. Please confirm the earliest date for the full balance, the cost of a separate shipment and how you propose to invoice the extra A cartons. Hold any change to the agreed split for written approval.</p></blockquote>
<h2>Questions about uneven print quantities</h2>
<h3>Can the two designs offset each other?</h3>
<p>Only rely on a combined allowance if the written agreement allows that calculation. Check the operational impact separately. Packaging printed for a different product is rarely interchangeable, even if it uses the same cutting die.</p>
<h3>Should I automatically increase every order by the tolerance percentage?</h3>
<p>First check whether the supplier can commit to a minimum. Adding the same percentage to the order may still fall short because the downward allowance applies to the new, larger order. For example, 4,160 reduced by 4% gives 3,993.6 before whole-unit rounding.</p>
<h3>What should I send when the same box has several artworks?</h3>
<p>For a <a href="{{site}}/products/custom-printed-paper-boxes/">multi-design printed box order</a>, send VPN Paper Box one row per artwork with the target, minimum usable count, maximum acceptable delivery and required arrival date. Flag the line that would stop your launch first. That gives the estimating team a clear reason to price a tighter count on that particular design.</p>
VPN_GUIDE;
