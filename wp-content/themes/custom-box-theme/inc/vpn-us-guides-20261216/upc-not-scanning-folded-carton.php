<?php
defined('ABSPATH') || exit;
return <<<'VPN_GUIDE'
<p>When a UPC scans on a flat sheet but fails on a finished carton, start by finding the first stage where the result changes. Compare the same artwork revision before finishing, after finishing and on the assembled pack with the product inside. Keep the reader and test conditions consistent. Save a sample from each stage before requesting a change to the artwork.</p>
<p>A failed checkout is easy to describe as a barcode problem. It can take three different people to fix it. The printer needs to know whether the scanner read the bars. The brand needs to know which number the scanner returned. The retailer needs to know whether its system recognizes that number.</p>
<h2>Did the scanner fail to read, or did it return an unexpected number?</h2>
<p>Ask the person reporting the failure what appeared on the screen. A photo of a checkout message can help, but the most useful evidence is the captured number, if there was one. Compare it with the identifier the brand approved for that specific size and variant.</p>
<!-- vpn-us-image:triage -->
<figure class="wp-block-image size-full"><img src="{{asset:triage}}" width="1440" height="840" loading="lazy" decoding="async" alt="First checks for no data, unexpected digits or a correct item identifier that the store cannot match"><figcaption>Record the actual reader output before assigning the issue to the printer or retailer.</figcaption></figure>
<table><thead><tr><th scope="col">Observation</th><th scope="col">First check</th><th scope="col">Who can help</th></tr></thead><tbody>
<tr><td>No data returned</td><td>Try a known readable item on the same device, then compare the affected carton with its flat sample.</td><td>Packaging or print team</td></tr>
<tr><td>A number appears but differs from the expected one</td><td>Check the artwork version, the item reference and the reader’s output settings.</td><td>Brand data owner and prepress team</td></tr>
<tr><td>The expected number appears but the item is unknown</td><td>Check the retailer’s listing, store system and release date for that item.</td><td>Retailer or product data team</td></tr>
</tbody></table>
<p>Preserve leading zeros when recording the result. A spreadsheet can remove them if a column treats an identifier as a number. Some systems also display a product identifier in a different format. Ask the data owner to compare like with like before anyone creates a replacement symbol.</p>
<p>If the device reads a different code on a nearby label, isolate the intended symbol for a diagnostic check. Keep a second photo of the complete, unaltered pack. The retailer will need to see the arrangement shoppers actually encounter.</p>
<h2>At which stage does the UPC become hard to read?</h2>
<p>Start with samples from the same job and artwork revision. If the printer has retained a sheet, ask which position on that sheet produced the carton. A sample from a different position can still be useful, but it introduces another variable. Write down that limitation alongside the result.</p>
<!-- vpn-us-image:pair -->
<figure class="wp-block-image size-full"><img src="{{asset:pair}}" width="1672" height="941" loading="lazy" decoding="async" alt="Two mint carton samples beside a handheld reader, one flat and one assembled"><figcaption>Example comparison setup. Use the same approved identifier and revision for the physical test. The pictured codes are illustrative.</figcaption></figure>
<p>Set one carton aside in the condition in which the problem occurred. Do not peel off a label, flatten a crease or remove the contents until you have photographed the affected area. A carton that reads perfectly once someone presses the panel flat can be particularly informative. It is also very easy to destroy that evidence by pressing every sample flat.</p>
<h3>Build a comparison that the printer can repeat</h3>
<p>Use one reader with the same settings, working distance, orientation and lighting for the first comparison. Record the model and, if available, the setup used at the store. Follow the device instructions. Change one condition at a time after you have recorded the baseline.</p>
<table><thead><tr><th scope="col">Sample state</th><th scope="col">Illustrative result</th><th scope="col">Next question</th></tr></thead><tbody>
<tr><td>Printed sheet before finishing</td><td>Expected number returned</td><td>Can the same symbol be read after the surface treatment?</td></tr>
<tr><td>Finished blank before folding</td><td>Expected number returned</td><td>What happens when the side seam and closure take their final shape?</td></tr>
<tr><td>Erected carton, empty</td><td>Expected number returned</td><td>Does the product or insert change the panel?</td></tr>
<tr><td>Filled and closed carton</td><td>Intermittent read</td><td>Does the panel bow, or does another component cover part of the symbol?</td></tr>
</tbody></table>
<p>This example narrows the investigation to the loaded pack. It does not prove that pressure from the contents caused the failure. Try another unit from the same run and compare the panel profiles. If the only available samples are a PDF and a finished box, say that the intermediate stages were unavailable. A screen image cannot show what the ink, surface treatment and folding process did to the board.</p>
<h2>What changes when the carton is folded and filled?</h2>
<p>Inspect the whole panel before zooming in on the black bars. A designer sees the artwork on a flat drawing. The checkout reader sees a physical surface with edges, reflections and sometimes a label applied by the filling line.</p>
<!-- vpn-us-image:zones -->
<figure class="wp-block-image size-full"><img src="{{asset:zones}}" width="1440" height="840" loading="lazy" decoding="async" alt="A dotted fold line falls outside the clear area on the left and crosses the margin on the right"><figcaption>The shaded areas show the quiet zones. The sketch is schematic and does not specify production dimensions.</figcaption></figure>
<h3>Check the clear space beside the bars</h3>
<p>The blank margins to the left and right of a linear barcode are its quiet zones. Look for small text, background patterns, an overprint, a second label or a fold that intrudes on those margins. Include both ends of the symbol in your photo. A tight crop of the bars can hide the very feature the printer needs to inspect.</p>
<p>Compare the approved design with the printed blank and the final carton. If the blank already shows an intrusion, review the file and print registration. If the obstruction appears only after packing, check where the filling line applies labels or seals. Moving the artwork may be unnecessary if an applied label is in the wrong place.</p>
<h3>Look along the panel from the side</h3>
<p>Place the empty and filled cartons side by side. Sight along the face that carries the UPC. A bottle shoulder, an insert tab or a tight closure can push a small area outward. Check whether the bars or the surrounding clear space approach a score, a curved edge or the seam where two thicknesses of board overlap.</p>
<p>Use the current <a href="https://www.gs1us.org/upcs-barcodes-prefixes/how-to-use-your-upc-barcodes/place-barcodes-on-products">GS1 US placement and printing guidance</a> when evaluating a different position. It addresses smooth surfaces, space around the symbol, color contrast and placement away from edges. Have the printer check the proposed size and position against the requirements for the specific symbol and scanning environment.</p>
<h3>Compare the surface under the same light</h3>
<p>If the result changed as soon as the flat sheet was coated, compare the finished and unfinished surfaces before changing the carton structure. Look for reflections across the bars, poor contrast, broken print and spaces that appear filled in. Take a second photograph at an angle that shows the finish. Keep the original straight-on view for comparison.</p>
<p>A change in angle that produces a successful read is a useful clue. Asking a cashier to find that one angle for every carton is a poor release criterion. Ask the printer to evaluate a production-equivalent sample with the intended finish.</p>
<h2>When do you need formal barcode verification?</h2>
<p>A reader returning the correct number establishes that the device decoded that sample under those conditions. A barcode verifier measures symbol quality and reports a grade. A successful phone scan cannot supply that grade.</p>
<!-- vpn-us-image:verify -->
<figure class="wp-block-image size-full"><img src="{{asset:verify}}" width="1440" height="840" loading="lazy" decoding="async" alt="A reader decodes an item number while a verifier measures print quality and reports a grade"><figcaption>A verification report should identify the sample and surface finish that were evaluated.</figcaption></figure>
<a href="https://support.gs1.org/support/solutions/articles/43000734152-how-can-i-measure-the-quality-of-my-printed-barcodes-/">GS1’s guidance on printed barcode quality</a> describes the use of a compliant verifier and points to reporting guidance. Before booking a test, ask the retailer or brand owner which specification, acceptance criterion, sample state and report format apply to this item. Identify who will perform the check and which physical samples the report will cover.
<p>If a report already exists, match its sample ID, print revision and finish to the problem carton. A result for an earlier proof may answer a different question. If the barcode passes the specified check and still fails at a particular lane, keep the report and ask the retailer to compare the reader setup with a lane that works.</p>
<h2>What should you send back to the printer?</h2>
<p>Send a short record that another person can reproduce. The following example describes a hypothetical issue with a skincare carton.</p>
<blockquote><p>Revision C, print lot L17. The finished flat blank and empty carton return the expected item number on our test reader. With the bottle and insert fitted, the back panel bows near the right edge of the UPC. Some attempts return no data. We have retained a flat blank, an empty carton and two loaded units. Please check the panel shape and clear space with the insert fitted before proposing a file change.</p></blockquote>
<p>Add the actual expected number, device details, photos and any retailer instructions to the record you send privately. Ask for the result of the same comparison after the proposed correction. If the position changes, have the brand approve the new artwork revision and repeat the <a href="{{site}}/how-to-check-printed-packaging-samples-before-mass-production/">printed sample review</a> on a finished carton.</p>
<h2>Questions before approving the print run</h2>
<h3>Does a phone scan mean the carton is ready for retail?</h3>
<p>It gives you one observation. Confirm the retailer’s acceptance requirements and obtain the requested evidence before releasing the run. Keep the item data check separate from any print quality report.</p>
<h3>Should the designer make the barcode larger?</h3>
<p>First establish which step changed the result. Enlarging a symbol in the same space may leave too little clear area or push it closer to a fold. Review the available panel and the approved <a href="{{site}}/how-to-prepare-artwork-for-printed-paper-boxes/">print artwork</a> together before resizing anything.</p>
<h3>Can I request a sample with the actual finish?</h3>
<p>When you <a href="{{site}}/products/folding-carton-boxes/">review a printed folding carton sample</a> with VPN Paper Box, send the planned UPC position, the filled product dimensions and the intended surface finish. Ask which production steps the sample will reproduce and identify any independent verification the retailer requires.</p>
VPN_GUIDE;
