<?php
/**
 * Plugin Name: VPN Packaging Buying Guides
 * Description: Buyer guidance and search metadata for selected WooCommerce categories and products.
 */

defined('ABSPATH') || exit;

function vpn_packaging_buying_pages(): array {
    $discovery_set_minimum = 'Reference MOQ: 1,000 boxes for this discovery set. Confirm the minimum per design in your written quotation.';

    return [
        'custom-nesting-gift-boxes' => [
            'heading' => 'Custom Nesting Gift Boxes',
            'guide' => 'nesting-gift-boxes-guide',
            'anchor' => 'nesting-box-set-guide',
            'eyebrow' => 'Five-piece sets for wholesale and private label',
            'hero_alt' => 'Five stacked botanical gift boxes with lift-off lids in sage and ivory',
            'title' => 'Wholesale Custom Nesting Gift Boxes | Vietnam',
            'description' => 'Explore five print options for a custom 5-piece nesting gift box set made in Vietnam, with lift-off lids, private-label artwork and bulk retail packing.',
            'intro' => 'VPN Packaging makes custom nesting gift boxes in Ho Chi Minh City, Vietnam for retail chains, gift-wrap distributors and importers. The set includes five square rigid boxes with individual lift-off lids. Choose from five print styles and request a quote by number of complete sets.',
        ],
        'bird-nest-packaging-boxes' => [
            'heading' => "Custom Bird's Nest Gift Boxes",
            'hero_alt' => 'Open blue bird’s nest gift box with a four-compartment upper tray and a pull-out drawer',
            'guide' => 'bird-nest-buying-guide',
            'anchor' => 'bird-nest-box-styles',
            'eyebrow' => 'Made in Vietnam · Gift packaging for sealed jars',
            'title' => 'Bird’s Nest Gift Box Manufacturer in Vietnam | VPN',
            'description' => "Order custom bird's nest gift boxes from Vietnam. Compare drawer and compartment trays for sealed jars, then quote by jar size, count and filled weight.",
            'intro' => "VPN Packaging manufactures bird's nest gift boxes in Ho Chi Minh City, Vietnam for brands and distributors. Choose a sliding drawer for a guided opening or a compartmented tray to display sealed jars and bottles together.",
            'proof_points' => ['Inserts sized to sealed jars', 'Custom printed artwork', 'Loaded sample approval'],
            'cta_label' => "Request a Bird's Nest Box Quote",
        ],
        'custom-blue-bird-nest-drawer-gift-box' => [
            'title' => "Custom Bird's Nest Drawer Gift Box | Made in Vietnam",
            'description' => "Order a rigid bird's nest drawer gift box with a fitted jar tray from Vietnam. Send your jar dimensions, filled weight and quantity for a bulk quote.",
            'intro' => "VPN Packaging makes this rigid bird's nest drawer gift box in Vietnam. A sliding tray holds sealed jars inside an outer sleeve. Send a filled jar or its dimensions and weight so the tray, sleeve and pull tab can be checked together in a sample.",
            'file' => 'bird-nest-drawer.html',
            'reviewed_content' => 'bd68e40c9b3a8918a005683068dec5faded777944160cfb887eb4eef63812302',
        ],
        'custom-green-bird-nest-compartment-gift-box' => [
            'title' => "Custom Bird's Nest Box with Compartments | Vietnam",
            'description' => "Order bird's nest gift boxes from Vietnam with separate compartments for sealed jars or bottles. Send your layout and quantity for a bulk quote.",
            'intro' => "VPN Packaging makes compartmented bird's nest gift boxes in Vietnam for sealed jars or bottles. The open display can be laid out around the number and size of the containers, with space for a product card if needed. Approve the layout with the complete filled set before bulk production.",
            'file' => 'bird-nest-compartments.html',
            'reviewed_content' => '7b33547ac429e27f2f1d7a87eab4c14b820c0821c1d1b6e6523992dbc0802eb4',
        ],
        'corporate-gift-packaging' => [
            'heading' => 'Custom Corporate Gift Packaging',
            'guide' => 'packaging-buying-guide',
            'anchor' => 'corporate-gift-box-styles',
            'title' => 'Corporate Gift Packaging | Custom Boxes from Vietnam',
            'description' => 'Order custom corporate gift boxes from Vietnam. Compare rigid magnetic PR kits and corrugated gift mailers by contents, presentation and delivery plan.',
            'intro' => 'VPN Packaging makes custom corporate gift boxes in Vietnam for employee gifts, client programs and PR launches. Choose a rigid magnetic box for presentation or a corrugated mailer for a kit that will be sent to recipients. Share the contents, quantity by version and delivery schedule for a bulk quote.',
            'comparison' => 'Choose a corporate gift box by how the kit will be delivered',
            'formats' => [
                'custom-corporate-pr-kit-magnetic-box' => ['Magnetic PR kit box', 'For a launch or client gift where the order of presentation matters. Plan the insert, message card and lid clearance around the complete kit.'],
                'custom-corrugated-gift-set-mailer-box' => ['Corrugated gift set mailer', 'For gift sets sent to recipients. Plan item restraint, the finished packed weight and any outer shipping carton before approving the sample.'],
            ],
            'sample_heading' => 'Approve the gift set your recipients will open',
            'sample' => 'Use all the actual items in the sample, including the card and tissue. For employee or client programs with several versions, record which items go in each box and which parts of the artwork stay the same. A packed sample helps verify both the presentation and the packing steps.',
            'quote' => 'Send the item list, dimensions and packed weights, quantity by version, artwork, destination and date the gifts must arrive. Both examples list a minimum of 1,000 boxes. Confirm the quantity basis, sample fee and schedule in the quotation, including any split across designs or deliveries.',
        ],
        'perfume-packaging-boxes' => [
            'heading' => 'Custom Perfume Packaging Boxes',
            'hero_alt' => 'Espresso brown perfume box with copper lettering and an amber bottle in a fitted insert',
            'guide' => 'perfume-box-buying-guide',
            'anchor' => 'perfume-box-styles',
            'eyebrow' => 'Made in Vietnam · Packaging for fragrance brands',
            'title' => 'Perfume Box Manufacturer in Vietnam | VPN Packaging',
            'description' => 'Source custom perfume boxes from VPN in Ho Chi Minh City, Vietnam. Compare retail cartons, rigid gift boxes and fitted inserts. Request a quote by design.',
            'intro' => 'VPN Packaging manufactures custom perfume boxes in Ho Chi Minh City, Vietnam, for fragrance brands and private-label buyers.',
            'hero_facts' => [
                'Printing' => 'Custom printed boxes',
                'Bottle fit' => 'Fitted inserts',
                'Samples' => 'Approve your sample',
            ],
            'hero_caption' => 'Lift-off lid + fitted insert',
            'cta_label' => 'Request a Perfume Box Quote',
            'quote_path' => '/contact/#quote-request-form',
            'formats' => [
                'custom-folding-carton-perfume-box' => [
                    'Perfume folding carton',
                    'A printed retail carton for one bottle. It can ship flat for assembly on your packing line.',
                    'Load the filled bottle and check that the base stays closed when the carton is lifted.',
                ],
                'custom-perfume-box-with-insert' => [
                    'Rigid box with lift-off lid',
                    'A two-piece presentation box for a single bottle or a gift where the lid lifts clear of the tray.',
                    'Check cap clearance and enough space to grip and remove the bottle.',
                ],
                'custom-burgundy-magnetic-perfume-gift-box-velvet-insert' => [
                    'Magnetic perfume gift box',
                    'A hinged rigid box for fragrance launches or gift sets with a presentation tray.',
                    'Close the loaded box to check that the flap meets the front cleanly and stays shut.',
                ],
                'custom-perfume-gift-set-box-with-insert' => [
                    'Perfume discovery set box',
                    'A fitted tray for mini bottles, sample vials or mixed-size fragrances.',
                    'Map each cavity and check that the smallest item stays put and each bottle is easy to remove.',
                ],
            ],
            'faq_anchor' => 'perfume-buyer-faq',
            'buyer_questions' => [
                'Does this range include perfume bottles?' => 'This category covers custom paperboard and rigid outer boxes. Send a bottle drawing or a filled sample so we can review the box and the insert around it.',
                'Can one insert hold bottles of different sizes?' => 'Share the width, depth, filled weight and total height including the cap for each bottle. Check the smallest and largest bottles in the loaded sample. If a smaller bottle moves or a larger cap touches the lid, review a separate cavity or insert.',
                'What should I check on a printed perfume box sample?' => 'Approve the dieline and artwork revision, then check colour, small text and the barcode on the assembled sample. On a foil or textured finish, inspect details near edges or folds. Confirm the closure and insert with the filled bottles before bulk production.',
            ],
        ],
        'custom-corporate-pr-kit-magnetic-box' => [
            'title' => 'Custom Magnetic PR Kit Boxes | Made in Vietnam',
            'description' => 'Order custom magnetic PR kit boxes from Vietnam. Plan a fitted insert, message card and logo finish for a multi-item launch or corporate gift set.',
            'intro' => 'VPN Packaging makes rigid magnetic PR kit boxes in Vietnam for product launches and corporate gifts. The hinged lid presents the complete set, while a fitted insert assigns each item and the campaign card a position.',
            'file' => 'magnetic-pr-kit.html',
            'reviewed_content' => '355ddfc3b2aab82e9bf138945320bc3f64a6bde5fae6a4213cad18f1640ce63b',
        ],
        'custom-corrugated-gift-set-mailer-box' => [
            'title' => 'Custom Corrugated Gift Set Mailer Boxes | Vietnam',
            'description' => 'Order printed corrugated gift set mailer boxes from Vietnam. Share the contents, packed weight and destination to quote a fitted divider and bulk run.',
            'intro' => 'VPN Packaging makes corrugated gift set mailer boxes in Vietnam for corporate gifts and campaign kits sent to recipients. Size the mailer around the complete set and agree how the insert or divider will restrain each item during handling.',
            'file' => 'gift-set-mailer.html',
            'reviewed_content' => '3dcb190c2c435ca295633a9e30c4fd4cec323437ce9e9d02dfa9784ec8ff1cf6',
        ],
        'paper-tube-packaging' => [
            'heading' => 'Paper Tube Packaging',
            'guide' => 'packaging-buying-guide',
            'anchor' => 'paper-tube-styles',
            'title' => 'Custom Paper Tube Packaging from Vietnam | VPN',
            'description' => 'Order custom paper tube packaging from Vietnam. Compare printed cylinder boxes for retail gifts and packaged products, then share your size for a quote.',
            'intro' => 'Order custom paper tube packaging from VPN in Vietnam. Compare printed paper tubes and round paper packaging boxes for tea, coffee, candles and retail gifts. Choose the tube and lid around the finished product before approving the print.',
            'cta_label' => 'Request a Paper Tube Quote',
            'quote_path' => '/custom-packaging-boxes-manufacturer/?box_category=paper-tube-packaging#factory-quote',
            'quote_product' => 'Custom paper tube packaging',
            'comparison' => 'Choose a paper tube for your product',
            'formats' => [
                'custom-tea-paper-tube-packaging' => ['Paper tube for tea', 'Measure the sealed pouch or packet stack at its widest point. Check that the lid closes and the customer can remove the contents.', 'Custom tea paper tube packaging'],
                'custom-coffee-paper-tube-packaging' => ['Paper tube for coffee', 'Size the cylinder around the filled inner pack, including seams and a valve if present. Agree which way the artwork should face.', 'Custom coffee paper tube packaging'],
                'custom-candle-paper-tube-box' => ['Paper tube for candles', 'Measure the widest point of the jar and its total height with the lid on. Check the loaded sample for room to lift the jar out.', 'Custom candle paper tube box'],
                'custom-cylindrical-paper-tube-box' => ['Printed cylinder gift box', 'Check where the wrap seam meets the artwork. If the gift needs internal support, approve it with the packed item in place.', 'Custom printed cylindrical paper tube box'],
            ],
            'sample_heading' => 'Check inside diameter, usable height and lid fit',
            'sample' => 'Use the widest part of the finished item to specify the inside diameter. Measure usable height with the lid seated, then check lid overlap and how the item slides in and lifts out. For food, tell us whether it is already sealed or would touch the tube. Confirm the inner pack or liner for the intended use and agree any barrier requirements before approving the sample.',
            'quote' => 'Send the inside diameter and usable height if known, finished product dimensions and filled weight, preferred lid, artwork or print finish, quantity by size and design, and delivery destination. The general minimum starts at 1,000 pieces. Confirm the minimum for each size and print version in the quote.',
        ],
        'food-paper-boxes' => [
            'heading' => 'Custom Paper Food Packaging Boxes',
            'guide' => 'packaging-buying-guide',
            'anchor' => 'kraft-food-packaging-boxes',
            'title' => 'Custom Paper Food Packaging Boxes from Vietnam | VPN',
            'description' => 'Order custom paper food boxes from Vietnam for bakery, takeaway and retail. Compare kraft box styles and request a quote by size, artwork and quantity.',
            'intro' => 'VPN makes custom paper food packaging boxes in Vietnam for bakery, takeaway and retail orders. Compare kraft clamshells, sandwich wedges and window boxes by the food size, the way it will be packed and how customers will carry it.',
            'cta_label' => 'Request a Food Box Quote',
            'quote_path' => '/custom-packaging-boxes-manufacturer/?box_category=food-paper-boxes#factory-quote',
            'quote_product' => 'Custom paper food packaging boxes',
            'comparison' => 'Custom Kraft Food Packaging Boxes',
            'formats' => [
                'custom-kraft-burger-clamshell-boxes' => ['Kraft burger clamshell', 'Check the bun diameter, topping height and lid clearance with the filled burger. Specify any liner and how the box will be carried.', 'Custom kraft burger clamshell box'],
                'custom-kraft-sandwich-wedge-boxes-with-window' => ['Kraft sandwich wedge', 'Measure the thickest filled sandwich and check the closure. Decide which face should show through the window.', 'Custom kraft sandwich wedge box with window'],
                'custom-kraft-bakery-box-with-window' => ['Kraft bakery window box', 'Measure the base and the highest decoration. Check how staff load the box and how the closed box fits inside a carry bag.', 'Custom kraft bakery box with window'],
            ],
            'sample_heading' => 'Approve the sample with the food and its liner',
            'sample' => 'Tell us whether the box will touch the food or hold a wrapped product. Share any liner and the packing, holding and delivery conditions so the material can be reviewed for that setup. Load the sample and check that the lid, window and closure work as intended.',
            'quote' => 'Send the food dimensions, use and contact conditions, the quantity by size or artwork, and the delivery destination. Include a liner or window specification if your team already has one.',
            'related_category' => ['/products/custom-bakery-bread-paper-bags/', 'Custom bakery and bread paper bags'],
        ],
        'cosmetic-paper-boxes' => [
            'heading' => 'Custom Cosmetic Packaging Boxes',
            'hero_alt' => 'Blue cosmetic drawer box with a ribbon pull, fitted insert and floral sleeve',
            'guide' => 'packaging-buying-guide',
            'anchor' => 'cosmetic-box-styles',
            'eyebrow' => 'Made in Vietnam · Packaging for beauty brands',
            'title' => 'Custom Cosmetic Box Manufacturer in Vietnam | VPN',
            'description' => 'VPN makes cosmetic boxes in Vietnam. Compare retail cartons, drawer boxes and rigid skincare gift sets, then request a bulk quote by size and design.',
            'intro' => 'VPN Packaging manufactures custom cosmetic boxes in Ho Chi Minh City, Vietnam for beauty brands and private-label buyers. Choose a printed carton for individual products, a sliding drawer to reveal a kit or a rigid box with an insert for a skincare set.',
            'proof_points' => ['Custom sizes and printing', 'Inserts designed around the products', 'Sample approval before production'],
            'cta_label' => 'Request a Cosmetic Box Quote',
            'comparison' => 'Choose a cosmetic box for retail or a gift set',
            'formats' => [
                'custom-lip-balm-packaging-box' => ['Lip balm retail carton', 'For a single tube or coordinated multipack. Check the cap profile and tube movement, and reserve space for the variant name and barcode.'],
                'custom-cosmetic-drawer-box-with-insert' => ['Cosmetic drawer box with insert', 'For an assortment opened by sliding a tray. Check finger clearance around each item and slide the loaded tray through the sleeve in the sample.'],
                'custom-skincare-magnetic-closure-box' => ['Magnetic skincare gift box', 'For a presentation set with several jars, tubes or bottles. Confirm the insert layout and clearance under the lid, especially above pumps and caps.'],
            ],
            'sample_heading' => 'Approve the carton or insert with the filled containers',
            'sample' => 'Measure the widest point and total height of each sealed container and include its filled weight. For a set, mark which labels should face up. Test the sample with every item in place and check that the artwork, barcode and finish are clear on the assembled box.',
            'quote' => 'Send your container drawings or samples, quantity per size and artwork version, print and finish requirements, and delivery destination. Confirm the minimum order and sample schedule for each format in the quote.',
        ],
        'custom-folding-carton-perfume-box' => [
            'title' => 'Custom Perfume Folding Carton Boxes | Made in Vietnam',
            'description' => 'Order printed perfume folding cartons from Vietnam. Quote the bottle fit, bottom closure, paperboard insert and quantity for a bulk retail run.',
            'intro' => 'VPN Packaging makes custom perfume folding cartons in Vietnam for individual retail fragrance bottles. The carton and any paperboard support are sized around the filled bottle, its cap and the way staff will load and close the pack.',
            'file' => 'perfume-folding-carton.html',
            'reviewed_content' => 'fecbc57c9308019e4abf6227d9b6550bc81be057aafaab596d10f627d5f95173',
        ],
        'custom-perfume-gift-set-box-with-insert' => [
            'title' => 'Custom Perfume Gift Set Boxes With Inserts | Vietnam',
            'description' => 'Order rigid perfume gift set boxes from Vietnam. Send each bottle size, filled weight and the display layout to quote a fitted tray and hinged box.',
            'intro' => 'VPN Packaging makes rigid perfume gift set boxes in Vietnam with a hinged lid and fitted tray for mini bottles or mixed-size fragrance sets. Lay out the full set so each bottle is held in its assigned orientation and can be lifted out by hand.',
            'file' => 'perfume-gift-set.html',
            'minimum_order_note' => $discovery_set_minimum,
            'reviewed_content' => '74f96a604ea8b38e9f58793b0d46043327c1ca7a0b88c2b1cc1844bfd47a8cea',
        ],
    ];
}

