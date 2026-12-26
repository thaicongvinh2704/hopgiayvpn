<?php
/**
 * Template Name: Packaging Landing Page
 *
 * B2B money page for global custom packaging buyers.
 */

add_filter('language_attributes', function () {
    return 'lang="en-US"';
});

get_header();

$theme_uri = get_template_directory_uri();
$quote_url = '#factory-quote';

$landing_url = function_exists('custom_box_get_packaging_money_page_url')
    ? custom_box_get_packaging_money_page_url()
    : home_url('/custom-packaging-boxes-manufacturer/');

$fallback_products_url = home_url('/products/');
$contact_url = home_url('/contact/');
$quick_quote_status = isset($_GET['quote_status']) ? sanitize_key(wp_unslash($_GET['quote_status'])) : '';
$quick_quote_messages = array(
    'success'      => 'Thank you. Your details were sent successfully. Sales will follow up about your packaging project.',
    'failed'       => 'We could not send your request right now. Please try again or email sales.vpn@hopgiayvpn.com.',
    'missing'      => 'Please enter your name and a valid email address.',
    'invalid'      => 'Your form session expired. Please refresh the page and try again.',
    'spam'         => 'Your request could not be verified. Please refresh the page and try again.',
    'rate_limited' => 'Too many requests were sent. Please wait a few minutes and try again.',
);

$materials = array(
    array('Ivory Board', 'A smooth white paperboard for cosmetics, retail boxes, medicine packaging, and products that need clean full-color printing at a practical cost.'),
    array('Kraft Paper', 'A brown or white paper direction for sleeves, bags and selected retail or gift packaging. Confirm the grade, print appearance, barrier and any food-contact requirements for the intended use.'),
    array('Art Paper', 'Often used as wrapping paper for rigid boxes when brands need refined color, texture, lamination, foil, or embossing on premium packaging.'),
    array('Duplex Board', 'A cost-conscious paperboard for larger folding cartons and consumer packaging where structure and print value need to stay balanced.'),
    array('Greyboard', 'The core material for rigid boxes, drawer boxes, magnetic boxes, and gift sets that require strong structure and premium presentation.'),
    array('Corrugated Paperboard', 'A stronger option for mailer boxes, ecommerce packaging, export cartons, and projects that need more protection during shipping.'),
    array('Recycled Paper Options', 'Discuss the available grade, recycled-content documentation, print appearance and stiffness for the chosen structure. Any certification or environmental claim must match the selected material and supporting documents.'),
);

$finishes = array(
    'Offset printing',
    'Digital printing',
    'Pantone color support',
    'Matte lamination',
    'Gloss lamination',
    'Soft-touch lamination',
    'Foil stamping',
    'Embossing',
    'Debossing',
    'Spot UV',
    'Die-cutting',
    'Custom inserts',
);

$capabilities = array(
    'Direct production support from Vietnam',
    'Sample before mass production',
    'Artwork and dieline checking',
    'Material and structure consultation',
    'Quality checks at each production stage',
    'Carton or shrink-wrapped-bundle packing',
    'International B2B enquiries with destination-specific packing and freight discussion',
);

$process_steps = array(
    array('01', 'Share Project Details', 'Send product type, size, quantity, artwork status, and delivery country.'),
    array('02', 'Confirm Material & Structure', 'Choose paper material, box style, insert needs, printing, and finishing direction.'),
    array('03', 'Review Dieline & Artwork', 'Check dieline, logo placement, bleed, color notes, and production details.'),
    array('04', 'Review the Custom Sample', 'Sampling takes 7–15 days depending on the order. Review fit, opening, artwork and finish before approval.'),
    array('05', 'Approve Bulk Production', 'Production takes 7–45 days after sample approval, depending on quantity, structure and finishing.'),
    array('06', 'Check Quality & Pack', 'Check quality at each production stage and pack in cartons or shrink-wrapped bundles as agreed.'),
    array('07', 'Coordinate Delivery', 'Support shipment discussion for importers, distributors, agencies, and B2B buyers.'),
);

$comparison_rows = vpn_packaging_supplier_comparison();

