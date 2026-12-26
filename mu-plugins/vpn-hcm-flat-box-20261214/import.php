<?php
namespace VPN\HcmFoldFlat;
defined('ABSPATH') || exit;

function store_frame(string $key, string $alt, int $parent): int {
    $file = 'hcm-collapsible-rigid-box-'.$key.'.webp';
    $source = __DIR__.'/'.$file;
    $sha = hash_file('sha256', $source);
    $found = get_posts(['post_type'=>'attachment','post_status'=>'inherit','post_parent'=>$parent,
        'meta_key'=>'_vpn_hcm_frame','meta_value'=>$sha,'fields'=>'ids','numberposts'=>1]);
    if ($found) {
        $id = (int)$found[0];
        $path = get_attached_file($id);
        if (!$path || !is_readable($path) || hash_file('sha256',$path)!==$sha)
            throw new \RuntimeException('Check existing media for '.$key);
    } else {
        $upload = wp_upload_bits($file, null, file_get_contents($source));
        if (!empty($upload['error'])) throw new \RuntimeException($upload['error']);
        $id = wp_insert_attachment([
            'post_title'=>'Ho Chi Minh City gift box – '.str_replace('-', ' ', $key),
            'post_mime_type'=>'image/webp','post_status'=>'inherit','post_parent'=>$parent,
            'meta_input'=>['_vpn_hcm_frame'=>$sha,'_wp_attachment_image_alt'=>$alt]
        ],$upload['file'],$parent,true);
        if (is_wp_error($id)) throw new \RuntimeException($id->get_error_message());
        $path = $upload['file'];
    }
    if (!wp_get_attachment_metadata($id)) wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id,$path));
    if (!wp_attachment_is_image($id) || !wp_get_attachment_metadata($id) || !wp_get_attachment_image_url($id,'full')) {
        throw new \RuntimeException('Check image metadata for '.$key);
    }
    return (int)$id;
}

function store_demo(int $parent): string {
    // WordPress hosts may block direct requests into the plugin directory.
    $file='hcm-collapsible-rigid-box-demo.mp4';
    $source=__DIR__.'/'.$file;
    $sha=hash_file('sha256',$source);
    $found=get_posts(['post_type'=>'attachment','post_status'=>'inherit','post_parent'=>$parent,
        'meta_key'=>'_vpn_hcm_demo','meta_value'=>$sha,'fields'=>'ids','numberposts'=>1]);
    if ($found) {
        $id=(int)$found[0];
    } else {
        $upload=wp_upload_bits($file,null,file_get_contents($source));
        if (!empty($upload['error'])) throw new \RuntimeException($upload['error']);
        $id=wp_insert_attachment([
            'post_title'=>'Ho Chi Minh City collapsible gift box assembly',
            'post_mime_type'=>'video/mp4','post_status'=>'inherit','post_parent'=>$parent,
            'meta_input'=>['_vpn_hcm_demo'=>$sha]
        ],$upload['file'],$parent,true);
        if (is_wp_error($id)) throw new \RuntimeException($id->get_error_message());
    }
    $path=get_attached_file($id);
    $url=wp_get_attachment_url($id);
    if (!$url || !is_readable($path) || hash_file('sha256',$path)!==$sha || get_post_mime_type($id)!=='video/mp4') {
        throw new \RuntimeException('Check the gift box video in the Media Library.');
    }
    if (!wp_get_attachment_metadata($id)) {
        require_once ABSPATH.'wp-admin/includes/media.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$path));
    }
    return $url;
}

function figure(string $url,string $alt,string $caption,int $width,int $height): string {
    return sprintf('<figure><img src="%s" width="%d" height="%d" alt="%s" loading="lazy" decoding="async"><figcaption>%s</figcaption></figure>',
        esc_url($url),$width,$height,esc_attr($alt),esc_html($caption));
}

