<?php
/** Introduction and section links for the Perfume Packaging Boxes catalog. */
defined('ABSPATH') || exit;

$profile = $args['buying_profile'];
$quote_url = $args['archive_primary_cta']['url'] ?? home_url('/contact/#quote-request-form');
$catalog_url = $args['archive_secondary_cta']['url'];
$workshop_url = $args['archive_workshop_url'];
$hero_art = get_template_directory_uri() . '/assets/images/category-studio-20261010/perfume-espresso-rigid-box-hero.webp';
$guide_base = '';
if (max((int) get_query_var('paged'), (int) get_query_var('page')) > 1) {
    $term_url = get_term_link($args['current_term']);
    $guide_base = is_wp_error($term_url) ? home_url('/products/perfume-packaging-boxes/') : $term_url;
    $workshop_url = $guide_base . '#manufacturing-workshop';
}
?>
<div class="vpn-drawer-category vpn-perfume-editorial">
    <div class="product-archive-page">
        <section class="product-archive-hero vpn-drawer-hero">
            <div class="container">
                <nav class="product-archive-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                    <a href="<?php echo esc_url(home_url('/products/')); ?>">Packaging</a>
                    <span aria-current="page"><?php echo esc_html($args['current_term']->name); ?></span>
                </nav>
                <div class="vpn-drawer-hero-grid">
                    <div class="vpn-drawer-hero-copy">
                        <p class="product-eyebrow"><?php echo esc_html($args['archive_eyebrow'] ?: 'Made to order · Made in Vietnam'); ?></p>
                        <h1><?php echo esc_html($args['archive_title']); ?></h1>
                        <p class="vpn-drawer-hero-intro"><?php echo esc_html(wp_strip_all_tags($args['archive_description'])); ?></p>
                        <div class="vpn-drawer-hero-actions">
                            <a class="btn-primary" href="<?php echo esc_url($quote_url); ?>">Request a quote <span aria-hidden="true">↗</span></a>
                            <a class="vpn-drawer-hero-browse" href="<?php echo esc_url($catalog_url); ?>">Browse designs <span aria-hidden="true">↓</span></a>
                        </div>
                        <?php if (!empty($profile['hero_facts'])) : ?>
                            <dl class="vpn-drawer-hero-facts">
                                <?php foreach ($profile['hero_facts'] as $label => $value) : ?>
                                    <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd></div>
                                <?php endforeach; ?>
                            </dl>
                        <?php endif; ?>
                    </div>
                    <figure class="vpn-drawer-hero-visual">
                        <img src="<?php echo esc_url($hero_art); ?>" width="1050" height="1050" alt="<?php echo esc_attr($profile['hero_alt'] ?? 'Espresso brown perfume box with copper lettering and an amber bottle in a fitted insert'); ?>" loading="eager" fetchpriority="high" decoding="async">
                        <figcaption><span>Packaging design example</span><span><?php echo esc_html($profile['hero_caption'] ?? 'Lift-off lid + fitted insert'); ?></span></figcaption>
                    </figure>
                </div>
            </div>
        </section>
        <nav class="vpn-drawer-jump" aria-label="Perfume catalog and buying guide">
            <div class="container">
                <a href="<?php echo esc_url($catalog_url); ?>">All designs</a>
                <a class="vpn-perfume-desktop-jump" href="<?php echo esc_url($guide_base . '#perfume-box-styles'); ?>">Boxes &amp; inserts</a>
                <?php if ($workshop_url) : ?><a class="vpn-perfume-desktop-jump" href="<?php echo esc_url($workshop_url); ?>">Our workshop</a><?php endif; ?>
                <a href="<?php echo esc_url($guide_base . '#perfume-sample-approval'); ?>">Samples</a>
                <a href="<?php echo esc_url($guide_base . '#perfume-quote-by-sku'); ?>">MOQ &amp; quote</a>
                <a class="vpn-perfume-desktop-jump" href="<?php echo esc_url($guide_base . '#perfume-buyer-faq'); ?>">Buying FAQ</a>
            </div>
        </nav>
    </div>
</div>