$formats = array(
    array('Rigid Boxes', 'For premium gifts and sets. Check lid fit and how the insert holds each item.', 'rigid-boxes', 'rigid-boxes.webp'),
    array('Folding Cartons', 'For printed retail packs. Review the closure and how your team will load and assemble the carton.', 'folding-carton-boxes', 'folding-carton-boxes-v2.webp'),
    array('Corrugated Mailer Boxes', 'For e-commerce and shipping. Choose the board and insert around the packed weight and delivery route.', 'corrugated-mailer-boxes', 'corrugated-mailer-boxes.webp'),
    array('Paper Bags with Logo', 'For retail and gifting. Match the bag size and handles to the load and print.', 'paper-bags-with-logo', 'paper-bags-with-logo.webp'),
);

$faqs = vpn_packaging_supplier_faqs();
?>

<main class="vpn-packaging-money-page">
    <section class="vpn-packaging-hero">
        <div class="container vpn-packaging-hero-grid">
            <div class="vpn-packaging-hero-copy">
                <nav class="vpn-supplier-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page">Custom packaging manufacturer</span></nav>
                <h1>Custom Packaging Manufacturer in Vietnam</h1>
                <p>VPN is a custom paper packaging manufacturer in Vietnam producing made-to-order rigid boxes, folding cartons and corrugated mailers for B2B buyers. Our team in Ho Chi Minh City can help you choose the structure, print and inserts for your product, including options for printed paper bags.</p>
                <div class="vpn-packaging-actions">
                    <a class="btn-primary" href="<?php echo esc_url($quote_url); ?>">Request a Factory Quote</a>
                    <a class="btn-outline" href="#packaging-categories">View Packaging Categories</a>
                </div>
                <dl class="vpn-supplier-hero-facts">
                    <div><dt>General starting MOQ</dt><dd>1,000 units</dd></div>
                    <div><dt>Custom sample</dt><dd>7–15 days</dd></div>
                    <div><dt>Production after approval</dt><dd>7–45 days</dd></div>
                </dl>
                <p class="vpn-supplier-hero-note">MOQ and timing depend on your design. Freight transit is separate.</p>
            </div>
            <aside class="vpn-packaging-quick-card" id="hero-quick-quote" aria-labelledby="hero-quick-quote-title">
                <button class="vpn-supplier-quick-toggle" type="button" aria-controls="hero-quick-quote-body" aria-expanded="true" hidden>Get a Quick Quote</button>
                <div class="vpn-supplier-quick-body" id="hero-quick-quote-body">
                <div class="vpn-packaging-quick-card-head">
                    <h2 id="hero-quick-quote-title">Get a Quick Quote</h2>
                    <p>Leave your email and project details so sales can follow up with packaging options and a quotation.</p>
                </div>

                <div
                    class="vpn-packaging-quick-message<?php echo $quick_quote_status && isset($quick_quote_messages[$quick_quote_status]) ? ' vpn-packaging-quick-message-' . esc_attr($quick_quote_status) : ''; ?>"
                    role="status"
                    aria-live="polite"
                    <?php echo $quick_quote_status && isset($quick_quote_messages[$quick_quote_status]) ? '' : 'hidden'; ?>
                ><?php echo $quick_quote_status && isset($quick_quote_messages[$quick_quote_status]) ? esc_html($quick_quote_messages[$quick_quote_status]) : ''; ?></div>

                <form class="vpn-packaging-quick-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                    <input type="hidden" name="action" value="custom_box_quote_form">
                    <input type="hidden" name="quote_source" value="packaging_landing_quick_form">
                    <input type="hidden" name="form_location" value="hero">
                    <input type="hidden" name="form_anchor" value="hero-quick-quote">
                    <input type="hidden" name="product_name" value="Custom packaging quick inquiry">
                    <input type="hidden" name="current_page_url" value="<?php echo esc_url($landing_url); ?>">
                    <?php
                    if (function_exists('custom_box_quote_form_nonce_field')) {
                        custom_box_quote_form_nonce_field();
                    } else {
                        wp_nonce_field('custom_box_quote_form', 'custom_box_quote_nonce');
                    }
                    ?>
                    <?php custom_box_quote_form_anti_spam_fields('quote'); ?>

                    <div class="vpn-packaging-quick-fields">
                        <label>
                            <span>Your name</span>
                            <input type="text" name="full_name" autocomplete="name" placeholder="Full name" required>
                        </label>
                        <label>
                            <span>Email address</span>
                            <input type="email" name="email" autocomplete="email" placeholder="name@company.com" required>
                        </label>
                        <label>
                            <span>Packaging type</span>
                            <select name="stock_option" required>
                                <option value="" selected disabled>Select type</option>
                                <option value="Folding carton">Folding carton</option>
                                <option value="Rigid box">Rigid box</option>
                                <option value="Corrugated box">Corrugated box</option>
                                <option value="Paper bag">Paper bag</option>
                                <option value="Paper tube">Paper tube</option>
                                <option value="Other / Not sure">Other / Not sure</option>
                            </select>
                        </label>
                        <label>
                            <span>Quantity</span>
                            <input type="text" name="quantity" inputmode="numeric" placeholder="e.g. 1,000 pcs" required>
                        </label>
                        <label>
                            <span>Delivery country</span>
                            <select name="country" autocomplete="country-name" required>
                                <option value="" selected disabled>Select country</option>
                                <option value="United States">United States</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="Australia">Australia</option>
                                <option value="Canada">Canada</option>
                                <option value="Germany">Germany</option>
                                <option value="France">France</option>
                                <option value="Netherlands">Netherlands</option>
                                <option value="United Arab Emirates">United Arab Emirates</option>
                                <option value="Saudi Arabia">Saudi Arabia</option>
                                <option value="India">India</option>
                                <option value="Japan">Japan</option>
                                <option value="South Korea">South Korea</option>
                                <option value="Singapore">Singapore</option>
                                <option value="Other">Other</option>
                            </select>
                        </label>
                        <label>
                            <span>Phone / WhatsApp <small>Optional</small></span>
                            <input type="tel" name="phone" autocomplete="tel" placeholder="+84 123 456 789">
                        </label>
                    </div>

                    <?php custom_box_quote_form_recaptcha_fields(); ?>
                    <button type="submit">
                        Get My Quote
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                    <p class="vpn-packaging-quick-foot">
                        <span>Free quotation</span>
                        <i aria-hidden="true">•</i>
                        <span>No obligation</span>
                    </p>
                </form>
                </div>
                <script>
                    (function() {
                        var form = document.querySelector('.vpn-packaging-quick-form');
                        if (!form || form.dataset.quickQuoteReady) {
                            return;
                        }

                        form.dataset.quickQuoteReady = '1';
                        var card = form.closest('#hero-quick-quote');
                        var toggle = card.querySelector('.vpn-supplier-quick-toggle');
                        function setQuickQuoteOpen(open) {
                            card.classList.toggle('is-expanded', open);
                            toggle.setAttribute('aria-expanded', String(open));
                        }
                        function openQuickQuoteAtAnchor() {
                            if (window.location.hash === '#hero-quick-quote') {
                                setQuickQuoteOpen(true);
                            }
                        }
                        card.dataset.quickCollapsible = '';
                        setQuickQuoteOpen(!card.querySelector('.vpn-packaging-quick-message').hidden);
                        openQuickQuoteAtAnchor();
                        toggle.hidden = false;
                        toggle.addEventListener('click', function() {
                            setQuickQuoteOpen(toggle.getAttribute('aria-expanded') !== 'true');
                        });
                        window.addEventListener('hashchange', openQuickQuoteAtAnchor);
                        var iframeName = 'vpn_packaging_quick_quote_' + Date.now();
                        var iframe = document.createElement('iframe');
                        var submitted = false;
                        var button = form.querySelector('button[type="submit"]');
                        var message = card.querySelector('.vpn-packaging-quick-message');

                        iframe.name = iframeName;
                        iframe.hidden = true;
                        iframe.style.display = 'none';
                        iframe.title = 'Quick quote submission';
                        form.parentNode.appendChild(iframe);

                        form.addEventListener('submit', function(event) {
                            event.preventDefault();
                            form.target = iframeName;
                            submitted = true;

                            if (message) {
                                message.hidden = false;
                                message.className = 'vpn-packaging-quick-message vpn-packaging-quick-message-pending';
                                message.textContent = 'Sending your request...';
                            }
                            if (button) {
                                button.disabled = true;
                            }

                            HTMLFormElement.prototype.submit.call(form);
                        });

                        iframe.addEventListener('load', function() {
                            var status = '';
                            if (!submitted) {
                                return;
                            }

                            try {
                                status = new URL(iframe.contentWindow.location.href).searchParams.get('quote_status') || '';
                            } catch (error) {
                                status = '';
                            }

                            if (
                                'success' === status &&
                                !window.__vpnGoogleAdsQuoteConversionSent &&
                                typeof window.gtag === 'function'
                            ) {
                                window.gtag('event', 'conversion', {
                                    send_to: 'AW-18190091085/6FzwCNKm0NscEM2G2-FD'
                                });

                                window.__vpnGoogleAdsQuoteConversionSent = true;
                            }

                            if (message) {
                                message.hidden = false;
                                message.className = 'vpn-packaging-quick-message vpn-packaging-quick-message-' + (status || 'failed');
                                message.textContent = 'success' === status
                                    ? 'Thank you. Your quote request has been sent successfully.'
                                    : ('captcha' === status
                                        ? 'Security verification could not be completed. Please reload the page and try again.'
                                        : 'Sorry, we could not send your request right now. Please try again later.');
                            }

                            submitted = false;
                            if (button) {
                                button.disabled = false;
                            }
                        });
                    })();
                </script>
            </aside>
        </div>
    </section>

    <section class="vpn-packaging-section vpn-supplier-formats" id="packaging-categories" aria-labelledby="supplier-formats-title">
        <div class="container">
            <div class="vpn-packaging-section-head">
                <h2 id="supplier-formats-title">Choose Your Custom Packaging</h2>
                <p>Compare structures by how you will display, pack and ship your product.</p>
            </div>
            <div class="vpn-supplier-format-grid">
                <?php foreach ($formats as $format) : ?>
                    <a class="vpn-supplier-format-card" href="<?php echo esc_url(home_url('/products/' . $format[2] . '/')); ?>">
                        <img src="<?php echo esc_url($theme_uri . '/assets/images/category-studio-20261010/' . $format[3]); ?>" alt="" loading="lazy" decoding="async">
                        <div class="vpn-supplier-format-copy">
                            <h3><?php echo esc_html($format[0]); ?></h3>
                            <p><?php echo esc_html($format[1]); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="vpn-supplier-resources">
                <a href="<?php echo esc_url(home_url('/products/drawer-boxes/')); ?>">Drawer boxes with inserts <span aria-hidden="true">↗</span></a>
                <a href="<?php echo esc_url(home_url('/products/paper-tube-packaging/')); ?>">Custom Paper Tube Packaging <span aria-hidden="true">↗</span></a>
                <a href="<?php echo esc_url(home_url('/products/food-paper-boxes/')); ?>">Paper Food Packaging Boxes <span aria-hidden="true">↗</span></a>
                <a href="<?php echo esc_url($fallback_products_url); ?>">Browse all packaging categories <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <nav class="vpn-supplier-jump" aria-label="Packaging supplier information">
        <div class="container"><a href="#supplier-order-facts">MOQ &amp; lead times</a><a href="#supplier-us-quote">US quotes</a><a href="#manufacturing-workshop">Workshop</a><a href="#supplier-comparison">Compare suppliers</a><a href="#supplier-faq">FAQ</a><a href="#factory-quote">Request a quote ↗</a></div>
    </nav>

    <section class="vpn-packaging-section vpn-supplier-essentials" id="supplier-order-facts" aria-labelledby="supplier-essentials-title">
        <div class="container">
            <div class="vpn-packaging-section-head"><span class="vpn-packaging-eyebrow">Custom paper packaging from Vietnam</span><h2 id="supplier-essentials-title">What to know before you request a quote</h2><p>For bulk or repeat orders, send the packed product dimensions and weight, quantity by size or artwork, delivery destination and target date. If the order will ship in batches, include the proposed quantity for each batch.</p></div>
            <dl class="vpn-supplier-facts">
                <div><dt>General minimum order</dt><dd><strong>1,000 units</strong><p>Share the box type and a quantity breakdown by size and artwork so we can confirm the minimum for your mix.</p></dd></div>
                <div><dt>Custom sample</dt><dd><strong>7–15 days</strong><p>Check product fit, insert clearance, how the box opens or assembles, and how the printed finish looks. Sample fees and timing depend on the order.</p></dd></div>
                <div><dt>Bulk production</dt><dd><strong>7–45 days</strong><p>After sample approval, depending on the order. Transit time is separate.</p></dd></div>
                <div><dt>Design &amp; quality</dt><dd><strong>Support at each stage</strong><p>Use the approved specification as the reference for production checks, including dimensions, print, closure and insert fit where applicable.</p></dd></div>
            </dl>
            <p class="vpn-supplier-refund"><strong>Sample-fee refund:</strong> orders <strong>over 5,000 pcs</strong> qualify for a refund of <strong>50% of the sample fee</strong>. Sample charges depend on the requested design.</p>
            <p class="vpn-supplier-order-note">Packing: cartons or shrink-wrapped bundles according to the order requirements. Share the destination and target date so production and freight can be discussed separately.</p>
        </div>
    </section>

    <section class="vpn-packaging-section" id="supplier-us-quote" aria-labelledby="supplier-us-quote-title">
        <div class="container">
            <div class="vpn-packaging-section-head">
                <h2 id="supplier-us-quote-title">Request a Custom Packaging Quote for the US</h2>
                <p>For delivery to the United States, include the receiving ZIP code and the date you need the packaging. We can review the packing plan and confirm the freight scope in the project quotation.</p>
            </div>
            <div class="vpn-supplier-rfq-grid">
                <article>
                    <h3>What to send for each SKU</h3>
                    <ul>
                        <li>Product dimensions with units, filled weight and how it will be packed or displayed.</li>
                        <li>Box style or reference photo, quantity by size and artwork, and any insert or finish requirements.</li>
                        <li>Delivery ZIP code and target arrival date. Include any case, pallet or receiving limits.</li>
                    </ul>
                </article>
                <article>
                    <h3>What to confirm in the quote</h3>
                    <ul>
                        <li>Minimum quantity for each version, and whether compatible sizes or designs can share tooling.</li>
                        <li>Per-unit cost and any separate charges for tooling, the sample, outer packing and freight.</li>
                        <li>Units per master carton, estimated carton size and weight, and the agreed delivery terms. Keep production and transit estimates separate.</li>
                    </ul>
                </article>
            </div>
            <div class="vpn-supplier-resources">
                <a href="<?php echo esc_url($quote_url); ?>">Send your specifications for a quote <span aria-hidden="true">↗</span></a>
                <a href="https://www.linkedin.com/posts/vpn-advertising-co_vpnpackaging-paperpackaging-custompackaging-activity-7509453892318019584-dYx0">See VPN’s pallet packing for a US-bound order <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <?php vpn_packaging_supplier_factory_gallery(); ?>

    <section class="vpn-packaging-section vpn-packaging-muted" id="supplier-sample-approval" aria-labelledby="supplier-sample-title">
        <div class="container vpn-supplier-sample">
            <?php $finishing_photo = vpn_packaging_supplier_factory_image('finishing'); ?>
            <?php if ($finishing_photo) : ?>
                <figure>
                    <?php echo $finishing_photo['html']; // Image markup provided by the factory asset catalog. ?>
                    <figcaption>Gift boxes at the finishing workstations in the VPN workshop.</figcaption>
                </figure>
            <?php endif; ?>
            <div>
                <h2 id="supplier-sample-title">What to Approve Before Bulk Production</h2>
                <ul>
                    <li><strong>Fit and closure.</strong> Load your product into the sample. Check that it lifts out easily, the insert holds it in place and the lid or flaps close freely.</li>
                    <li><strong>Print and finish.</strong> Check the artwork revision, color reference and finish on the chosen material. Inspect logo placement, printed folds and corners.</li>
                    <li><strong>Packing.</strong> Confirm how the finished boxes will arrive, including whether they ship flat or assembled and how many will go in each outer carton.</li>
                </ul>
                <div class="vpn-supplier-resources">
                    <a href="<?php echo esc_url(home_url('/paper-box-quality-control-checklist/')); ?>">Read the paper box QC checklist <span aria-hidden="true">↗</span></a>
                    <a href="https://www.youtube.com/watch?v=nD0iRaJHgLQ">Watch the VPN factory tour <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </div>
    </section>

    <section class="vpn-packaging-section vpn-packaging-muted">
        <div class="container">
            <div class="vpn-packaging-section-head">
                <span class="vpn-packaging-eyebrow">Material Consultation</span>
                <h2>Paper Materials for Custom Packaging Boxes</h2>
                <p>The right material depends on your product weight, box structure, print effect, brand positioning, budget, and shipping route.</p>
            </div>
            <div class="vpn-packaging-material-grid">
                <?php foreach ($materials as $material) : ?>
                    <article>
                        <h3><?php echo esc_html($material[0]); ?></h3>
                        <p><?php echo esc_html($material[1]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="vpn-packaging-section">
        <div class="container vpn-packaging-split vpn-packaging-finishing">
            <div>
                <span class="vpn-packaging-eyebrow">Printing &amp; Finish</span>
                <h2>Custom Printing and Finishing Options</h2>
                <p>From clean retail cartons to premium rigid gift boxes, VPN Paper Box helps buyers choose production details that match the brand style and product use.</p>
                <div class="vpn-packaging-tags">
                    <?php foreach ($finishes as $finish) : ?>
                        <span><?php echo esc_html($finish); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <figure>
                <img src="<?php echo esc_url(content_url('/uploads/2026/05/tao_nhieu_goc_202604181627-Copy-2-768x768.png')); ?>" alt="Rigid paper box sample with custom logo finishing" loading="lazy" decoding="async">
            </figure>
        </div>
    </section>

    <section class="vpn-packaging-section vpn-packaging-factory">
        <div class="container vpn-packaging-split">
            <div>
                <span class="vpn-packaging-eyebrow">Factory Capability</span>
                <h2>Factory-Direct Custom Packaging Production in Vietnam</h2>
                <p>Work directly with a Vietnam packaging manufacturer for clearer material choices, sample discussion, artwork review, quality checking, and export-ready carton packing.</p>
                <ul class="vpn-packaging-check-list">
                    <?php foreach ($capabilities as $capability) : ?>
                        <li><i class="fas fa-check-circle"></i><?php echo esc_html($capability); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="vpn-packaging-factory-gallery vpn-factory-overview">
                <?php foreach (array('entrance', 'workshop') as $factory_image_key) : ?>
                    <?php $factory_image = vpn_packaging_supplier_factory_image($factory_image_key); ?>
                    <?php if ($factory_image) : ?>
                        <figure>
                            <?php echo $factory_image['html']; ?>
                            <figcaption><?php echo esc_html($factory_image['caption']); ?></figcaption>
                        </figure>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="vpn-packaging-section">
        <div class="container">
            <div class="vpn-packaging-section-head">
                <span class="vpn-packaging-eyebrow">Order Workflow</span>
                <h2>How to Start a Custom Packaging Order</h2>
                <p>A clear process helps international B2B buyers control structure, cost, sample approval, bulk production, and export packing.</p>
            </div>
            <ol class="vpn-packaging-process">
                <?php foreach ($process_steps as $step) : ?>
                    <li>
                        <span><?php echo esc_html($step[0]); ?></span>
                        <h3><?php echo esc_html($step[1]); ?></h3>
                        <p><?php echo esc_html($step[2]); ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section class="vpn-packaging-section" id="supplier-comparison" aria-labelledby="supplier-comparison-title">
        <div class="container">
            <div class="vpn-packaging-section-head">
                <span class="vpn-packaging-eyebrow">A practical buying checklist</span>
                <h2 id="supplier-comparison-title">What to compare when choosing packaging suppliers</h2>
                <p>A manufacturer produces packaging; a supplier provides it and may manufacture, source or distribute it. VPN manufactures and supplies custom paper packaging in Vietnam. Compare the actual specification, approval process and included charges when assessing your options.</p>
            </div>
            <div class="vpn-packaging-table-wrap" tabindex="0" role="region" aria-label="Packaging supplier comparison table">
                <table class="vpn-packaging-table">
                    <caption>Use the same product brief and quantity when comparing packaging quotations.</caption>
                    <thead>
                        <tr>
                            <th scope="col">Decision</th>
                            <th scope="col">What to ask or share</th>
                            <th scope="col">What to confirm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($comparison_rows as $row) : ?>
                            <tr>
                                <th scope="row"><?php echo esc_html($row[0]); ?></th>
                                <td><?php echo esc_html($row[1]); ?></td>
                                <td><?php echo esc_html($row[2]); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="vpn-supplier-resources"><a href="<?php echo esc_url(home_url('/custom-packaging-supplier-audit-checklist/')); ?>">Packaging supplier audit checklist ↗</a><a href="<?php echo esc_url(home_url('/paper-box-quality-control-checklist/')); ?>">Paper box quality checks ↗</a><a href="<?php echo esc_url(home_url('/how-to-prepare-artwork-for-printed-paper-boxes/')); ?>">Prepare packaging artwork ↗</a></div>
        </div>
    </section>

    <section class="vpn-packaging-section vpn-packaging-quote" id="factory-quote">
        <div class="container vpn-supplier-quote-note">
            <p>Use the project notes for quantities by SKU, the delivery ZIP code and the date you need the packaging. Add artwork or a reference when available.</p>
        </div>
        <?php
        $box_category = isset($_GET['box_category']) && is_string($_GET['box_category']) ? sanitize_key(wp_unslash($_GET['box_category'])) : '';
        $quote_profile = function_exists('vpn_category_buying_profile') ? vpn_category_buying_profile($box_category) : array();
        $buying_page = $box_category && function_exists('vpn_packaging_buying_pages')
            ? (vpn_packaging_buying_pages()[$box_category] ?? array())
            : array();
        $quote_product = $quote_profile['heading'] ?? $buying_page['quote_product'] ?? 'Custom paper packaging enquiry';
        get_template_part('template-parts/home/quote-form', null, array(
            'product_value' => $quote_product,
            'quote_source' => 'packaging_supplier_landing',
            'form_location' => 'manufacturer-page',
            'current_page_url' => $landing_url,
        ));
        ?>
    </section>

    <section class="vpn-packaging-section vpn-packaging-muted" id="supplier-faq" aria-labelledby="supplier-faq-title">
        <div class="container">
            <div class="vpn-packaging-section-head">
                <h2 id="supplier-faq-title">Custom Packaging FAQs</h2>
            </div>
            <div class="vpn-packaging-faq-grid">
                <?php foreach ($faqs as $faq) : ?>
                    <details>
                        <summary><?php echo esc_html($faq[0]); ?></summary>
                        <p><?php echo esc_html($faq[1]); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="vpn-packaging-section vpn-supplier-business" id="supplier-business" aria-labelledby="supplier-business-title">
        <div class="container vpn-packaging-split">
            <div><h2 id="supplier-business-title">VPN Paper Box in Vietnam</h2><p>Speak with the VPN team about your product, sample requirements and order. Your final specification, fees, production schedule and freight scope are confirmed in the project quotation.</p><a href="<?php echo esc_url(home_url('/about/')); ?>">About VPN and our production capabilities ↗</a></div>
            <div class="vpn-supplier-contact"><dl><div><dt>Company</dt><dd>VPN Paper Box · Công ty TNHH Quảng Cáo VPN</dd></div><div><dt>Business registration number</dt><dd><a href="https://www.yellowpages.com.vn/listings/1188005790/vpn-advertising-paper-packaging-vpn-advertising-company-limited.html">0316787217 <span aria-hidden="true">↗</span></a></dd></div><div><dt>Manufacturing location</dt><dd>1032 An Phu Tay, Hamlet 4, Hung Long Commune, Binh Chanh District, Ho Chi Minh City, Vietnam</dd></div><div><dt>Email</dt><dd><a href="mailto:sales.vpn@hopgiayvpn.com">sales.vpn@hopgiayvpn.com</a></dd></div><div><dt>Phone</dt><dd><a href="tel:+84933102653">+84 933 102 653</a></dd></div></dl><a href="<?php echo esc_url($contact_url); ?>">Contact VPN for your packaging project ↗</a></div>
        </div>
    </section>

    <section class="vpn-packaging-final-cta">
        <div class="container vpn-packaging-final-inner">
            <div>
                <h2>Build Custom Packaging with a Vietnam Factory Team</h2>
                <p>Leave your email with the product type, quantity and destination. Add dimensions, artwork or a reference if available so sales can discuss the packaging and sample options for your project.</p>
            </div>
            <a class="btn-primary" href="<?php echo esc_url($quote_url); ?>">Request a Factory Quote</a>
        </div>
    </section>

</main>

<?php get_footer(null, array('archive_quote_url' => $quote_url)); ?>