function vpn_packaging_current_buying_page(): array {
    $object = get_queried_object();
    if ($object instanceof WP_Post && is_singular('product') && $object->post_status === 'publish') {
        $page = vpn_packaging_buying_pages()[$object->post_name] ?? [];
        return isset($page['file']) ? $page : [];
    }
    if ($object instanceof WP_Term && is_tax('product_cat') && !is_paged() && (int) get_query_var('page') < 2) {
        $page = vpn_packaging_buying_pages()[$object->slug] ?? [];
        return isset($page['guide']) ? $page : [];
    }
    return [];
}

function vpn_packaging_buying_title($title) {
    return vpn_packaging_current_buying_page()['title'] ?? $title;
}
add_filter('rank_math/frontend/title', 'vpn_packaging_buying_title', 80);
add_filter('pre_get_document_title', 'vpn_packaging_buying_title', 80);

function vpn_packaging_buying_description($description) {
    if (is_tax('product_cat', 'perfume-packaging-boxes') && (is_paged() || (int) get_query_var('page') > 1)) {
        return 'Browse more perfume boxes made in Vietnam, from printed retail cartons to rigid gift sets. Compare designs and request a quote for your bottle size and quantity.';
    }

    return vpn_packaging_current_buying_page()['description'] ?? $description;
}
add_filter('rank_math/frontend/description', 'vpn_packaging_buying_description', 80);

