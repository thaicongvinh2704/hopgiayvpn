<?php
/**
 * Template Name: Custom Pizza Boxes Manufacturer Landing Page
 */

defined('ABSPATH') || exit;

$category = function_exists('get_term_by') ? get_term_by('slug', 'pizza-boxes', 'product_cat') : false;
$category_url = home_url('/products/pizza-boxes/');
if ($category && !is_wp_error($category)) {
    $resolved_category_url = get_term_link($category);
    if (!is_wp_error($resolved_category_url)) {
        $category_url = $resolved_category_url;
    }
}
$products = array_values(array_filter(custom_box_pizza_boxes_manufacturer_products(), static function ($product) {
    return 'custom-pizza-packaging-box' !== $product->post_name && get_post_thumbnail_id($product->ID);
}));
$catalog_hero = get_template_directory_uri() . '/assets/images/pizza-box-landing/pizza-box-catalog-';
$business = function_exists('custom_box_get_business_schema') ? custom_box_get_business_schema() : array();
$business_address = isset($business['address']) ? $business['address'] : array();
$factory_asset = 'vpn-printing-operator';
$about_url = home_url('/about/');
$factory_url = function_exists('custom_box_get_packaging_money_page_url') ? custom_box_get_packaging_money_page_url() : home_url('/custom-packaging-boxes-manufacturer/');
$faqs = custom_box_pizza_boxes_manufacturer_faqs();
$guide_post = get_page_by_path('custom-pizza-boxes-with-logo-guide', OBJECT, 'post');
$size_guide = get_page_by_path('large-pizza-box-dimensions', OBJECT, 'post');
$format_descriptions = array(
    'custom-fold-flat-pizza-delivery-box-full-color-print' => 'Discuss a fold-flat format with a printed lid for your takeaway or delivery program.',
    'custom-pizza-packaging-box' => 'Start with your pizza dimensions and delivery setup, then choose the board, closure and artwork.',
    'kraft-pizza-delivery-box' => 'A kraft-look direction for a branded delivery box, sized around your finished pizza.',
    'personal-kraft-pizza-box' => 'A compact format to review for individual pizzas, smaller portions and takeaway orders.',
    'rectangular-flatbread-pizza-box' => 'An elongated format for flatbreads and pizzas that need a rectangular footprint.',
    'white-kraft-pizza-box' => 'Compare a light printed lid with kraft-look surfaces and any separately specified tray.',
    'white-printed-pizza-box' => 'A light-colored printed surface for your logo and artwork on a custom-size box.',
);
$privacy_url = function_exists('custom_box_get_privacy_policy_url') ? custom_box_get_privacy_policy_url() : '';
$quote_status = isset($_GET['quote_status']) ? sanitize_key(wp_unslash($_GET['quote_status'])) : '';
$quote_messages = array(
    'success' => 'Thank you. Your pizza-box enquiry has been sent. Our sales team will review the details and follow up.',
    'received' => 'Thank you. We have received your pizza-box enquiry. For urgent enquiries, please contact sales.vpn@hopgiayvpn.com.',
    'failed' => 'We could not send your enquiry right now. Please try again or email sales.vpn@hopgiayvpn.com.',
    'missing' => 'Please enter a valid email address, then submit the form again.',
    'invalid' => 'Your form session expired. Refresh the page and try again.',
    'spam' => 'Your enquiry could not be verified. Refresh the page and try again.',
    'captcha' => 'We could not verify your form. Refresh the page and try again, or contact our sales team directly.',
    'consent' => 'Please agree to the use of your details for this quotation request.',
    'rate_limited' => 'Too many enquiries were sent. Please wait a few minutes and try again.',
);
$quote_message = isset($quote_messages[$quote_status]) ? $quote_messages[$quote_status] : '';

