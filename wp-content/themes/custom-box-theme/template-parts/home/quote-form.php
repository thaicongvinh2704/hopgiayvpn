<?php
$quote_args = is_array($args) ? $args : array();
if (function_exists('vpn_drawer_quote_context')) { $quote_args = array_merge(vpn_drawer_quote_context(), $quote_args); }
$quote_args = apply_filters('custom_box_quote_form_args', $quote_args);
$quote_section_id = isset($quote_args['section_id']) ? sanitize_html_class($quote_args['section_id']) : 'quote';
$quote_form_id = isset($quote_args['form_id']) ? sanitize_html_class($quote_args['form_id']) : $quote_section_id . '-request-form';
$quote_form_panel_id = isset($quote_args['form_panel_id']) ? sanitize_html_class($quote_args['form_panel_id']) : '';
$quote_id_prefix = $quote_section_id . '-field';
$quote_heading_id = $quote_section_id . '-heading';
$quote_error_id = $quote_section_id . '-errors';
$quote_status_id = $quote_section_id . '-status';
$quote_product_type = isset($quote_args['product_type']) ? sanitize_key($quote_args['product_type']) : 'boxes';
$quote_product_value = array_key_exists('product_value', $quote_args) ? sanitize_text_field($quote_args['product_value']) : (function_exists('custom_box_quote_product_name') ? custom_box_quote_product_name() : '');
$quote_source = isset($quote_args['quote_source']) ? sanitize_key($quote_args['quote_source']) : '';
$quote_form_location = isset($quote_args['form_location']) ? sanitize_text_field($quote_args['form_location']) : '';
$quote_current_page_url = isset($quote_args['current_page_url']) ? esc_url_raw($quote_args['current_page_url']) : '';
$quote_require_privacy_consent = !empty($quote_args['require_privacy_consent']);
$quote_is_paper_bag = 'paper_bags' === $quote_product_type;
$quote_is_nesting_set = 'custom-nesting-gift-box-set' === $quote_source;
$quote_quantity_label = $quote_is_nesting_set ? 'Estimated quantity in complete sets' : 'Estimated quantity';
$quote_quantity_example = $quote_is_paper_bag ? 'For example: 1,000 bags' : 'For example: 1,000';
$quote_size_help = 'Enter finished product dimensions if known. All size fields are optional.';
if ($quote_is_nesting_set) {
    $quote_quantity_example = 'For example: 1,000 sets';
    $quote_size_help = 'Enter the largest finished box size below if known. List all five sizes in the additional message or attach a drawing.';
}
$quote_product_example = $quote_is_paper_bag ? 'For example: kraft retail bag with twisted paper handles' : 'For example: rigid gift box';
$quote_message_hint = $quote_is_paper_bag
    ? 'Product use, paper, handles, artwork, printing, packing, delivery destination or other requirements'
    : 'Product use, delivery destination, timeline, references or other requirements';
