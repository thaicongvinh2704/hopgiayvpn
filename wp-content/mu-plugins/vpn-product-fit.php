<?php
/**
 * Plugin Name: VPN Product Fit Guides
 * Description: Product-specific fit, ordering and sampling guidance for ten published packaging designs.
 */
namespace VPN\ProductFit;
defined('ABSPATH') || exit;

function product_url($path) {
    return home_url('/'.$path);
}

function rich($s,$p,$all) {
    return preg_replace_callback('~(\[|\{)(\d+)\|([^\]}]+)[\]}]~',static function($m) use ($p,$all) {
        $url=$m[1]==='{' ? product_url($all[$m[2]]['path']) : home_url('/'.$p['links'][$m[2]]);
        return '<a href="'.esc_url($url).'">'.esc_html($m[3]).'</a>';
    },esc_html($s));
}

function guide($old,$n,$p,$all,$images) {
    $proof='<h2>'.esc_html($p['proof']).'</h2><p>'.rich($p['copy'],$p,$all).'</p><p>'.rich($p['check'],$p,$all).'</p>';
    if ($n===47 || $n===49) {
        $target=$n===47?'Approving the burgundy wrap':'Should you receive the boxes';
        if(str_contains($old,esc_html($p['proof'])))return $old;
        $at=strpos($old,$target);
        $at=$at===false ? false : strrpos(substr($old,0,$at),'<h2');
        return $at===false ? $old.$proof : substr_replace($old,$proof,$at,0);
    }
    ob_start(); ?>
    <div class="vpn-buy">
    <h2><?=esc_html($p['heading'])?></h2>
    <?php foreach($p['paras'] as $s): ?><p><?=esc_html($s)?></p><?php endforeach; ?>
    <div class="vpn-views">
    <?php foreach($p['pics'] as [$pos,$caption]): if(empty($images[$pos])) continue; ?>
    <figure><?=wp_get_attachment_image($images[$pos],'large',false,['loading'=>'lazy','decoding'=>'async','sizes'=>'(max-width: 680px) 90vw, 420px'])?>
    <figcaption><?=esc_html($caption)?></figcaption></figure>
    <?php endforeach; ?></div>
    <?php if($n===46): ?>
    <aside class="vpn-fit-diagram" aria-label="Jar fit guide">
    <div><div class="vpn-plan" aria-hidden="true"></div><strong>Top view · Collar opening</strong>
    <p>Measure the body at the height where it meets the cutout. Check the wider lid separately.</p></div>
    <div><div class="vpn-section" aria-hidden="true"></div><strong>Side view · Usable depth</strong>
    <p>Measure from the tray floor to the highest point on the closed lid. Leave room under the sleeve.</p></div>
    <small>Illustration of an optional paper collar. Dimensions and clearances depend on the sample.</small>
    </aside>
    <?php endif; ?>
    <?php if(in_array($n,[48,50],true)): ?><p><em>These AI design views illustrate the proposed layout. Confirm the board, print and fit on a physical sample.</em></p><?php endif; ?>
    <?=$proof?>
    <p><?=rich($p['choice'],$p,$all)?></p>
    <h2><?=esc_html([48=>'Plan the Christmas packing date',50=>'Order by design and filling date',51=>'Price the bag for each event',13=>'Compare mailer costs by size',33=>'Specify the tray and liners',44=>'Price the bottle support and drawer',45=>'Quote by wallet style and color',46=>'Compare the tray with and without a collar'][$n])?></h2>
    <p><?=esc_html($p['rfq'])?></p>
    <p><a href="#quote">Request a quote for this <?= $n===51 ? 'bag' : 'box' ?></a></p>
    </div>
    <?php return ob_get_clean();
}

function category_links($ids,$all) {
    echo '<aside id="vpn-fit-links" class="container" style="scroll-margin-top:110px;margin:24px auto"><div style="border-left:4px solid #13796e;background:#eef6f6;padding:18px 24px;color:#183d4c">';
    foreach(array_slice($ids,1) as $n) {
        $p=$all[$n];
        echo '<p style="font-size:17px;line-height:1.65;margin:6px 0">'.esc_html($p['lead']).' <a data-vpn-match="'.$n.'" style="color:#075f60;text-decoration:underline;font-weight:600" href="'.esc_url(product_url($p['path'])).'">'.esc_html($p['anchor']).'</a>.</p>';
    }
    echo '</div></aside>';
}

