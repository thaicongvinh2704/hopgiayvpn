<?php
/** Supplier intent on the existing manufacturer page; owner-confirmed order policies. */
defined('ABSPATH') || exit;
add_filter('body_class',static function($classes){
    if(function_exists('custom_box_is_packaging_money_page')&&custom_box_is_packaging_money_page()){$classes[]='vpn-supplier-context';}
    return $classes;
});

function vpn_packaging_supplier_comparison(): array {
    return array(
        array('Product fit', 'Share the packed product dimensions, weight and number of items.', 'Internal size, loading clearance, tray movement and access to each item.'),
        array('Material and construction', 'Confirm the paperboard, wrap, insert and preferred box structure.', 'A sample specification that identifies the agreed construction and materials.'),
        array('Quotation scope', 'Ask which printing, finishing, tooling, sample, packing and freight charges are included.', 'A written quote with quantities and inclusions stated separately.'),
        array('Sample approval', 'Review fit, assembly, opening, artwork placement and the selected finish.', 'An approved sample and artwork reference for bulk production.'),
        array('Production and QC', 'Agree the order schedule and the quality checks at each stage.', 'Project-specific checks for dimensions, print, finishing, assembly and packing.'),
        array('Delivery and reorders', 'Provide the receiving country, target date and packing requirements.', 'Separate production and transit schedules; confirm specifications again when reordering.'),
    );
}
function vpn_packaging_supplier_faqs(): array {
    return array(
        array('What is the MOQ for custom packaging?', 'The general starting MOQ is 1,000 units. Confirm the minimum for your box structure, dimensions, print and finish. Share the quantities for each size and artwork version so we can review the order mix.'),
        array('How much do custom boxes cost?', 'Price depends on the box size, board, structure, printing, finish, inserts and quantity. Send your specifications for a quote and ask for the unit price, tooling, sample, outer packing and freight as separate lines where applicable.'),
        array('How long do samples and production take?', 'A custom sample takes 7–15 days depending on the design. Bulk production takes 7–45 days after sample approval, depending on the order. Confirm freight transit separately.'),
        array('Can VPN quote delivery to the US?', 'Yes. Share the receiving ZIP code, target arrival date and any carton or pallet requirements. Confirm the packing method, freight scope and transit estimate in the quotation.'),
        array('Can I approve a sample before ordering in bulk?', 'Yes. Use your actual product to review fit, closure and insert support. Check the artwork and finish on the specified material before approving the sample for production.'),
        array('Can I split the order across SKUs or designs?', 'Send each size, artwork version and quantity on its own line. We can review which versions may share tooling and confirm minimums for the proposed order mix.'),
        array('What if I have not chosen a box style yet?', 'Share the product dimensions, filled weight and how it will be sold, packed or shipped. A folding carton is a starting point for retail, a rigid box for gift presentation and a corrugated mailer for parcel shipping.'),
        array('How much does a custom sample cost?', 'Sample fees depend on the design. Orders over 5,000 units qualify for a refund of 50% of the sample fee. Confirm the amount and schedule for your sample in the quote.'),
        array('How does VPN check quality and pack the order?', 'Quality is checked at each production stage against the agreed specification. Agree the checks that apply to your pack, such as print, dimensions, closure or insert fit, and confirm the use of cartons or shrink-wrapped bundles.'),
        array('Where does VPN manufacture custom packaging?', 'VPN Paper Box manufactures custom paper packaging in Ho Chi Minh City, Vietnam. Our workshop gallery shows the equipment and workstations used for cutting, printing and box finishing.'),
    );
}
function vpn_packaging_supplier_factory_image(string $key): array {
    static $catalog;
    if(null===$catalog){$catalog=json_decode((string)file_get_contents(__DIR__.'/packaging-supplier-factory-20261015.json'),true)?:array();}
    if(empty($catalog[$key])){return array();}
    $image=$catalog[$key];$relative='/assets/images/supplier-factory-20261015/'.basename($image['file']);
    if(!is_readable(get_template_directory().$relative)){return array();}
    $image['url']=get_template_directory_uri().$relative;
    $image['html']=sprintf('<img class="vpn-factory-gallery__image" src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">',esc_url($image['url']),esc_attr($image['alt']),(int)$image['width'],(int)$image['height']);
    return $image;
}
function vpn_packaging_supplier_factory_gallery(): void {
    $images = array();
    foreach (array('workshop', 'entrance', 'printing', 'cutting', 'die-cutting', 'laminating', 'finishing', 'storage') as $key) {
        $image = vpn_packaging_supplier_factory_image($key);
        if ($image) {
            $images[] = $image;
        }
    }
    $context = array(
        'title' => 'Inside the VPN Packaging Workshop in Ho Chi Minh City',
        'description' => 'See the production floor, offset press, cutting and laminating equipment, finishing workstations and carton storage.',
    );
    get_template_part('template-parts/packaging-supplier-factory',null,array('context'=>$context,'images'=>$images));
}
add_action('wp_enqueue_scripts', static function () {
    if (!function_exists('custom_box_is_packaging_money_page') || !custom_box_is_packaging_money_page()) { return; }
    $file='/assets/css/packaging-suppliers-20261015.css';
    wp_enqueue_style('vpn-packaging-suppliers',get_template_directory_uri().$file,array('main-style'),filemtime(get_template_directory().$file));
}, 35);
add_filter('rank_math/json_ld', static function ($data) {
    if (!function_exists('custom_box_is_packaging_money_page') || !custom_box_is_packaging_money_page() || !is_array($data)) { return $data; }
    $organization=custom_box_get_business_schema();
    // One stable business entity, with details visible on this page; no invented ratings or commercial offer.
    unset($organization['priceRange']);
    foreach($data as $key=>$node){
        $types=is_array($node)?(array)($node['@type']??array()):array();
        if(array_intersect($types,array('Organization','LocalBusiness','FAQPage'))){unset($data[$key]);continue;}
        if(in_array('WebPage',$types,true)){
            $data[$key]['about']=array('@id'=>home_url('/#organization'));
            $data[$key]['publisher']=array('@id'=>home_url('/#organization'));
            $data[$key]['dateModified']='2026-12-07';
        }
    }
    $data['vpn-packaging-supplier']=$organization;
    return $data;
},90);