function create_box(): int {
    global $wpdb;
    if (!class_exists('WC_Product_Simple')) throw new \RuntimeException('WooCommerce unavailable.');
    $term = get_term_by('slug', 'rigid-boxes', 'product_cat');
    if (!$term || is_wp_error(get_term_link($term))) throw new \RuntimeException('Rigid Boxes category missing.');
    $sku = 'VPN-HCM-FLAT-01';
    $rows = $wpdb->get_results($wpdb->prepare("SELECT ID,post_status,post_name FROM {$wpdb->posts} WHERE post_type='product' AND (post_name=%s OR post_title=%s OR post_name=%s)",SLUG,TITLE,SLUG.'__trashed'));
    if ($wpdb->last_error || count($rows)>1) throw new \RuntimeException('Check existing product matches.');
    $id = (int)($rows[0]->ID ?? 0);
    if ($id && (get_post_meta($id,'_vpn_hcm_box_release',true)!==RELEASE || $rows[0]->post_name!==SLUG)) {
        throw new \RuntimeException('A product with this slug or name already exists. Left unchanged.');
    }
    if ($id && $rows[0]->post_status==='publish') return $id;
    if ($id && ($rows[0]->post_status!=='draft' || get_post_field('post_content',$id,'raw')!=='')) {
        throw new \RuntimeException('Existing product has edits. Left unchanged.');
    }
    $owner = (int)wc_get_product_id_by_sku($sku);
    if ($owner && $owner!==$id) throw new \RuntimeException('SKU already in use.');
    $alts = [
        'closed'=>'Blue rigid gift box with a gold border and the Ho Chi Minh City skyline on the lid',
        'flat'=>'Open flat box with two blue side panels and four triangular corners with release liners',
        'corners'=>'Hands raising both sides of the foldable rigid box along the diagonal corner folds',
        'assembled'=>'Assembled blue box with a white base, upright walls and an attached lid',
        'front-flap'=>'Open front flap with the VPN logo below the city illustration',
        'inside'=>'View inside the blue gift box as the front wall folds out',
    ];
    foreach ($alts as $key=>$alt) {
        $src=__DIR__.'/hcm-collapsible-rigid-box-'.$key.'.webp';
        if (!is_readable($src) || wp_get_image_mime($src)!=='image/webp') throw new \RuntimeException('Missing photo '.$key);
    }
    $demo='hcm-collapsible-rigid-box-demo.mp4';
    if (!is_readable(__DIR__.'/'.$demo) || filesize(__DIR__.'/'.$demo)<10000) throw new \RuntimeException('Missing assembly demonstration.');
    $work=[];
    foreach (['offset-printing','box-finishing'] as $stage) {
        $path='/assets/images/factory-20261009/vpn-factory-'.$stage.'-20261009.webp';
        if (!is_readable(get_template_directory().$path)) throw new \RuntimeException('Workshop image missing.');
        $work[$stage]=get_template_directory_uri().$path;
    }
    require_once ABSPATH.'wp-admin/includes/image.php';
    if (!$id) {
        $draft = new \WC_Product_Simple();
        $draft->set_name(TITLE);
        $draft->set_slug(SLUG);
        $draft->set_sku($sku);
        $draft->set_status('draft');
        $draft->set_category_ids([(int)$term->term_id]);
        $draft->update_meta_data('_vpn_hcm_box_release',RELEASE);
        $id = $draft->save();
        if (!$id) throw new \RuntimeException('Draft creation failed.');
    }
    $media=[];
    foreach($alts as $key=>$alt) $media[$key]=store_frame($key,$alt,$id);
    $video=esc_url(store_demo($id));
    $poster=esc_url(wp_get_attachment_image_url($media['flat'],'full'));
    $flat=figure($poster,$alts['flat'],'Flat sample with all four corner liners still in place.',720,1080);
    $up=figure(wp_get_attachment_image_url($media['assembled'],'full'),$alts['assembled'],'Raised side walls define the usable space for your gift set.',720,780);
    $press=figure($work['offset-printing'],'Offset printing equipment at the VPN packaging workshop','Offset printing equipment at VPN.',1280,960);
    $finish=figure($work['box-finishing'],'Workers handling red gift boxes at the VPN finishing stations','A separate gift box order at the finishing benches.',1280,720);
    $category=esc_url(get_term_link($term));
    $guide=esc_url(home_url('/collapsible-rigid-boxes/'));
    $factory=esc_url(home_url('/custom-packaging-boxes-manufacturer/'));
    $body=<<<HTML
<h2>From a flat pack to a Ho Chi Minh City gift box</h2>
<p>On the closed box, the skyline runs across the lid and a gold border frames the riverfront. Open it and unfold the side walls to see two smaller illustrations on the side panels. The lid, base and sides stay together as one piece.</p>
<div class="vpn-hcm-demo" id="hcm-assembly">
<figure><video controls playsinline preload="none" poster="{$poster}" width="540" height="960" aria-label="Ho Chi Minh City gift box opening, flattening and assembly" src="{$video}"><a href="{$video}">Watch the assembly video</a></video></figure>
<div>
<h3>Watch the sample open and fold flat</h3>
<p><strong>0–4 seconds.</strong> The front flap opens and the lid lifts away from the white interior.</p>
<p><strong>4–8 seconds.</strong> The side walls fold outward. You can see the triangular corner panels and the protective liners while the box lies flat.</p>
<p><strong>8–15 seconds.</strong> The sides rise together, the front wall comes into place and the lid closes over the assembled box.</p>
<p>The liners remain on during this demonstration. If you select adhesive corners, test the final bond on a separate sample before you approve the packing method.</p>
</div>
</div>
<h2>What to measure before you order</h2>
<p>For a souvenir set, corporate gift or retail kit, lay out the actual items in their packing order. Measure the overall length, width and height, including caps, sleeves and protective wrapping. Tell us which side should face the customer when the lid opens.</p>
<div class="vpn-hcm-photos vpn-hcm-fit">
{$flat}
{$up}
</div>
<p>The blue sample shows an empty base. If you need an insert, send the size and weight of each item. We can then check the clearance around the corner folds, how easily the customer can lift out each item and whether the lid sits level over the tallest piece.</p>
<h2>Custom artwork for the lid, sides and front flap</h2>
<p>Use the main panel for a destination illustration, a seasonal design or a brand mark. The smaller side panels can carry a second motif. On this sample, the VPN logo appears on the front flap as you lift the lid. For your order, send the artwork for each visible face and mark any areas where you want a metallic finish.</p>
<p>Check the printed proof with the box standing upright. A border that looks even on a flat layout can sit too close to an edge after wrapping. Check the alignment of the border, the lettering at the fold and the direction of the side illustrations.</p>
<h2>Should you receive the boxes flat or assembled?</h2>
<p>Flat packing leaves the final setup step to your team. Ask for the proposed count, dimensions and gross weight of each shipping carton. Include any cartons needed for inserts. Time a short packing run with your own staff before comparing the freight and labor costs.</p>
<p>Our <a href="{$guide}">guide to collapsible rigid boxes</a> explains the comparison. You can also browse <a href="{$category}">other rigid box styles</a> if your packing line needs boxes that arrive ready to fill.</p>
<h2>Printing and finishing at our Vietnam workshop</h2>
<div class="vpn-hcm-photos">
{$press}
{$finish}
</div>
<p>These workshop views show our printing and finishing areas. For a new design, ask to review a physical sample with your artwork, the chosen board and the corner construction. See how we move from <a href="{$factory}">structural design to packaging production</a>.</p>
<h2>Request a quote for your foldable rigid box</h2>
<p>Send the packed product dimensions, quantity per design, insert requirements and delivery city or postal code. If you have a launch date, include it so we can review sampling and production timing. We will confirm the board thickness, closure, finish, carton packing and lead time for your order.</p>
<p><a href="#quote">Request a quote for this box</a></p>
HTML;
    $fields=[
        'Box type'=>'Collapsible rigid gift box with an attached lid and front flap',
        'Sample design'=>'Ho Chi Minh City skyline, blue exterior and white interior',
        'Corner construction'=>'Four folding corner panels with release liners on the sample',
        'Inside size'=>'Made to fit your product',
        'Materials'=>'Wrapped rigid board, with board thickness and wrap selected at sampling',
        'Insert'=>'Open base as shown. Send item dimensions for a fitted insert.',
        'Artwork'=>'Custom lid, side panels and front flap',
        'Minimum order'=>'1,000 boxes',
        'Place of origin'=>'Ho Chi Minh City, Vietnam',
    ];
    $specs=[];
    foreach ($fields as $label=>$value) $specs[]=compact('label','value');
    $box=new \WC_Product_Simple($id);
    $box->set_image_id($media['closed']);
    $box->set_gallery_image_ids(array_slice(array_values($media),1));
    $box->set_short_description('We make this collapsible rigid gift box in Vietnam. See how the Ho Chi Minh City sample folds flat for shipping, then stands upright for packing. <a href="#hcm-assembly">Watch the 15-second demo</a>.');
    $box->set_description($body);
    $box->set_catalog_visibility('visible');
    $meta=[
        'rank_math_title'=>'Custom Collapsible Rigid Gift Box Made in Vietnam | VPN',
        'rank_math_description'=>'See our Ho Chi Minh City gift box fold flat and take shape in a short video. Request a quote for custom rigid boxes made in Vietnam with your artwork.',
        'rank_math_focus_keyword'=>'custom collapsible rigid gift box',
        'rank_math_primary_product_cat'=>(int)$term->term_id,
        '_custom_box_product_specs'=>$specs,
        '_custom_box_product_hero_bullets'=>['Flat shipping format with four folding corners','Illustrated lid and matching side panels','Custom artwork, dimensions and insert options'],
        '_custom_box_hide_auto_description_heading'=>1,
    ];
    foreach ($meta as $key=>$v) $box->update_meta_data($key,$v);
    $box->save();
    $verify=new \WC_Product_Simple($id);
    if ($verify->get_status()!=='draft' || $verify->get_slug()!==SLUG || $verify->get_image_id()!=$media['closed']
        || count($verify->get_gallery_image_ids())!==5 || !has_term((int)$term->term_id,'product_cat',$id)
        || !str_contains($verify->get_description(), $video) || get_post_meta($id,'rank_math_title',true)!==$meta['rank_math_title']) {
        throw new \RuntimeException('Check the draft. Media, category or metadata validation failed.');
    }
    $verify->set_status('publish');
    $verify->save();
    if (get_post_status($id)!=='publish') throw new \RuntimeException('Product was not published.');
    return $id;
}