add_action('wp_enqueue_scripts', static function () {
    if (!is_tax('product_cat', 'perfume-packaging-boxes')) {
        return;
    }

    $stylesheet = '/assets/css/perfume-box-category.css';
    $drawer_ui = '/assets/css/drawer-boxes-ui-20261014.css';
    $file = get_template_directory() . $stylesheet;
    if (is_readable($file)) {
        wp_enqueue_style('vpn-drawer-ui', get_template_directory_uri() . $drawer_ui,
            array('product-archive-fix-style'), (string) filemtime(get_template_directory() . $drawer_ui));
        wp_enqueue_style('vpn-perfume-box-category', get_template_directory_uri() . $stylesheet,
            array('vpn-drawer-ui'), (string) filemtime($file));
    }
}, 30);

add_action('template_redirect', static function () {
    if (!is_tax('product_cat', 'perfume-packaging-boxes')
        && (!is_tax('product_cat', ['cosmetic-paper-boxes', 'bird-nest-packaging-boxes', 'paper-tube-packaging', 'food-paper-boxes'])
            || !vpn_packaging_current_buying_page())) {
        return;
    }

    add_filter('rank_math/opengraph/facebook/og_title', 'vpn_packaging_buying_title', 80);
    add_filter('rank_math/opengraph/twitter/twitter_title', 'vpn_packaging_buying_title', 80);
    add_filter('rank_math/opengraph/facebook/og_description', 'vpn_packaging_buying_description', 80);
    add_filter('rank_math/opengraph/twitter/twitter_description', 'vpn_packaging_buying_description', 80);
}, 80);