if (!$quote_is_paper_bag && !$quote_is_nesting_set && (is_front_page() || is_page('contact')
    || (is_singular('product') && has_term('pizza-boxes', 'product_cat', get_queried_object_id())))) {
    $quote_quantity_example = 'Total quantity';
}
$home_quote_layout = is_front_page() && 'quote' === $quote_section_id && !$quote_is_paper_bag;
if ($home_quote_layout) {
    $quote_product_example = 'Retail folding carton or 12-inch pizza box';
    $quote_message_hint = 'Quantity by size and artwork, product use, delivery city and deadline. For sampling, note whether you need to check fit, print or both.';
}
$quote_status = isset($_GET['quote_status']) ? sanitize_text_field(wp_unslash($_GET['quote_status'])) : '';
$quote_messages = array(
    'success'      => 'Thank you. Your quote request has been sent successfully.',
    'failed'       => 'Sorry, we could not send your request right now. Please try again later.',
    'missing'      => $quote_is_paper_bag ? 'Please fill in your name, email, quantity, delivery country or region, and paper bag type.' : 'Please fill in your name, email, and product name.',
    'invalid'      => 'The form session expired. Please refresh the page and try again.',
    'file'         => 'Please upload a valid artwork file under 10MB.',
    'captcha'      => 'Security verification could not be completed. Please reload the page and try again.',
    'spam'         => 'Sorry, this request could not be accepted.',
    'rate_limited' => 'Too many quote requests. Please wait a few minutes and try again.',
);
$quote_stock_options = $quote_is_paper_bag ? array(
    'Brown kraft paper',
    'White kraft paper',
    'Coated or art paper',
    'Recycled kraft paper',
    'Specialty or textured paper',
    'Other / custom option',
) : array(
    '12pt SBS Paperboard',
    '14pt C1S / C2S Cardstock',
    '16pt Premium Paperboard',
    '18pt Coated Cardstock',
    '20pt Thick Cardstock',
    '22pt Rigid Stock',
    '24pt Chipboard',
    'Kraft Brown Paperboard',
    'White Kraft Board',
    'Corrugated E-Flute',
    'Corrugated B-Flute',
    'Corrugated C-Flute',
    'Rigid 60-100 pt',
    'Recycled Cardstock',
    'Textured / Linen',
    'Metallic / Pearlescent',
    'Custom Option (other)',
);
$quote_handle_options = array(
    'Twisted paper handles',
    'Flat paper handles',
    'Cotton rope handles',
    'PP rope handles',
    'Ribbon handles',
    'Die-cut handles',
    'No handles',
    'Other / custom option',
);
$quote_printing_options = $quote_is_paper_bag ? array(
    'No printing',
    'One-color printing',
    'Two-color printing',
    'Full-color CMYK',
    'Pantone printing',
    'Other / custom option',
) : array(
    'No Printing (Plain)',
    '1 Color (Single Side)',
    '2 Color (Single Side)',
    'Full Color CMYK',
    'PMS (Pantone) Printing',
    'Digital Printing',
    'Offset Printing',
    'Inside & Outside Printing',
    'Spot Color Printing',
    'Custom Option (other)',
);
$quote_finishing_options = $quote_is_paper_bag ? array(
    'No additional finishing',
    'Matte lamination',
    'Gloss lamination',
    'Soft-touch lamination',
    'Foil stamping',
    'Embossing',
    'Debossing',
    'Spot UV',
    'Other / custom option',
) : array(
    'Gloss Lamination',
    'Matte Lamination',
    'Soft Touch Lamination',
    'Spot UV Coating',
    'Aqueous Coating',
    'Foil Stamping',
    'Embossing',
    'Debossing',
    'Die Cutting',
    'Window Patching',
    'Inner Foil Lining',
    'Raised Ink',
    'Custom Option (other)',
);
$quote_brief_points = $quote_is_paper_bag ? array(
    array('title' => 'Bag Type and Intended Use', 'text' => 'Tell us what the bag will carry and where it will be used.'),
    array('title' => 'Finished Dimensions', 'text' => 'Share the width, height and gusset if known.'),
    array('title' => 'Paper and Handle Preferences', 'text' => 'Select known preferences or ask our team to review suitable options.'),
    array('title' => 'Artwork and Printing', 'text' => 'Attach available artwork and note colors or finishes to review.'),
    array('title' => 'Estimated Quantity', 'text' => 'Provide the required quantity for a project-specific assessment.'),
    array('title' => 'Delivery Destination', 'text' => 'Include the country or region so packing and shipping requirements can be reviewed.'),
    array('title' => 'Target Schedule', 'text' => 'Share the required delivery or launch date when known.'),
) : array(
    array('title' => 'Product and Box Type', 'text' => 'Identify what the pack holds and the structure you need.'),
    array('title' => 'Dimensions and Fit', 'text' => 'Share product size, box size, and any insert requirements.'),
    array('title' => 'Material Direction', 'text' => 'State known material needs or ask for options to compare.'),
    array('title' => 'Artwork and Print', 'text' => 'Attach available artwork and note colors or finishes to review.'),
    array('title' => 'Order Quantity', 'text' => 'Provide the quantity needed for a project-specific assessment.'),
    array('title' => 'Delivery Destination', 'text' => 'Include the destination so packing and logistics can be discussed.'),
    array('title' => 'Timing and Constraints', 'text' => 'Note your target date and any handling or compliance needs.'),
);
$quote_brief = !$quote_is_paper_bag && is_array($quote_args['product_brief'] ?? null) ? $quote_args['product_brief'] : [];
$compact_flow = !empty($quote_brief) || (!$quote_is_paper_bag && !empty($quote_args['compact_flow']));
if ($compact_flow && !empty($quote_args['bakery_sample'])) {
    $quote_stock_options = array('Greaseproof paper', 'Other / custom option');
    $quote_product_example = 'For example: greaseproof bakery paper bags';
    $quote_message_hint = 'Baked goods, bag style, grease resistance, printing and delivery requirements';
}
if (!empty($quote_brief)) {
    $quote_product_example = $quote_brief['example'];
    $quote_quantity_label = $quote_brief['quantity'];
    $quote_size_help = $quote_brief['size_help'];
    $quote_message_hint = $quote_brief['hint'];
    $quote_stock_options = $quote_brief['stock'];
    $quote_finishing_options = $quote_brief['finishes'];
    $quote_printing_options = ['No printing', 'CMYK printing', 'Pantone printing', 'Other / custom option'];
    $quote_brief_points = [];
    foreach ($quote_brief['points'] as $heading => $detail) {
        $quote_brief_points[] = ['title' => $heading, 'text' => $detail];
    }
}
$quote_status_message = isset($quote_messages[$quote_status]) ? $quote_messages[$quote_status] : '';
?>