get_header();
?>
<main class="vpn-pizza-page" id="main-content">
    <section class="vpb-hero" aria-labelledby="vpb-title">
        <div class="vpb-shell">
            <nav class="vpb-breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">&rsaquo;</span><a href="<?php echo esc_url(home_url('/products/')); ?>">Products</a><span aria-hidden="true">&rsaquo;</span><a href="<?php echo esc_url($category_url); ?>">Pizza Boxes</a><span aria-hidden="true">&rsaquo;</span><span>Custom Manufacturer</span></nav>
            <div class="vpb-hero-grid">
                <div class="vpb-hero-copy">
                    <p class="vpb-eyebrow">High-volume production · Repeat orders</p>
                    <h1 id="vpb-title">Custom Pizza Box Manufacturer <span>in Vietnam.</span></h1>
                    <p class="vpb-hero-lead">VPN Paper Box manufactures custom printed corrugated pizza boxes in Ho Chi Minh City, Vietnam. We supply wholesale pizza boxes to pizzerias, restaurant chains and foodservice distributors placing large or repeat orders.</p>
                    <div class="vpb-hero-facts"><span><strong>Samples</strong> 7–15 days</span><span><strong>Production</strong> 7–45 days after approval</span></div>
                    <div class="vpb-hero-actions"><a class="vpb-button" href="#vpb-quote"><span>Get my pizza box quote</span><span class="vpb-arrow" aria-hidden="true">&rarr;</span></a><a class="vpb-link-button" href="https://wa.me/84933102653" target="_blank" rel="noopener"><i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp us</a></div>
                    <p class="vpb-microcopy">Free quotation · No obligation <a href="#vpb-products">Explore pizza box formats &darr;</a></p>
                </div>
                <div class="vpb-hero-visual">
                    <span class="vpb-visual-tag">Your artwork. Your box.</span>
                    <figure class="vpb-catalog-hero">
                        <img src="<?php echo esc_url($catalog_hero . '800.webp'); ?>" srcset="<?php echo esc_url($catalog_hero . '480.webp'); ?> 480w, <?php echo esc_url($catalog_hero . '800.webp'); ?> 800w, <?php echo esc_url($catalog_hero . '1280.webp'); ?> 1254w" sizes="(min-width: 1001px) 560px, (min-width: 721px) 48vw, calc(100vw - 40px)" width="1254" height="1254" alt="Printed pizza box design shown open and closed from the VPN product collection" loading="eager" fetchpriority="high" decoding="async">
                        <figcaption>Design reference from our pizza-box collection.</figcaption>
                    </figure>
                    <div class="vpb-visual-options"><span>Custom sizes</span><span>Logo printing</span><span>Flat-packed supply</span></div>
                </div>
            </div>
                <aside class="vpb-quote-card" id="vpb-quote" aria-labelledby="vpb-quote-title">
                    <div class="vpb-quote-card-head"><p class="vpb-eyebrow">Bulk and repeat orders</p><h2 id="vpb-quote-title">Your pizza box quote starts here.</h2><p>Tell us how many boxes you need per delivery. Ordering several sizes? <a href="#buying-brief">Build your order by size &darr;</a></p></div>
                    <p class="vpb-selected-format" data-pizza-selected-format role="status" hidden></p>
                    <div class="vpb-form-status quote-form-message vpb-form-status--<?php echo esc_attr($quote_status); ?>" role="status" aria-live="polite"<?php echo $quote_message ? '' : ' hidden'; ?>><?php echo esc_html($quote_message); ?></div>
                    <form class="vpb-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" data-session-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                        <input type="hidden" name="action" value="custom_box_quote_form">
                        <input type="hidden" name="quote_source" value="custom_pizza_boxes_manufacturer">
                        <input type="hidden" name="form_location" value="pizza_boxes_manufacturer_hero">
                        <input type="hidden" name="form_anchor" value="vpb-quote">
                        <input type="hidden" name="product_name" value="Custom pizza box packaging">
                        <input type="hidden" name="current_page_url" value="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_url()); ?>">
                        <?php wp_nonce_field('custom_box_quote_form', 'custom_box_quote_nonce'); ?>
                        <?php if (function_exists('custom_box_quote_form_anti_spam_fields')) { custom_box_quote_form_anti_spam_fields('quote'); } ?>
                        <div class="vpb-form-grid">
                            <label class="vpb-email-field"><span>Email <b aria-hidden="true">*</b></span><input type="email" name="email" autocomplete="email" inputmode="email" placeholder="you@company.com" required></label>
                            <label><span>Estimated quantity</span><input type="text" name="quantity" inputmode="numeric" placeholder="Box count"></label>
                            <label><span>Delivery country / region</span><input type="text" name="country" autocomplete="country-name" placeholder="Country / region"></label>
                            <button class="vpb-button vpb-submit" type="submit"><span>Get my quote</span><span class="vpb-arrow" aria-hidden="true">&rarr;</span></button>
                        </div>
                        <details class="vpb-form-details"><summary>Add size, artwork or contact details <span>Optional</span></summary><div class="vpb-details-grid">
                            <label><span>Name <small>Optional</small></span><input type="text" name="full_name" autocomplete="name" placeholder="Your name"></label>
                            <label><span>Phone / WhatsApp <small>Optional</small></span><input type="tel" name="phone" autocomplete="tel" placeholder="Your contact number"></label>
                            <label><span>Pizza box format</span><select name="stock_option"><option value="Custom pizza box - to be discussed">Not sure yet — help me choose</option><option value="Square pizza delivery box">Square pizza box</option><option value="Personal-size pizza box">Personal-size box</option><option value="Rectangular flatbread box">Rectangular / flatbread box</option><option value="Not sure yet">Other custom format</option></select></label>
                            <label class="vpb-form-full"><span>Project notes</span><textarea name="message" rows="3" placeholder="Pizza or box size, artwork, number of designs, required receiving date..."></textarea></label>
                        </div></details>
                        <input type="hidden" name="privacy_consent" value="yes">
                        <?php if (function_exists('custom_box_quote_form_recaptcha_fields')) { custom_box_quote_form_recaptcha_fields(); } ?>
                        <p class="vpb-form-foot">By submitting, you agree to be contacted about this enquiry.<?php if ($privacy_url) : ?> <a href="<?php echo esc_url($privacy_url); ?>">Privacy policy</a>.<?php endif; ?> Free quotation &middot; No obligation.</p>
                    </form>
                </aside>
        </div>
    </section>

    <section class="vpb-proof-strip" aria-label="Pizza box project considerations"><div class="vpb-shell"><span><strong>Made in Vietnam</strong> For buyers worldwide</span><span><strong>Custom size &amp; print</strong> Built around your menu</span><span><strong>Sample before bulk</strong> Agree the details first</span><a href="#vpb-factory">Meet the team &amp; workshop &rarr;</a></div></section>
    <nav class="vpb-page-nav" aria-label="Explore pizza box manufacturing"><div class="vpb-shell"><a href="#vpb-products">Choose a format</a><a href="#vpb-factory">Our workshop</a><a href="#vpb-ordering">Orders &amp; samples</a><a href="#vpb-quality">Sample checks</a><a href="#vpb-export">Freight &amp; CBM</a><a href="#vpb-faq">FAQs</a></div></nav>

    <?php get_template_part('template-parts/pizza-order-planner', null, array('category_url' => $category_url)); ?>

    <section class="vpb-section" id="vpb-products">
        <div class="vpb-shell">
            <div class="vpb-section-heading vpb-heading-row"><div><p class="vpb-eyebrow">Custom printed pizza boxes</p><h2>Find a starting point for your pizza box.</h2><p>Whole pizzas, personal portions or flatbreads. Choose a design reference, then tailor the size, paper and artwork to your order.</p></div><a class="vpb-text-link" href="<?php echo esc_url($category_url); ?>">View all pizza box products <span aria-hidden="true">&rarr;</span></a></div>
            <?php if ($products) : ?>
                <div class="vpb-product-grid">
                    <?php foreach ($products as $product_post) : $is_concept = (bool) get_post_meta($product_post->ID, '_vpn_pizza_boxes_20260928_slug', true); $product_image_id = (int) get_post_thumbnail_id($product_post->ID); ?>
                        <article class="vpb-product-card">
                            <a class="vpb-product-image" href="<?php echo esc_url(get_permalink($product_post)); ?>" aria-label="View <?php echo esc_attr(get_the_title($product_post)); ?>">
                                <?php if ('custom-fold-flat-pizza-delivery-box-full-color-print' === $product_post->post_name) : ?>
                                    <img src="<?php echo esc_url($catalog_hero . '480.webp'); ?>" srcset="<?php echo esc_url($catalog_hero . '480.webp'); ?> 480w, <?php echo esc_url($catalog_hero . '800.webp'); ?> 800w, <?php echo esc_url($catalog_hero . '1280.webp'); ?> 1254w" sizes="(min-width: 1001px) 380px, (min-width: 721px) 45vw, calc(100vw - 40px)" alt="<?php echo esc_attr(get_the_title($product_post) . ' design reference'); ?>" width="1254" height="1254" loading="lazy" decoding="async">
                                <?php elseif ($product_image_id) : echo wp_get_attachment_image($product_image_id, 'woocommerce_single', false, array('alt' => get_the_title($product_post) . ($is_concept ? ' concept visualization' : ' product image'), 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(min-width: 1001px) 380px, (min-width: 721px) 45vw, calc(100vw - 40px)')); else : ?><span class="vpb-image-placeholder" aria-hidden="true">Pizza box<br>format</span><?php endif; ?>
                            </a>
                            <div class="vpb-product-body"><p class="vpb-card-kicker"><?php echo $is_concept ? 'Design reference' : 'From our collection'; ?></p><h3><a href="<?php echo esc_url(get_permalink($product_post)); ?>"><?php echo esc_html(get_the_title($product_post)); ?></a></h3><p><?php echo esc_html(isset($format_descriptions[$product_post->post_name]) ? $format_descriptions[$product_post->post_name] : 'Share your product measurements, artwork and delivery requirements to develop this format for your order.'); ?></p><div class="vpb-product-actions"><a class="vpb-button" href="#vpb-quote" data-pizza-quote-product="<?php echo esc_attr(get_the_title($product_post)); ?>" aria-label="<?php echo esc_attr('Request a quote for ' . get_the_title($product_post)); ?>"><span>Get a quote</span><span class="vpb-arrow" aria-hidden="true">&rarr;</span></a><a class="vpb-text-link" href="<?php echo esc_url(get_permalink($product_post)); ?>">Explore this box <span aria-hidden="true">&rarr;</span></a></div></div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <p class="vpb-caption">Design images illustrate customization options; they are not verified production samples. Confirm the final size, material, food-contact requirements and quantity per design with your sample and quotation.</p>
                <?php if ($guide_post && 'publish' === $guide_post->post_status) : ?><p class="vpb-related-guide">Planning artwork or structure? <a href="<?php echo esc_url(get_permalink($guide_post)); ?>">Read our pizza box artwork, board and food-safety guide <span aria-hidden="true">&rarr;</span></a></p><?php endif; ?>
            <?php else : ?>
                <div class="vpb-empty-state"><p>Pizza box product samples are being prepared for this catalogue. Send us your dimensions and quantity for a project review.</p><a class="vpb-button" href="#vpb-quote">Request a Quote</a></div>
            <?php endif; ?>
        </div>
    </section>

    <section class="vpb-section vpb-factory" id="vpb-factory" aria-labelledby="vpb-factory-title">
        <div class="vpb-shell">
            <div class="vpb-section-heading"><p class="vpb-eyebrow">The people and workshop behind your packaging</p><h2 id="vpb-factory-title">Inside VPN's Paper Packaging Operation</h2><p>Real people, materials and production equipment behind your packaging enquiry. <a href="<?php echo esc_url($about_url); ?>">Get to know VPN Paper Box</a>.</p></div>
            <div class="vpb-factory-layout">
                <div class="vpb-factory-gallery">
                    <figure class="vpb-factory-feature"><img data-factory-image src="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-printing-operator', 800)); ?>" srcset="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-printing-operator', 480)); ?> 480w, <?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-printing-operator', 800)); ?> 800w" sizes="(min-width: 1001px) 760px, calc(100vw - 40px)" alt="VPN operator working at the printing press in the paper-packaging workshop" width="800" height="450" loading="lazy" decoding="async"><figcaption><strong>People behind the print</strong>A VPN team member operating the printing press.</figcaption></figure>
                    <figure>
                        <img data-factory-image src="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-box-assembly-floor')); ?>" srcset="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-box-assembly-floor', 480)); ?> 480w, <?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-box-assembly-floor')); ?> 800w" sizes="(min-width: 1001px) 375px, (min-width: 721px) 45vw, calc(100vw - 28px)" alt="VPN staff working at paper-box assembly and finishing stations" width="800" height="450" loading="lazy" decoding="async">
                        <figcaption><strong>Assembly &amp; finishing</strong>Staff and equipment on the paper-box assembly floor.</figcaption>
                    </figure>
                    <figure>
                        <img data-factory-image src="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-paper-packaging-workshop')); ?>" srcset="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-paper-packaging-workshop', 480)); ?> 480w, <?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-paper-packaging-workshop')); ?> 800w" sizes="(min-width: 1001px) 375px, (min-width: 721px) 45vw, calc(100vw - 28px)" alt="VPN paper-packaging workshop with staff, machines and stacked printed sheets" width="800" height="450" loading="lazy" decoding="async">
                        <figcaption><strong>Production workshop</strong>Paper-packaging workstations and materials in the workshop.</figcaption>
                    </figure>
                </div>
                <aside class="vpb-business-card" aria-labelledby="vpb-business-title">
                    <p class="vpb-eyebrow">Your manufacturing contact</p><h3 id="vpb-business-title">VPN Paper Box</h3>
                    <?php if (!empty($business['legalName'])) : ?><p class="vpb-legal-name"><?php echo esc_html($business['legalName']); ?></p><?php endif; ?>
                    <address>
                        <?php if (!empty($business_address['streetAddress'])) : ?><span><?php echo esc_html($business_address['streetAddress']); ?></span><?php endif; ?>
                        <span><?php echo esc_html(!empty($business_address['addressRegion']) ? $business_address['addressRegion'] . ', Vietnam' : 'Ho Chi Minh City, Vietnam'); ?></span>
                    </address>
                    <a class="vpb-business-contact" href="mailto:sales.vpn@hopgiayvpn.com">sales.vpn@hopgiayvpn.com</a>
                    <a class="vpb-business-contact" href="tel:+84933102653">+84 933 102 653</a>
                    <div class="vpb-business-links"><a href="<?php echo esc_url($about_url); ?>">About our company &rarr;</a><?php if (!empty($business['hasMap'])) : ?><a href="<?php echo esc_url($business['hasMap']); ?>" target="_blank" rel="noopener">View factory location &rarr;</a><?php endif; ?></div>
                </aside>
            </div>
            <div class="vpb-video-row">
                <div class="factory-video-frame vpb-video-frame"><button class="factory-video-launch" type="button" data-youtube-video-id="nD0iRaJHgLQ" aria-label="Play the VPN paper packaging factory tour"><img src="<?php echo esc_url(custom_box_pizza_boxes_manufacturer_factory_image('vpn-paper-packaging-workshop')); ?>" alt="" width="800" height="450" loading="lazy" decoding="async"><span class="vpb-video-play" aria-hidden="true">▶</span><span class="vpb-video-label">Watch the factory tour</span></button></div>
                <div><h3>See the workshop behind your enquiry.</h3><p>These photographs and the video show VPN’s wider paper-packaging operation. Your pizza-box structure, materials and sample checks are agreed for the individual order.</p><a class="vpb-text-link" href="https://www.youtube.com/watch?v=nD0iRaJHgLQ" target="_blank" rel="noopener">Watch on YouTube &nearr;</a><p class="vpb-working-hours">Monday–Saturday, 8:00 AM–6:00 PM Vietnam time (UTC+7). Leave your brief for follow-up.</p></div>
            </div>
        </div>
    </section>

    <section class="vpb-section vpb-section--soft" id="vpb-ordering" aria-labelledby="vpb-ordering-title"><div class="vpb-shell">
        <div class="vpb-section-heading"><p class="vpb-eyebrow">Before you order</p><h2 id="vpb-ordering-title">Planning a large pizza box order</h2><p>List the volume for each size and print version. If you supply multiple locations, include the delivery dates and quantities for each destination.</p></div>
        <dl class="vpb-order-facts"><div><dt>Order volume</dt><dd>By size</dd><dd class="vpb-fact-note">We quote each size and print version separately and confirm which runs can be combined.</dd></div><div><dt>Custom sampling</dt><dd>7–15 <span>days</span></dd><dd class="vpb-fact-note">Depending on the order. Design support is available; fees depend on the requested design.</dd></div><div><dt>Production after sample approval</dt><dd>7–45 <span>days</span></dd><dd class="vpb-fact-note">Depending on the order. Shipping time is quoted separately.</dd></div></dl>
        <div class="vpb-sample-refund"><div><strong>50% sample-fee refund</strong><p>Orders over 5,000 pieces qualify for a refund of 50% of the sample fee. Confirm the terms in your quotation.</p></div><a class="vpb-button" href="#vpb-quote"><span>Discuss your order</span><span class="vpb-arrow" aria-hidden="true">&rarr;</span></a></div>
        <p class="vpb-caption">Carton packing or shrink-wrapped bundles can be agreed for the order. For international enquiries, include the delivery city, postal code and required receiving date; confirm freight, delivery terms and applicable duties or taxes in the quote.</p>
    </div></section>

    <section class="vpb-section vpb-section--soft" id="vpb-specification"><div class="vpb-shell">
        <div class="vpb-section-heading"><p class="vpb-eyebrow">Plan the specification</p><h2>Build the Box Around the Pizza and the Delivery Route</h2><p>Start with the largest baked pizza you serve. A box that fits on the counter still needs to close over the toppings and slide into a loaded delivery bag.</p></div>
        <div class="vpb-spec-grid">
            <article><span class="vpb-number">01</span><h3>Internal dimensions</h3><p>Share the maximum finished diameter or length and width, topping height, edge irregularities and any liner or serving board. Confirm usable inside dimensions on the dieline.</p></article>
            <article><span class="vpb-number">02</span><h3>Board and construction</h3><p>Compare E-flute and B-flute options for our <a href="<?php echo esc_url(home_url('/product/custom-pizza-packaging-box/')); ?>">custom pizza packaging box</a>. Check the folded sample in your delivery bag and confirm the board grade for your stacking needs.</p></article>
            <article><span class="vpb-number">03</span><h3>Closure and airflow</h3><p>Review lid, tab, corner and opening details. If vents or a barrier are requested, define the location and intended purpose, then assess them on a prototype for the actual menu and route.</p></article>
            <article><span class="vpb-number">04</span><h3>Print and food contact</h3><p>Provide artwork and target colors. Specify which surfaces may contact food and the destination market so the proposed materials, coatings and any liner can be checked before approval.</p></article>
        </div>
        <div class="vpn-board">
            <h3>Should you choose E-flute or B-flute for a printed pizza box?</h3>
            <p>Compare both samples at the same usable inside size. The corrugated layer changes the depth of the board, so the outside measurements and the cuts around the tabs may need to change too.</p>
            <div class="vpn-buy-grid">
                <div><h4>E-flute · Lower profile</h4><p>If your delivery bags or storage shelves are tight, measure the folded outside height and a stack of flat blanks. Check that the front lock stays engaged when you lift the filled box.</p></div>
                <div><h4>B-flute · Deeper profile</h4><p>Check the space taken by the side folds and the fit of the locking tabs. Test the full stack on your longest delivery route before specifying how many boxes to carry together.</p></div>
            </div>
            <p><strong>For both options,</strong> compare the logo on your chosen white or kraft surface, then fold the proof to check the print near creases, vents and the front edge. Approve the liner, artwork version and finished box together. See <a href="https://www.fefco.org/download/file/fid/2136#page=10" rel="noopener" target="_blank">FEFCO’s flute profiles (PDF, Table 1) ↗</a> for general board geometry.</p>
        </div>
        <aside class="vpb-expert-note"><strong>Food-contact requirements depend on the intended use</strong><p>Tell us the food-contact surfaces, temperature at packing, contact time and destination. Review the proposed board, inks, adhesive and any liner or barrier against that brief. The <a href="https://www.fda.gov/food/packaging-food-contact-substances-fcs/food-types-conditions-use-food-contact-substances" target="_blank" rel="noopener">FDA food types and conditions of use</a> explain why these details matter. This reference is not certification of VPN’s products.</p></aside>
    </div></section>

    <section class="vpb-section" id="vpb-quality" aria-labelledby="vpb-quality-title"><div class="vpb-shell">
        <div class="vpb-section-heading"><p class="vpb-eyebrow">Sample review &amp; quality checkpoints</p><h2 id="vpb-quality-title">Approve the details before bulk production.</h2><p>Quality is checked at each stage against the approved sample and specification. Agree the inspection scope and acceptance criteria for your order; a practical sample review includes the points below.</p></div>
        <div class="vpb-quality-grid"><article><span class="vpb-number">01</span><h3>Fit &amp; folding</h3><p>Check the internal footprint, lid clearance and closure with your pizza and any liner. Review folding at the packing bench and fit inside the delivery bag.</p></article><article><span class="vpb-number">02</span><h3>Print &amp; materials</h3><p>Approve artwork position, color reference, board construction and contact surfaces. Match the material documentation to the intended use and destination.</p></article><article><span class="vpb-number">03</span><h3>Your delivery trial</h3><p>Use your pizza, stack and route for an agreed filled-box trial. Review handling and condensation where relevant, and record the trial conditions with the sample approval.</p></article><article><span class="vpb-number">04</span><h3>Packing &amp; dispatch</h3><p>Confirm quantity per carton or bundle, flat-packed dimensions, labels and storage needs. Keep packing details consistent with the shipping quotation.</p></article></div>
        <div class="vpb-quality-footer"><a class="vpb-button" href="#vpb-quote"><span>Plan my pizza box sample</span><span class="vpb-arrow" aria-hidden="true">&rarr;</span></a><?php if ($size_guide && 'publish' === $size_guide->post_status) : ?><a class="vpb-text-link" href="<?php echo esc_url(get_permalink($size_guide)); ?>">Read the pizza box size guide &rarr;</a><?php endif; ?></div>
    </div></section>

    <?php get_template_part('template-parts/pizza-shipping'); ?>

    <section class="vpb-section vpb-process-section" id="vpb-process"><div class="vpb-shell vpb-process-layout"><div><p class="vpb-eyebrow">How a project moves forward</p><h2>Keep repeat orders consistent across locations</h2><p class="vpb-section-intro">For each reorder, send the previous order reference and flag changes before requesting a production date. Keep the signed sample and print proof together.</p><a class="vpb-button" href="#vpb-quote">Start Your Project Brief <span aria-hidden="true">&rarr;</span></a></div><ol class="vpb-steps"><li><span>01</span><div><h3>Identify the approved version</h3><p>Match each size to a drawing revision, logo file and destination. Mark any seasonal print that must stop after this run.</p></div></li><li><span>02</span><div><h3>Separate repeat and new work</h3><p>Ask for setup costs and unit prices by version. A new liner, board grade or artwork may need another proof even if the size stays the same.</p></div></li><li><span>03</span><div><h3>Record sample acceptance</h3><p>Record who approved the sample, the test load, the delivery time and any changes to the fold or print. Use the same checks at the next delivery.</p></div></li><li><span>04</span><div><h3>Check the receiving plan</h3><p>Match the carton label, artwork revision, pack count and release date to each warehouse. Keep future forecasts separate from purchase orders.</p></div></li></ol></div></section>

    <section class="vpb-section vpb-section--soft" id="vpb-quote-checklist"><div class="vpb-shell"><details class="vpb-rfq-details"><summary><span>Preparing a detailed brief?</span><strong>See what to include in your pizza box enquiry</strong><span class="vpb-rfq-plus" aria-hidden="true">+</span></summary><p>Send what you have; the remaining requirements can be discussed before sampling.</p><div class="vpb-checklist-grid"><ul><li>Pizza, flatbread or food item: maximum finished size and height</li><li>Desired box inside dimensions and opening style, if specified</li><li>Estimated quantity and number of sizes or artwork versions</li><li>Artwork files, target colors and required print coverage</li></ul><ul><li>Delivery country, food-contact surface and applicable market needs</li><li>Delivery bag dimensions, stack height and storage conditions</li><li>Sample, prototype or filled-box trial required before bulk</li><li>Target delivery window, packing and shipping preferences</li></ul></div></details></div></section>

    <section class="vpb-section vpb-faq" id="vpb-faq"><div class="vpb-shell vpb-faq-layout"><div><p class="vpb-eyebrow">Straight answers</p><h2>Pizza Box Buyer Questions</h2><p>Confirm final order requirements in the written quotation and approved specification.</p></div><div class="vpb-accordion"><?php foreach ($faqs as $faq) : ?><details><summary><?php echo esc_html($faq['question']); ?></summary><p><?php echo esc_html($faq['answer']); ?></p></details><?php endforeach; ?></div></div></section>

    <section class="vpb-final-cta"><div class="vpb-shell vpb-final-inner"><div><p class="vpb-eyebrow">Talk through your box requirements</p><h2>Send the Dimensions. We Will Help Scope the Next Step.</h2><p>Contact VPN Paper Box in Vietnam with your product size, quantity and destination. Our team can review the open packaging details with you.</p></div><div class="vpb-final-actions"><a class="vpb-button vpb-button--light" href="#vpb-quote">Request a Pizza Box Quote <span aria-hidden="true">&rarr;</span></a><a class="vpb-contact-link" href="mailto:sales.vpn@hopgiayvpn.com">sales.vpn@hopgiayvpn.com</a><a class="vpb-contact-link" href="https://wa.me/84933102653" target="_blank" rel="noopener">WhatsApp: +84 933 102 653</a></div></div></section>
</main>
<?php get_footer(); ?>
