<section class="faq-section" id="faq" aria-labelledby="home-faq-title" data-home-faq>

    <div class="container faq-wrapper">

        <!-- LEFT IMAGE -->
        <div class="faq-left">
            <?php if (is_front_page()) : ?>
                <a class="image-link" href="<?php echo esc_url(home_url('/catalog/')); ?>" aria-label="Browse our paper box catalog">
            <?php endif; ?>
                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/Faq-Section-Image.jpg'); ?>"
                    alt="Packaging support team reviewing custom box questions"
                    width="512"
                    height="512"
                    loading="lazy"
                    decoding="async"
                >
            <?php if (is_front_page()) : ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- RIGHT FAQ -->
        <div class="faq-right">
            <h2 id="home-faq-title"><?php echo esc_html(is_front_page() ? 'Questions About Ordering Custom Paper Boxes' : 'Frequently Asked Questions'); ?></h2>

            <div class="faq-scroll" data-faq-list>

                <!-- ITEM -->
                <?php 
                $faqs = is_front_page() ? [
                    ["01","What is the MOQ for bulk custom paper boxes?","We confirm the minimum order quantity for each size and design after reviewing your specifications. For a large order, send quantities by design, your delivery destination and the date you need the first shipment. For repeat orders, include expected monthly volume and delivery frequency."],
                    ["02","How long do sampling and bulk production take?","Sampling takes 7–15 days; production takes 7–45 days after sample approval. Timing depends on the design and order. Shipping time is separate and varies by transport method and destination. Tell us when the packaging needs to arrive so we can review the schedule."],
                    ["03","What changes the price of a bulk custom paper box order?","Size, board grade, print colors, finish and quantity per design affect the price of a box. Ask for unit pricing and confirm sample, tooling, packing and freight charges separately so you can compare quotes for the same specification."],
                    ["04","Can I specify pizza boxes for direct food contact?","We review suitability for your specific board, inks, adhesive and any liner. Tell us which surfaces touch food, the temperature at packing, the contact time and the destination market. Confirm which material documents are available before you approve the sample."],
                    ["05","Can I ask for a quote without a finished dieline?","Yes. Send the product dimensions, a reference photo or sketch, estimated order quantity and destination. We can discuss the box structure and sample before you finalize the artwork."],
                    ["06","How can I keep repeat orders consistent?","Keep the approved physical sample, dieline and artwork version with your order record. For a reorder, check that the board, finish and labeling match the approved specification. Confirm any changes with us before the next run."],
                    ["07","Can you make printed paper boxes for international orders?","Yes. Share the destination country and postcode, delivery target and needed packing or labeling details. Ask the factory to specify where any quoted freight service ends and which shipping costs it includes."],
                    ["08","Can you quote folding cartons in multiple sizes or artworks?","Yes. Send the quantity and inside dimensions for each size, your artwork, and how you fill the cartons. Mention whether they will be filled by hand or on a packing line, and confirm the board, closure and assembled fit on your sample."],
                    ["09","Can I approve a physical sample before bulk production?","Yes. Use the sample to check structure, product fit, artwork and finish before approving the final specification. Ask us to confirm the sample fee and scope in your quote."]
                ] : [
                    ["01","What is the MOQ for bulk custom paper boxes?","Our general minimum order quantity is 1,000 pieces. For bulk custom paper boxes and wholesale orders, share the quantity for each size and design, the product to be packed and the delivery destination. We review these details with the materials, printing and packing requirements before preparing your quote."],
                    ["02","How long do sampling and bulk production take?","Sampling takes 7–15 days, depending on the order. Production takes 7–45 days after sample approval, depending on the order. Shipping time is separate and depends on the agreed transport method and destination. Include your target receiving date so we can review the schedule with your packaging requirements."],
                    ["03","What materials and finishing options do you support?","Material options include corrugated (single/double-wall), kraft, SBS folding cartons, rigid set-up boxes, and coated stocks for luxury feel. Finishes: matt/gloss lamination, aqueous, soft-touch, UV spot, foil stamping, emboss/deboss, window patches, and specialty varnishes. Protective inserts: die-cut chipboard, foam, or corrugated partitions. We recommend the smallest environmental footprint that still meets protection and branding needs."],
                    ["04","Are your boxes recyclable and can you support sustainability claims?","Yes — we offer recyclable and recycled-content materials (PCR), water-based inks, and compostable options where appropriate. For clients requiring claims, we provide material specs, chain-of-custody documentation, and guidance on accurate, verifiable labeling (FSC, recycled content, recyclability instructions) to avoid greenwashing and ensure compliance with retailer and regulatory requirements."],
                    ["05","Do you provide design support and pre-production samples?","Yes. We provide design support and develop samples to your requested design so you can review the structure, fit, printing and finish before production. Sample fees depend on the design. Share your product dimensions and artwork, if available, so we can review the sample requirements."],
                    ["06","Can you print my logo and brand colors accurately?","Yes. We specialize in custom printed boxes with high-fidelity color reproduction. Using CMYK, Pantone matching, and advanced printing methods, we ensure your brand’s colors and logo appear sharp, vibrant, and consistent across every order."],
                    ["07","What finishing and customization options are available?","Choose from premium finishes such as gloss or matte lamination, soft-touch coating, embossing, debossing, foil stamping, spot UV, and window cutouts. We also provide custom inserts, dividers, and handles to enhance both protection and presentation."],
                    ["08","Do you offer eco-friendly packaging solutions?","Absolutely. Our eco-friendly custom packaging options include recyclable kraft, biodegradable materials, soy-based inks, and reduced-waste production. We also support brands in making verifiable sustainability claims with accurate recycling instructions."],
                    ["09","Can I order a sample before placing a bulk order?","Yes. We make samples to your requested design before bulk production. Sample fees depend on the design, and orders over 5,000 pieces qualify for a refund of 50% of the sample fee. Review and approve the sample and final specifications before production begins."]
                ];

                foreach ($faqs as $index => $faq) :
                    $question_id = 'home-faq-question-' . ($index + 1);
                    $answer_id = 'home-faq-answer-' . ($index + 1);
                    $is_open = 0 === $index;
                ?>

                <div class="faq-item<?php echo $is_open ? ' active' : ''; ?>" data-faq-item>
                    
                    <button
                        class="faq-question"
                        id="<?php echo esc_attr($question_id); ?>"
                        type="button"
                        aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
                        aria-controls="<?php echo esc_attr($answer_id); ?>"
                    >
                        <span class="faq-num" aria-hidden="true"><?php echo esc_html($faq[0]); ?></span>
                        <span class="faq-question-text"><?php echo esc_html($faq[1]); ?></span>
                        <span class="faq-toggle" aria-hidden="true">&#8963;</span>
                    </button>

                    <div
                        class="faq-answer"
                        id="<?php echo esc_attr($answer_id); ?>"
                        role="region"
                        aria-labelledby="<?php echo esc_attr($question_id); ?>"
                        <?php if (!$is_open) : ?>hidden<?php endif; ?>
                    >
                        <p><?php echo esc_html($faq[2]); ?></p>
                    </div>

                </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

    <div class="faq-btn">
        <a href="<?php echo esc_url(home_url('/contact/#quote')); ?>">Ask a Custom Packaging Question</a>
    </div>

</section>