add_action('template_redirect',static function(){
    if (is_admin() || is_feed() || is_embed() || is_preview() || is_404() || is_paged()
        || !(is_tax('product_cat') || is_singular(['post','product']))) return;
    $file=__DIR__.'/vpn-product-fit/catalog.php';
    if (!is_readable($file)) return;
    [$all,$cats]=require $file;
    $live=in_array(wp_parse_url(home_url(),PHP_URL_HOST),['hopgiayvpn.com','www.hopgiayvpn.com'],true);
    if (is_tax('product_cat')) {
        foreach (array_keys($_GET) as $key) {
            if (!preg_match('/^(utm_[a-z_]+|gclid|fbclid|msclkid)$/i',(string)$key)) return;
        }
        $term=get_queried_object();
        $ids=$cats[$term->slug]??[];
        if(!$ids || ($live && $ids[0]!==$term->term_id))return;
        add_action('wp_after_load_template',static function($file)use($ids,$all){
            static $done=false;
            if(!$done && basename($file)==='product-list.php'){
                $done=true;
                category_links($ids,$all);
            }
        });
        return;
    }
    if(is_singular('post')){
        $article=get_queried_object_id();
        $guides=[
            8413=>['collapsible-rigid-boxes',49,'How to Assemble a Collapsible Rigid Box','Watch the four corners rise on the ','Ho Chi Minh City fold-flat gift box','#hcm-assembly','. The liners stay in place during the demonstration.'],
            8558=>['paper-bag-handle-types',51,'Rope and ribbon need a material','See the handle position on the ','Halloween carnival shopping bag','','. Check finger clearance above the merchandise as well as the attachment inside the top fold.']
        ];
        $slug=get_post_field('post_name',$article);
        $guide_id=$live ? $article : array_search($slug,array_map(static fn($row)=>$row[0],$guides),true);
        if(!isset($guides[$guide_id]) || $slug!==$guides[$guide_id][0])return;
        [, $n,$heading,$lead,$label,$hash,$end]=$guides[$guide_id];
        add_filter('the_content',static function($html)use($all,$article,$n,$heading,$lead,$label,$hash,$end){
            if(get_the_ID()!==$article || !in_the_loop() || !is_main_query() || str_contains($html,'vpn-fit-example'))return $html;
            $at=stripos($html,$heading);
            if($at===false)return $html;
            $after=stripos($html,'</h2>',$at);
            if($after===false)return $html;
            $link='<p id="vpn-fit-example">'.esc_html($lead).'<a href="'.esc_url(product_url($all[$n]['path']).$hash).'">'.esc_html($label).'</a>'.esc_html($end).'</p>';
            return substr_replace($html,$link,$after+5,0);
        },999);
        return;
    }
    if(!is_singular('product'))return;
    $id=get_queried_object_id();
    if (!function_exists('wc_get_product') || get_post_status($id)!=='publish') return;
    $path='product/'.get_post_field('post_name',$id).'/';
    $n=array_search($path,array_map(static fn($p)=>$p['path'],$all),true);
    if(!$n)return;
    $p=$all[$n];
    $url=get_permalink($id);
    if(($live && $id!==$p['id']) || $url!==product_url($p['path']))return;
    $wc=wc_get_product($id);
    if (!$wc) return;
    // Resolve attachment IDs on the current installation. Never caption a different image by position.
    $images=$alts=[];
    if(!empty($p['photos'])){
        $ids=array_unique(array_merge([$wc->get_image_id()],$wc->get_gallery_image_ids()));
        $by_file=[];
        _prime_post_caches(array_filter($ids),false,true);
        foreach(array_filter($ids) as $attachment){
            $file=wp_basename((string)get_post_meta($attachment,'_wp_attached_file',true));
            $by_file[preg_replace('/-scaled(?=\.)/','',$file)]=$attachment;
        }
        foreach($p['photos'] as $ix=>$file){
            if(!isset($by_file[$file]))continue;
            $images[$ix]=$by_file[$file];
            if(isset($p['alts'][$ix]))$alts[$images[$ix]]=$p['alts'][$ix];
        }
        // The approved mailer shows the closed box first. Preserve the full gallery.
        if($n===13 && isset($images[0],$images[1]) && reset($ids)===$images[0]){
            $cover=$images[1];
            add_filter('woocommerce_product_get_image_id',static fn($old,$item)=>$item->get_id()===$id?$cover:$old,100,2);
            add_filter('woocommerce_product_get_gallery_image_ids',static fn($old,$item)=>$item->get_id()===$id?array_values(array_diff($ids,[$cover])):$old,100,2);
        }
    }
    $main=static fn()=>get_the_ID()===$id && in_the_loop() && is_main_query();

    if($n===13) foreach(['rank_math/frontend/title','rank_math/opengraph/facebook/title','rank_math/opengraph/twitter/title','pre_get_document_title'] as $hook)
        add_filter($hook,static fn()=>'Custom Fold-Flat Apparel Mailer Box with Inside Print | VPN',999);
    if(isset($p['desc']))foreach(['rank_math/frontend/description','rank_math/opengraph/facebook/description','rank_math/opengraph/twitter/description'] as $hook)
        add_filter($hook,static fn()=>$p['desc'],999);
    add_filter('rank_math/frontend/canonical',static fn()=>$url,999);
    add_filter('rank_math/opengraph/facebook/og_url',static fn()=>$url,999);
    add_filter('rank_math/json_ld',static function($graph)use($p,$url){
        foreach($graph as $k=>$o) {
            if(!is_array($o))continue;
            if(in_array('Product',(array)($o['@type']??[]),true)){
                $graph[$k]['description']=$p['intro'];
                $graph[$k]['name']=$p['name'];
            }
            if(in_array('ItemPage',(array)($o['@type']??[]),true)){
                $graph[$k]['url']=$url;
                if(isset($p['desc']))$graph[$k]['description']=$p['desc'];
            }
        }
        return $graph;
    },999);
    add_filter('get_post_metadata',static function($old,$post,$key)use($id,$p,$alts){
        if($key==='_wp_attachment_image_alt' && isset($alts[$post]))return [$alts[$post]];
        if($post!==$id || empty($p['bullets']))return $old;
        return match($key){
            '_custom_box_product_hero_bullets'=>[$p['bullets']],
            '_custom_box_hide_auto_description_heading'=>[1],
            '_custom_box_product_faq_html'=>[''],
            default=>$old
        };
    },999,3);
    add_filter('woocommerce_short_description',static function($old)use($main,$p,$n){
        if(!$main())return $old;
        return '<p>'.esc_html($p['intro']).($n===49?' <a href="#hcm-assembly">Watch the assembly video</a>':'').'</p>';
    },999);
    add_filter('custom_box_product_specifications',static function($old,$post)use($id,$p,$n){
        if($post!==$id || !isset($p['spec']))return $old;
        $rows=[];
        foreach(array_combine(['Structure','Size basis','Material options','Sample check'],$p['spec'])+[
            'Order quantity'=>'Confirm per design and finish with VPN',
            'Production'=>'VPN Packaging, Ho Chi Minh City, Vietnam',
            'Quote scope'=>$n===51?'Printed bags and handles. Specify reinforcement separately.':'Empty packaging. Confirm all inserts and accessories in the quote.'
        ] as $label=>$value)$rows[]=compact('label','value');
        return $rows;
    },999,2);
    add_filter('the_content',static fn($old)=>$main()?guide($old,$n,$p,$all,$images):$old,999);
    add_filter('custom_box_product_quote_context',static function($ctx,$post)use($id,$url,$p,$n,$wc){
        if($post!==$id)return $ctx;
        $ctx['url']=$ctx['sample_url']=$ctx['mobile_url']='#quote';
        if (!in_array($n,[47,49],true)) {
            $ctx['product_workshop']=workshop($n);
        }
        if(empty($ctx['footer_brief'])) $ctx['footer_brief']='Share your quantity per design, delivery location and required date. Include details about '.lcfirst($p['hint']).'.';
        $ctx['form_args']=array_merge($ctx['form_args']??[],[
            'product_value'=>$p['name'],'product_type'=>$n===51?'paper_bags':'boxes',
            'quote_source'=>$wc->get_slug(),'current_page_url'=>$url,
            'form_location'=>$n===51?'paper-bag-product':'product-detail'
        ]);
        return $ctx;
    },999,2);
    add_filter('custom_box_mobile_quote_destination',static fn()=>'#quote',999);
    add_action('wp_head',static function(){ ?>
    <style id="vpn-sku-fit">
    #quote-request-form .quote-fieldset-optional legend.screen-reader-text{width:1px!important;min-width:0!important;max-width:1px!important;overflow:hidden;white-space:nowrap}
    #hcm-assembly{scroll-margin-top:95px}
    @media(max-width:767px){#quote .quote-wrapper .quote-form-box{order:-1}#quote .quote-wrapper{display:flex;flex-direction:column}#quote .quote-form-box{width:100%}}
    .product-gallery-main img.product-gallery-image{object-fit:contain}
    .vpn-buy .vpn-views{display:flex;gap:18px;justify-content:center;margin:24px 0}
    .vpn-buy .vpn-views figure{min-width:0;flex:1;max-width:440px!important;margin:0!important}
    .vpn-buy .vpn-views img{display:block;width:100%;height:auto;aspect-ratio:1;object-fit:contain;border-radius:12px}
    .vpn-buy .vpn-views figcaption{font-size:15px;line-height:1.5;color:#365365;text-align:left;margin-top:10px}
    .vpn-buy a{color:#08615e;text-decoration:underline;text-underline-offset:3px}
    .vpn-fit-diagram{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:16px;padding:20px;background:#eef5f4;border-radius:12px;margin:24px 0;color:#1d4351}
    .vpn-fit-diagram small{grid-column:1/-1;font-size:14px}
    .vpn-plan,.vpn-section{position:relative;height:125px;width:150px;border:2px solid #37636c;margin:0 auto 16px;background:#fff}
    .vpn-plan:before,.vpn-section:before,.vpn-section:after{content:"";position:absolute;border:2px solid #147977;background:#c2e8df}
    .vpn-plan:before{inset:14px 26px;border-radius:50%;outline:2px dashed #9b5e2c;outline-offset:5px}
    .vpn-section:before{inset:27px 26px 0;border-top:14px solid #2e696d;border-radius:5px}
    .vpn-section:after{bottom:35px;left:0;right:0;height:5px;border:0;background:linear-gradient(to right,#9b5e2c 18%,transparent 18% 82%,#9b5e2c 82%)}
    @media(max-width:680px){.vpn-buy .vpn-views{flex-direction:column;align-items:center}.vpn-buy .vpn-views figure{width:100%!important}.product-proof-line{flex-wrap:wrap}}
    </style>
    <?php },999);
    add_action('wp_footer',static function()use($p,$n){ ?>
    <script>
    document.addEventListener('DOMContentLoaded',function(){
        const form=document.querySelector('#quote-request-form');
        if(!form)return;
        const notes=form.querySelector('[name="message"]');
        let sampleText='';
        const hint=<?=wp_json_encode($p['hint'])?>;
        if(notes)notes.placeholder=hint;
        const existingIntent=<?=in_array($n,[47,49],true)?'true':'false'?>;
        document.querySelectorAll('a[href="#quote"], header a[href$="/contact/#quote"], footer a[href$="/contact/#quote"], .mobile-conversion-bar__quote, [data-product-primary-action], [data-product-secondary-action]').forEach(a=>{
            a.setAttribute('href','#quote');
            if(existingIntent && document.body.matches('.vpn-product-brief,.vpn-catalog-quote'))return;
            if(!a.hasAttribute('data-product-secondary-action')){
                a.addEventListener('click',()=>{
                    if(notes && sampleText && notes.value===sampleText) {
                        notes.value='';
                        notes.dispatchEvent(new Event('input',{bubbles:true}));
                    }
                });
                return;
            }
            a.addEventListener('click',()=>{
                if(notes && !notes.value.trim()){
                    notes.value=sampleText='I would like a structural sample of '+form.elements.product_name.value+'. ';
                    notes.dispatchEvent(new Event('input',{bubbles:true}));
                }
            });
        });
    });
    </script>
    <?php },999);
},1);

function workshop($n) {
    $stage=in_array($n,[50,13,33,46],true)?'die-cutting':($n===51?'cutting':'finishing');
    return ['before_quote'=>true,'images'=>['printing',$stage],
        'title'=>'Inside our packaging workshop in Vietnam',
        'description'=>'These workshop photos show general production at VPN. '.[
            48=>'Ask to see the printed tree on the finished sleeve before signing off on the tray color.',
            50=>'Check the printed edges against the cutting and creasing lines on a folded proof.',
            51=>'Compare the dark sky on your chosen paper before approving the print run.',
            13=>'Check the inside lid orientation on a cut and folded mailer.',
            33=>'Check the divider slots with both filled cups before approving the tray layout.',
            44=>'Review the logo placement with the lower drawer closed.',
            45=>'Compare the sleeve wrap and the tray lining with the actual wallet.',
            46=>'Check the collar cutout with the sealed jar before approving the insert.'
        ][$n]];
}