<section class="quote-section" id="<?php echo esc_attr($quote_section_id); ?>" aria-labelledby="<?php echo esc_attr($quote_heading_id); ?>">
    <div class="container quote-wrapper">
        <div class="quote-left">
            <?php if ($compact_flow && !$home_quote_layout) : ?><details class="vpn-brief" open data-responsive-disclosure><summary>How to prepare your quote request</summary><?php endif; ?>
            <h2 id="<?php echo esc_attr($quote_heading_id); ?>">
                <?php if ($quote_is_paper_bag) : ?>
                    Prepare a Clear Brief for
                    <span>Your Paper Bag Quote</span>
                <?php else : ?>
                    Prepare a Clear Brief for
                    <span>Your Packaging Quote</span>
                <?php endif; ?>
            </h2>

            <?php if ($compact_flow && $home_quote_layout) : ?>
                <details class="vpn-brief" open data-responsive-disclosure>
                    <summary>How to prepare your quote request</summary>
            <?php endif; ?>
            <ul class="quote-list">
                <?php foreach ($quote_brief_points as $quote_brief_point) : ?>
                    <li>
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        <div>
                            <?php if ($home_quote_layout) : ?>
                                <details class="read-more">
                                    <summary><strong><?php echo esc_html($quote_brief_point['title']); ?></strong></summary>
                                    <p><?php echo esc_html($quote_brief_point['text']); ?></p>
                                </details>
                            <?php else : ?>
                                <strong><?php echo esc_html($quote_brief_point['title']); ?></strong><p><?php echo esc_html($quote_brief_point['text']); ?></p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if ($compact_flow) : ?></details><?php endif; ?>
        </div>

        <div class="quote-form-box"<?php if ($quote_form_panel_id) : ?> id="<?php echo esc_attr($quote_form_panel_id); ?>" tabindex="-1"<?php endif; ?>>
            <?php if ($compact_flow && !empty($quote_args['sample_image_id'])) : ?>
                <div class="vpn-sample-card">
                    <?php echo wp_get_attachment_image($quote_args['sample_image_id'], 'thumbnail', false, array('alt' => '', 'loading' => 'lazy')); ?>
                    <span><small>Selected sample</small><?php echo esc_html($quote_product_value); ?></span>
                </div>
            <?php endif; ?>
            <div class="form-header" role="heading" aria-level="2"><?php echo $compact_flow ? 'Request a Packaging Quote' : ($quote_form_panel_id ? 'Request a Quote or Sample' : ($quote_is_paper_bag ? 'Request Your Custom Paper Bag Quote' : 'Get Your Custom Box Quote')); ?></div>
            <p class="quote-form-intro"><?php echo $quote_form_panel_id ? 'Share your requirements and mention if you need a sample. Fields marked ' : ($quote_is_paper_bag ? 'Share your bag specification and contact details. Fields marked ' : 'Tell us what you need. Fields marked '); ?><span aria-hidden="true">*</span><span class="screen-reader-text">required</span> are required.</p>

            <div
                class="quote-form-error-summary"
                id="<?php echo esc_attr($quote_error_id); ?>"
                role="alert"
                tabindex="-1"
                hidden
                data-form-error-summary
            ></div>

            <div
                class="quote-form-message<?php echo $quote_status ? ' quote-form-message-' . esc_attr($quote_status) : ''; ?>"
                id="<?php echo esc_attr($quote_status_id); ?>"
                role="status"
                aria-live="polite"
                aria-atomic="true"
                data-quote-status
                <?php echo $quote_status_message ? '' : 'hidden'; ?>
            ><?php echo esc_html($quote_status_message); ?></div>

            <form
                class="quote-form"
                id="<?php echo esc_attr($quote_form_id); ?>"
                method="post"
                action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                enctype="multipart/form-data"
                aria-describedby="<?php echo esc_attr($quote_error_id . ' ' . $quote_status_id); ?>"
                data-primary-quote-form
                novalidate
            >
                <input type="hidden" name="action" value="custom_box_quote_form">
                <input type="hidden" name="product_type" value="<?php echo esc_attr($quote_product_type); ?>">
                <?php if ($quote_source) : ?><input type="hidden" name="quote_source" value="<?php echo esc_attr($quote_source); ?>"><?php endif; ?>
                <?php if ($quote_form_location) : ?><input type="hidden" name="form_location" value="<?php echo esc_attr($quote_form_location); ?>"><?php endif; ?>
                <?php if ($quote_current_page_url) : ?><input type="hidden" name="current_page_url" value="<?php echo esc_url($quote_current_page_url); ?>"><?php endif; ?>
                <?php $quote_nonce_field = wp_nonce_field('custom_box_quote_form', 'custom_box_quote_nonce', false, false); echo str_replace('id="custom_box_quote_nonce"', 'id="' . esc_attr($quote_id_prefix . '-nonce') . '"', $quote_nonce_field); ?>
                <?php custom_box_quote_form_anti_spam_fields('quote'); ?>

                <fieldset class="quote-fieldset">
                    <legend>Project basics</legend>
                    <div class="quote-field">
                        <label for="<?php echo esc_attr($quote_id_prefix); ?>-product">
                            <?php echo $quote_is_paper_bag ? 'Paper bag type or intended use' : 'Product or packaging type'; ?> <span class="required-marker" aria-hidden="true">*</span>
                        </label>
                        <?php if ($compact_flow && !empty($quote_args['sample_image_id'])) : ?>
                        <textarea id="<?php echo esc_attr($quote_id_prefix); ?>-product" name="product_name" rows="2" autocomplete="off" placeholder="<?php echo esc_attr($quote_product_example); ?>" required><?php echo esc_textarea($quote_product_value); ?></textarea>
                        <?php else : ?>
                        <input
                            id="<?php echo esc_attr($quote_id_prefix); ?>-product"
                            type="text"
                            name="product_name"
                            value="<?php echo esc_attr($quote_product_value); ?>"
                            placeholder="<?php echo esc_attr($quote_product_example); ?>"
                            autocomplete="off"
                            required
                        >
                        <?php endif; ?>
                    </div>
                    <?php if ($compact_flow) : ?>
                    <div class="quote-field">
                        <label for="<?php echo esc_attr($quote_id_prefix); ?>-quantity"><?php echo esc_html($quote_quantity_label); ?><?php if ($quote_is_paper_bag) : ?> <span class="required-marker" aria-hidden="true">*</span><?php endif; ?></label>
                        <input id="<?php echo esc_attr($quote_id_prefix); ?>-quantity" type="number" name="quantity" min="1" step="1" inputmode="numeric" placeholder="<?php echo esc_attr($quote_quantity_example); ?>"<?php echo $quote_is_paper_bag ? ' required' : ''; ?>>
                    </div>
                    <?php endif; ?>
                </fieldset>

                <?php if ($compact_flow) : ?>
                <details class="quote-optional-disclosure vpn-specs">
                    <summary>Dimensions, material and printing (optional)</summary>
                <?php endif; ?>
                <fieldset class="quote-fieldset">
                    <legend><?php echo $compact_flow ? 'Dimensions' : 'Size and quantity'; ?></legend>
                    <p class="quote-fieldset-help" id="<?php echo esc_attr($quote_id_prefix); ?>-size-help"><?php echo esc_html($quote_size_help); ?></p>
                    <div class="quote-dimension-grid" aria-describedby="<?php echo esc_attr($quote_id_prefix); ?>-size-help">
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-length"><?php echo $quote_is_paper_bag ? 'Width' : esc_html($quote_brief['labels'][0] ?? 'Length'); ?></label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-length" type="number" name="length" min="0" step="any" inputmode="decimal" placeholder="0">
                        </div>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-width"><?php echo $quote_is_paper_bag ? 'Height' : esc_html($quote_brief['labels'][1] ?? 'Width'); ?></label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-width" type="number" name="width" min="0" step="any" inputmode="decimal" placeholder="0">
                        </div>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-depth"><?php echo $quote_is_paper_bag ? 'Gusset' : esc_html($quote_brief['labels'][2] ?? 'Depth'); ?></label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-depth" type="number" name="depth" min="0" step="any" inputmode="decimal" placeholder="0">
                        </div>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-unit">Unit</label>
                            <select id="<?php echo esc_attr($quote_id_prefix); ?>-unit" name="unit">
                                <option value="">Choose unit</option>
                                <option value="cm">CM</option>
                                <option value="mm">MM</option>
                                <option value="inch">Inch</option>
                            </select>
                        </div>
                    </div>
                    <?php if (!$compact_flow) : ?>
                    <div class="quote-field">
                        <label for="<?php echo esc_attr($quote_id_prefix); ?>-quantity"><?php echo esc_html($quote_quantity_label); ?><?php if ($quote_is_paper_bag) : ?> <span class="required-marker" aria-hidden="true">*</span><?php endif; ?></label>
                        <input id="<?php echo esc_attr($quote_id_prefix); ?>-quantity" type="number" name="quantity" min="1" step="1" inputmode="numeric" placeholder="<?php echo esc_attr($quote_quantity_example); ?>"<?php echo $quote_is_paper_bag ? ' required' : ''; ?>>
                    </div>
                    <?php endif; ?>
                </fieldset>

                <?php if (!$compact_flow) : ?>
                <details class="quote-optional-disclosure" open data-responsive-disclosure>
                    <summary><?php echo $quote_is_paper_bag ? 'More paper bag specifications (optional)' : 'More packaging specifications (optional)'; ?></summary>
                <?php endif; ?>
                    <fieldset class="quote-fieldset quote-fieldset-optional">
                        <legend class="screen-reader-text"><?php echo $quote_is_paper_bag ? 'Paper, handle, printing and finishing options' : 'Material, printing and finishing options'; ?></legend>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-stock"><?php echo $quote_is_paper_bag ? 'Paper / stock' : 'Material or stock'; ?></label>
                            <select id="<?php echo esc_attr($quote_id_prefix); ?>-stock" name="stock_option">
                                <option value="">Not decided yet</option>
                                <?php foreach ($quote_stock_options as $quote_stock_option) : ?><option value="<?php echo esc_attr($quote_stock_option); ?>"><?php echo esc_html($quote_stock_option); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($quote_is_paper_bag) : ?>
                            <div class="quote-field">
                                <label for="<?php echo esc_attr($quote_id_prefix); ?>-handle">Handle preference</label>
                                <select id="<?php echo esc_attr($quote_id_prefix); ?>-handle" name="material_preference">
                                    <option value="">Not decided yet</option>
                                    <?php foreach ($quote_handle_options as $quote_handle_option) : ?><option value="<?php echo esc_attr($quote_handle_option); ?>"><?php echo esc_html($quote_handle_option); ?></option><?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-printing">Printing</label>
                            <select id="<?php echo esc_attr($quote_id_prefix); ?>-printing" name="printing_option">
                                <option value="">Not decided yet</option>
                                <?php foreach ($quote_printing_options as $quote_printing_option) : ?><option value="<?php echo esc_attr($quote_printing_option); ?>"><?php echo esc_html($quote_printing_option); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-finishing">Finishing</label>
                            <select id="<?php echo esc_attr($quote_id_prefix); ?>-finishing" name="finishing_option">
                                <option value="">Not decided yet</option>
                                <?php foreach ($quote_finishing_options as $quote_finishing_option) : ?><option value="<?php echo esc_attr($quote_finishing_option); ?>"><?php echo esc_html($quote_finishing_option); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                    </fieldset>
                </details>

                <fieldset class="quote-fieldset">
                    <legend>Your contact details</legend>
                    <div class="quote-contact-grid">
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-name">Full name <span class="required-marker" aria-hidden="true">*</span></label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-name" type="text" name="full_name" autocomplete="name" required>
                        </div>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-company">Company</label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-company" type="text" name="company" autocomplete="organization">
                        </div>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-country"><?php echo $quote_is_paper_bag ? 'Delivery country or region' : 'Country or region'; ?><?php if ($quote_is_paper_bag) : ?> <span class="required-marker" aria-hidden="true">*</span><?php endif; ?></label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-country" type="text" name="country" autocomplete="country-name"<?php echo $quote_is_paper_bag ? ' required' : ''; ?>>
                        </div>
                        <div class="quote-field">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-phone"><?php echo $quote_is_paper_bag ? 'Phone or WhatsApp (optional)' : 'Phone or messaging number'; ?></label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-phone" type="tel" name="phone" autocomplete="tel" inputmode="tel">
                        </div>
                        <div class="quote-field quote-field-wide">
                            <label for="<?php echo esc_attr($quote_id_prefix); ?>-email"><?php echo $quote_is_paper_bag ? 'Work email' : 'Email'; ?> <span class="required-marker" aria-hidden="true">*</span></label>
                            <input id="<?php echo esc_attr($quote_id_prefix); ?>-email" type="email" name="email" autocomplete="email" inputmode="email" required>
                        </div>
                    </div>
                </fieldset>

                <?php if ($home_quote_layout) : ?>
                    <details class="quote-optional-disclosure artwork"<?php echo 'file' === $quote_status ? ' open' : ''; ?>>
                        <summary>Add artwork or notes (optional)</summary>
                <?php endif; ?>
                <fieldset class="quote-fieldset">
                    <legend>Artwork and project notes</legend>
                    <div class="quote-field">
                        <label for="<?php echo esc_attr($quote_id_prefix); ?>-artwork">Artwork file <span class="optional-label">(optional)</span></label>
                        <p class="quote-field-help" id="<?php echo esc_attr($quote_id_prefix); ?>-artwork-help">PNG, PDF, JPG, WebP, DOC, PSD, CDR or EPS; maximum 10MB.</p>
                        <input
                            id="<?php echo esc_attr($quote_id_prefix); ?>-artwork"
                            type="file"
                            name="artwork"
                            accept=".png,.pdf,.jpg,.jpeg,.webp,.doc,.docx,.gif,.psd,.cdr,.eps"
                            aria-describedby="<?php echo esc_attr($quote_id_prefix); ?>-artwork-help"
                        >
                    </div>
                    <div class="quote-field">
                        <label for="<?php echo esc_attr($quote_id_prefix); ?>-message"><?php echo $quote_is_paper_bag ? 'Project notes' : 'Additional message'; ?> <span class="optional-label">(optional)</span></label>
                        <textarea id="<?php echo esc_attr($quote_id_prefix); ?>-message" name="message" rows="5" placeholder="<?php echo esc_attr($quote_message_hint); ?>"></textarea>
                    </div>
                </fieldset>

                <?php if ($home_quote_layout) : ?></details><?php endif; ?>

                <?php if ($quote_require_privacy_consent) : ?>
                    <fieldset class="quote-fieldset quote-consent-fieldset">
                        <legend>Privacy</legend>
                        <label class="quote-consent-label">
                            <input type="checkbox" name="privacy_consent" value="yes" required>
                            <span>I agree that VPN Paper Box may use this information to review and respond to my quotation request. <?php
                                $quote_privacy_policy_url = function_exists('custom_box_get_privacy_policy_url') ? custom_box_get_privacy_policy_url() : '';
                                if ($quote_privacy_policy_url) :
                                    ?><a href="<?php echo esc_url($quote_privacy_policy_url); ?>">View the Privacy Policy</a><?php
                                endif;
                            ?></span>
                        </label>
                    </fieldset>
                <?php endif; ?>

                <fieldset class="quote-fieldset quote-security-fieldset">
                    <legend>Security check</legend>
                    <?php custom_box_quote_form_recaptcha_fields(); ?>
                </fieldset>

                <button type="submit" class="btn-primary quote-submit-button" data-submit-label="<?php echo esc_attr($quote_is_paper_bag ? 'Request a Custom Paper Bag Quote' : 'Submit Quote'); ?>">
                    <span><?php echo $quote_is_paper_bag ? 'Request a Custom Paper Bag Quote' : 'Submit Quote'; ?></span>
                </button>
            </form>

            <script>
                (function() {
                    var statusMessages = {
                        success: 'Thank you. We have received your quote request.',
                        pending: 'Sending your request...',
                        uncertain: 'We could not confirm receipt. Your details are still here. Please retry or email sales.vpn@hopgiayvpn.com.',
                        duplicate: 'We already received a similar request. Please contact us if you need to make changes.',
                        consent: 'Please review the privacy notice and confirm your consent.',
                        quantity: 'Please check the required quantity.',
                        failed: 'Sorry, we could not send your request right now. Please try again later.',
                        missing: 'Please fill in your name, email, and product name.',
                        invalid: 'The form session expired. Please refresh the page and try again.',
                        file: 'Please upload a valid artwork file under 10MB.',
                        captcha: 'Security verification could not be completed. Please reload the page and try again.',
                        spam: 'Sorry, this request could not be accepted.',
                        rate_limited: 'Too many quote requests. Please wait a few minutes and try again.'
                    };

                    function getFieldLabel(form, field) {
                        var label = field.id ? form.querySelector('label[for="' + field.id + '"]') : null;
                        return label ? label.textContent.replace('*', '').trim() : (field.name || 'This field');
                    }

                    function clearFieldError(field) {
                        var errorId = field.id ? field.id + '-error' : '';
                        var describedBy = (field.getAttribute('aria-describedby') || '')
                            .split(/\s+/)
                            .filter(function(id) { return id && id !== errorId; });
                        var inlineError = errorId ? document.getElementById(errorId) : null;

                        if (inlineError) {
                            inlineError.remove();
                        }

                        if (describedBy.length) {
                            field.setAttribute('aria-describedby', describedBy.join(' '));
                        } else {
                            field.removeAttribute('aria-describedby');
                        }

                        field.removeAttribute('aria-invalid');
                        field.classList.remove('is-invalid');
                    }

                    function validateQuoteForm(form) {
                        var summary = form.parentNode.querySelector('[data-form-error-summary]');
                        var invalidFields;

                        form.querySelectorAll('[aria-invalid="true"]').forEach(clearFieldError);

                        if (form.checkValidity()) {
                            if (summary) {
                                summary.hidden = true;
                                summary.innerHTML = '';
                            }
                            return true;
                        }

                        invalidFields = Array.from(
                            form.querySelectorAll('input:invalid, select:invalid, textarea:invalid')
                        );

                        if (summary) {
                            var heading = document.createElement('p');
                            var list = document.createElement('ul');
                            summary.innerHTML = '';
                            heading.textContent = 'Please review the following fields:';
                            summary.appendChild(heading);

                            invalidFields.forEach(function(field) {
                                var fieldLabel = getFieldLabel(form, field);
                                var errorText = fieldLabel + ': ' + (field.validationMessage || 'Please complete this field.');
                                var errorId = field.id ? field.id + '-error' : '';
                                var fieldWrapper = field.closest('.quote-field');
                                var item = document.createElement('li');
                                var link = document.createElement('a');
                                var inlineError;
                                var describedBy;

                                field.setAttribute('aria-invalid', 'true');
                                field.classList.add('is-invalid');

                                if (errorId && fieldWrapper) {
                                    inlineError = document.createElement('span');
                                    inlineError.className = 'quote-field-error';
                                    inlineError.id = errorId;
                                    inlineError.dataset.errorFor = field.id;
                                    inlineError.textContent = field.validationMessage || 'Please complete this field.';
                                    fieldWrapper.appendChild(inlineError);
                                    describedBy = (field.getAttribute('aria-describedby') || '')
                                        .split(/\s+/)
                                        .filter(Boolean);
                                    if (!describedBy.includes(errorId)) {
                                        describedBy.push(errorId);
                                    }
                                    field.setAttribute('aria-describedby', describedBy.join(' '));
                                }

                                link.href = field.id ? '#' + field.id : '#';
                                link.textContent = errorText;
                                link.addEventListener('click', function(linkEvent) {
                                    linkEvent.preventDefault();
                                    field.focus();
                                });
                                item.appendChild(link);
                                list.appendChild(item);
                            });

                            summary.appendChild(list);
                            summary.hidden = false;
                            summary.focus();
                        }

                        return false;
                    }

                    if (!window.customBoxQuoteValidationCaptureReady) {
                        window.customBoxQuoteValidationCaptureReady = true;
                        document.addEventListener('submit', function(event) {
                            var form = event.target;

                            if (!form || !form.matches('.quote-form[data-primary-quote-form]')) {
                                return;
                            }

                            if (form.dataset.submitting === 'true' || !validateQuoteForm(form)) {
                                event.preventDefault();
                                event.stopImmediatePropagation();
                            }
                        }, true);
                    }

                    document.querySelectorAll('.quote-form[data-primary-quote-form]').forEach(function(form) {
                        // Keep the native multipart POST for browsers without fetch.
                        if (form.dataset.quoteReady || !window.fetch || !window.FormData || !window.AbortController || !window.crypto || !window.crypto.getRandomValues) {
                            return;
                        }

                        form.dataset.quoteReady = '1';
                        var requestId = '';
                        var message = form.parentNode.querySelector('[data-quote-status]');
                        var button = form.querySelector('button[type="submit"]');
                        var buttonLabel = button ? button.querySelector('span') : null;
                        var defaultButtonText = buttonLabel ? buttonLabel.textContent : 'Submit Quote';

                        function showStatus(status, text) {
                            if (!message) return;
                            message.hidden = false;
                            message.className = 'quote-form-message quote-form-message-' +
                                (status === 'uncertain' ? 'pending' : status);
                            message.textContent = text || statusMessages[status];
                        }

                        function setBusy(busy) {
                            form.dataset.submitting = String(busy);
                            if (button) {
                                button.disabled = busy;
                                button.setAttribute('aria-disabled', String(busy));
                            }
                            if (buttonLabel) buttonLabel.textContent = busy ? 'Sending...' : defaultButtonText;
                        }

                        function newRequestId() {
                            var bytes = window.crypto.getRandomValues(new Uint8Array(16));
                            return Array.from(bytes, function(n) { return ('0' + n.toString(16)).slice(-2); }).join('');
                        }

                        // Keep the key for an unchanged retry, never for edited details or a new artwork file.
                        function changed() { requestId = ''; }
                        form.addEventListener('input', changed);
                        form.addEventListener('change', changed);
                        form.addEventListener('reset', changed);

                        form.querySelectorAll('input, select, textarea').forEach(function(field) {
                            field.addEventListener('input', function() {
                                if (field.checkValidity()) {
                                    clearFieldError(field);
                                }
                            });
                            field.addEventListener('change', function() {
                                if (field.checkValidity()) {
                                    clearFieldError(field);
                                }
                            });
                        });

                        form.addEventListener('submit', async function(event) {
                            event.preventDefault();
                            if (form.dataset.submitting === 'true' || !validateQuoteForm(form)) return;

                            var controller = new AbortController();
                            var body = new FormData(form);
                            var sentId = requestId || newRequestId();
                            requestId = sentId;
                            body.set('quote_request_id', sentId);
                            body.set('response_format', 'primary_quote_json');
                            setBusy(true);
                            if (message && button) button.before(message);
                            showStatus('pending');

                            // A slow network is not a rejection. Keep listening for the server's acknowledgement.
                            var slow = window.setTimeout(function() {
                                showStatus('pending', 'Still waiting for confirmation. Please keep this page open.');
                            }, 12000);
                            var timeout = window.setTimeout(function() { controller.abort(); }, 120000);
                            var status = 'uncertain';
                            try {
                                var response = await fetch(form.getAttribute('action'), {
                                    method: 'POST',
                                    body: body,
                                    credentials: 'same-origin',
                                    mode: 'same-origin',
                                    redirect: 'error',
                                    signal: controller.signal
                                });
                                var result = await response.json();
                                var code = result && result.data && result.data.status;
                                if (response.ok && result.success === true && code === 'received') {
                                    status = 'success';
                                } else if (result.success === false && code !== 'success' &&
                                    Object.prototype.hasOwnProperty.call(statusMessages, code)) {
                                    status = code;
                                }
                            } catch (error) {
                                // A dropped connection or unexpected HTML cannot tell us whether the save succeeded.
                            } finally {
                                window.clearTimeout(slow);
                                window.clearTimeout(timeout);
                                setBusy(false);
                            }

                            showStatus(status);
                            if (status !== 'success') return;
                            if (requestId === sentId) form.reset();
                            if (!window.__vpnGoogleAdsQuoteConversionSent && typeof window.gtag === 'function') {
                                window.gtag('event', 'conversion', {
                                    send_to: 'AW-18190091085/6FzwCNKm0NscEM2G2-FD'
                                });
                                window.__vpnGoogleAdsQuoteConversionSent = true;
                            }
                        });
                    });
                })();
            </script>
        </div>
    </div>
</section>