add_filter('woocommerce_short_description', static function (string $excerpt): string {
    $page = vpn_packaging_current_buying_page();
    if (empty($page['file']) || get_the_ID() !== get_queried_object_id()) { return $excerpt; }
    return '<p>' . esc_html($page['intro']) . '</p>';
}, 9);

add_filter('custom_box_product_specifications', static function (array $specs, int $product_id): array {
    $page = vpn_packaging_current_buying_page();
    if (!isset($page['minimum_order_note']) || $product_id !== get_queried_object_id()) {
        return $specs;
    }
    foreach ($specs as $index => $row) {
        if ('Minimum Order Quantity (MOQ)' === ($row['label'] ?? '') && 'Based on project requirements' === ($row['value'] ?? '')) {
            $specs[$index]['value'] = $page['minimum_order_note'];
            break;
        }
    }
    return $specs;
}, 10, 2);

add_filter('the_content', static function (string $content): string {
    $page = vpn_packaging_current_buying_page();
    if (empty($page['file']) || !is_main_query() || !in_the_loop() || get_the_ID() !== get_queried_object_id()) {
        return $content;
    }
    $path = __DIR__ . '/vpn-packaging-buying-guides/' . $page['file'];
    if (!is_readable($path)) { return $content; }
    $html = file_get_contents($path);
    if (!$html) { return $content; }
    $home = untrailingslashit(home_url('/'));
    $html = strtr($html, [
        '{{HOME}}' => esc_url($home),
        '{{MINIMUM_ORDER_NOTE}}' => esc_html($page['minimum_order_note'] ?? ''),
    ]);

    // Replace the reviewed text only. A newer description or embedded media remains visible.
    $normalized = str_replace([$home, 'http://localhost/hopgiayvpn', 'https://hopgiayvpn.com', 'http://hopgiayvpn.com'], '{{HOME}}', $content);
    if (hash('sha256', trim(preg_replace('/\s+/', ' ', $normalized))) === $page['reviewed_content']) {
        return $html;
    }
    if (isset($page['minimum_order_note'])) {
        $content = str_replace(' Minimum order: 1,000 units.', '', $content);
    }
    return $html . "\n\n" . $content;
}, 8);

add_filter('rank_math/json_ld', static function (array $entities): array {
    $page = vpn_packaging_current_buying_page();
    if (is_tax('product_cat', 'perfume-packaging-boxes') && isset($entities['WebPage']['name'])) {
        $name = $page['heading'] ?? 'Custom Perfume Boxes and Inserts';
        $page_number = max((int) get_query_var('paged'), (int) get_query_var('page'));
        $entities['WebPage']['name'] = $page_number > 1 ? sprintf('%s - Page %d', $name, $page_number) : $name;
    }
    if (empty($page['file'])) { return $entities; }
    foreach ($entities as &$entity) {
        if (is_array($entity) && array_intersect(['Product', 'WooCommerceProduct'], (array) ($entity['@type'] ?? []))) {
            $entity['description'] = $page['intro'];
            $entity['countryOfOrigin'] = ['@type' => 'Country', 'name' => 'Vietnam'];
        }
    }
    unset($entity);
    return $entities;
}, 210);
