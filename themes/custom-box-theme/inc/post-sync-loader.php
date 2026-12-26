<?php
/**
 * Loads deployable post syncs only when they need work.
 *
 * Keeping completed syncs out of normal requests avoids repeatedly parsing large
 * canonical content bundles and running database-heavy completion validators.
 */

defined('ABSPATH') || exit;

function custom_box_post_sync_registry(): array
{
    return array(
        'inc/vpn-us-guides-20261216.php' => array(
            'version' => '2026-12-16-us-guides-v2-publish',
            'option' => 'vpn_us_guides_20261216_version',
            'slug' => 'recreate-packaging-from-sample',
            'slugs' => array(
                'recreate-packaging-from-sample',
                '3pl-carton-label-packing-list',
                'packaging-overruns-underruns',
                'upc-not-scanning-folded-carton',
                'packaging-artwork-changeover-inventory',
            ),
        ),
        'inc/retail-paper-bag-sizes-post-sync.php' => array(
            'version' => '2026-12-08-retail-bag-sizes-v1',
            'option' => 'custom_box_retail_bag_size_guide_sync_version',
            'slug' => 'paper-bag-sizes-retail-chains',
        ),
        'inc/magnetic-closure-box-sample-post-sync.php' => array(
            'version' => '2026-11-17-v1',
            'option' => 'custom_box_magnetic_guide_sync_version',
            'slug' => 'magnetic-closure-box-sample-approval',
        ),
        'inc/four-products-20261019-product-sync.php' => array(
            'version' => 'four-products-20261019-v1',
            'option' => 'custom_box_four_products_20261019_sync_version',
            'slug' => 'custom-happy-birthday-gift-paper-bags',
            'slugs' => array(
                'custom-happy-birthday-gift-paper-bags',
                'custom-brown-kraft-bakery-paper-bags',
                'custom-printed-white-flat-paper-bags',
                'custom-white-kraft-mailer-boxes',
            ),
        ),
        'inc/christmas-gift-boxes-20261001-product-sync.php' => array(
            'version' => '2026-10-01-christmas-v2',
            'option' => 'custom_box_christmas_gift_boxes_20261001_sync_version',
            'slug' => 'custom-burgundy-christmas-candle-window-box',
            'slugs' => array(
                'custom-burgundy-christmas-candle-window-box',
                'custom-christmas-house-window-carry-gift-box',
                'custom-christmas-tree-window-handle-gift-box',
                'custom-green-ribbon-christmas-rigid-gift-box',
                'custom-red-round-christmas-gift-cylinder',
            ),
        ),
        'inc/advent-calendar-packaging-guide-post-sync.php' => array(
            'version' => '2026-09-28-advent-calendar-packaging-guide-v1',
            'option' => 'custom_box_advent_calendar_packaging_guide_sync_version',
            'slug' => 'advent-calendar-packaging-guide',
        ),
        'inc/holiday-packaging-guide-post-sync.php' => array(
            'version' => '2026-09-23-holiday-packaging-guide-v1',
            'option' => 'custom_box_holiday_packaging_guide_sync_version',
            'slug' => 'holiday-packaging-guide',
        ),
        'inc/christmas-packaging-ideas-post-sync.php' => array(
            'version' => '2026-09-21-christmas-packaging-ideas-v1',
            'option' => 'custom_box_christmas_packaging_ideas_sync_version',
            'slug' => 'christmas-packaging-ideas',
        ),
        'inc/christmas-candy-chocolate-boxes-post-sync.php' => array(
            'version' => '2026-09-26-christmas-candy-chocolate-boxes-v1',
            'option' => 'custom_box_christmas_candy_chocolate_boxes_sync_version',
            'slug' => 'christmas-candy-chocolate-boxes',
        ),
        'inc/christmas-box-design-guide-post-sync.php' => array(
            'version' => '2026-09-26-christmas-box-design-guide-v1',
            'option' => 'custom_box_christmas_box_design_guide_sync_version',
            'slug' => 'christmas-box-design-guide',
        ),
        'inc/christmas-cookie-packaging-post-sync.php' => array(
            'version' => '2026-09-26-christmas-cookie-packaging-v1',
            'option' => 'custom_box_christmas_cookie_packaging_sync_version',
            'slug' => 'christmas-cookie-packaging',
        ),
        'inc/halloween-packaging-ideas-post-sync.php' => array(
            'version' => '2026-09-18-halloween-packaging-ideas-v1',
            'option' => 'custom_box_halloween_packaging_ideas_sync_version',
            'slug' => 'halloween-packaging-ideas',
        ),
        'inc/environmentally-friendly-packaging-materials-post-sync.php' => array(
            'version' => '2026-09-16-environmentally-friendly-packaging-materials-v1',
            'option' => 'custom_box_env_packaging_materials_sync_version',
            'slug' => 'environmentally-friendly-packaging-materials',
        ),
        'inc/product-and-packaging-design-post-sync.php' => array(
            'version' => '2026-09-12-product-packaging-design-v1',
            'option' => 'custom_box_product_and_packaging_design_sync_version',
            'slug' => 'product-and-packaging-design',
        ),
        'inc/paper-containers-for-food-types-coatings-applications-post-sync.php' => array(
            'version' => '2026-09-12-paper-containers-for-food-v1',
            'option' => 'custom_box_paper_containers_for_food_sync_version',
            'slug' => 'paper-containers-for-food-types-coatings-applications',
        ),
        'inc/packaging-for-baked-goods-post-sync.php' => array(
            'version' => '2026-09-11-packaging-for-baked-goods-v1',
            'option' => 'custom_box_packaging_for_baked_goods_sync_version',
            'slug' => 'packaging-for-baked-goods',
        ),
        'inc/custom-corrugated-packaging-boxes-post-sync.php' => array(
            'version' => '2026-12-04-custom-corrugated-packaging-boxes-v2',
            'option' => 'custom_box_corrugated_packaging_boxes_sync_version',
            'slug' => 'custom-corrugated-packaging-boxes',
        ),
        'inc/custom-packaging-for-small-business-post-sync.php' => array(
            'version' => '2026-09-05-custom-packaging-small-business-v1',
            'option' => 'custom_box_custom_packaging_small_business_sync_version',
            'slug' => 'custom-packaging-for-small-business',
        ),
        'inc/custom-pizza-boxes-with-logo-guide-post-sync.php' => array(
            'version' => '2026-09-04-custom-pizza-boxes-with-logo-v1',
            'option' => 'custom_box_custom_pizza_boxes_with_logo_sync_version',
            'slug' => 'custom-pizza-boxes-with-logo-guide',
        ),
        'inc/custom-shipping-boxes-with-company-logo-post-sync.php' => array(
            'version' => '2026-10-07-custom-shipping-boxes-company-logo-v1',
            'option' => 'custom_box_custom_shipping_boxes_company_logo_sync_version',
            'slug' => 'custom-shipping-boxes-with-company-logo',
        ),
        'inc/export-paper-packaging-materials-printing-packing-post-sync.php' => array(
            'version' => '2026-09-03-export-paper-packaging-v1',
            'option' => 'custom_box_export_paper_packaging_sync_version',
            'slug' => 'export-paper-packaging-materials-printing-packing',
        ),
        'inc/packaging-boxes-for-beauty-products-post-sync.php' => array(
            'version' => '2026-08-31-packaging-boxes-beauty-products-v1',
            'option' => 'custom_box_packaging_boxes_beauty_products_sync_version',
            'slug' => 'packaging-boxes-for-beauty-products',
        ),
        'inc/cosmetic-packaging-for-small-business-post-sync.php' => array(
            'version' => '2026-08-31-cosmetic-packaging-small-business-v2',
            'option' => 'custom_box_cosmetic_packaging_small_business_sync_version',
            'slug' => 'cosmetic-packaging-for-small-business',
        ),
        'inc/jewelry-packaging-for-small-business-paper-box-budget-post-sync.php' => array(
            'version' => '2026-08-28-jewelry-packaging-small-business-v1',
            'option' => 'custom_box_jewelry_packaging_small_business_sync_version',
            'slug' => 'jewelry-packaging-for-small-business-paper-box-budget',
        ),
        'inc/frozen-food-packaging-small-business-post-sync.php' => array(
            'version' => '2026-08-28-frozen-food-packaging-v2',
            'option' => 'custom_box_frozen_food_packaging_sync_version',
            'slug' => 'frozen-food-packaging-small-business',
        ),
        'inc/packaging-reduction-recycling-infrastructure-act-post-sync.php' => array(
            'version' => '2026-08-25-prria-guide-v1',
            'option' => 'custom_box_prria_sync_version',
            'slug' => 'packaging-reduction-recycling-infrastructure-act',
        ),
        'inc/pfas-food-packaging-ban-us-rules-post-sync.php' => array(
            'version' => '2026-08-25-pfas-food-packaging-v1',
            'option' => 'custom_box_pfas_food_packaging_sync_version',
            'slug' => 'pfas-food-packaging-ban-us-rules',
        ),
        'inc/trending-vodka-bottle-packaging-designs-2026-post-sync.php' => array(
            'version' => '2026-08-26-vodka-packaging-trends-v1',
            'option' => 'custom_box_vodka_packaging_trends_sync_version',
            'slug' => 'trending-vodka-bottle-packaging-designs-2026',
        ),
        'inc/consumer-attitudes-sustainable-vodka-packaging-materials-post-sync.php' => array(
            'version' => '2026-08-27-consumer-vodka-packaging-v2',
            'option' => 'custom_box_consumer_vodka_packaging_sync_version',
            'slug' => 'consumer-attitudes-sustainable-vodka-packaging-materials',
        ),
        'inc/custom-wine-bottle-packaging-box-image-sync.php' => array(
            'version' => '2026-08-20-wine-bottle-gallery-v1',
            'option' => 'custom_box_wine_bottle_gallery_sync_version',
            'slug' => 'custom-wine-bottle-packaging-box',
        ),
        'inc/custom-vial-box-product-sync.php' => array(
            'version' => 'custom-vial-boxes-seo-20260921-v5',
            'option' => 'custom_box_custom_vial_boxes_sync_version',
            'slug' => 'custom-vial-packaging-box',
        ),
        'inc/kraft-paper-bags-with-handles-post-sync.php' => array(
            'version' => '2026-08-13-v1',
            'option' => 'custom_box_kraft_handles_sync_version',
            'slug' => 'kraft-paper-bags-with-handles',
        ),
        'inc/custom-printed-tissue-paper-post-sync.php' => array(
            'version' => '2026-10-02-custom-printed-tissue-paper-v1',
            'option' => 'custom_box_custom_printed_tissue_paper_sync_version',
            'slug' => 'custom-printed-tissue-paper-gsm-printing-moq-cost-guide',
        ),
        'inc/tissue-paper-for-gift-bags-post-sync.php' => array(
            'version' => '2026-08-15-tissue-paper-v2',
            'option' => 'custom_box_tissue_paper_gift_bags_sync_version',
            'slug' => 'tissue-paper-for-gift-bags',
        ),
        'inc/wrapping-presents-with-kraft-paper-post-sync.php' => array(
            'version' => '2026-08-17-wrapping-kraft-v1',
            'option' => 'custom_box_wrapping_presents_kraft_sync_version',
            'slug' => 'wrapping-presents-with-kraft-paper',
        ),
        'inc/kraft-paper-bag-custom-printing-post-sync.php' => array(
            'version' => '2026-08-17-kraft-bag-printing-v1',
            'option' => 'custom_box_kraft_bag_printing_sync_version',
            'slug' => 'kraft-paper-bag-custom-printing',
        ),
        'inc/eco-friendly-food-packaging-small-business-post-sync.php' => array(
            'version' => '2026-08-17-eco-food-packaging-v1',
            'option' => 'custom_box_eco_food_packaging_sync_version',
            'slug' => 'eco-friendly-food-packaging-small-business',
        ),
        'inc/eco-friendly-food-packaging-materials-post-sync.php' => array(
            'version' => '2026-09-14-eco-food-packaging-materials-v1',
            'option' => 'custom_box_eco_food_packaging_materials_sync_version',
            'slug' => 'eco-friendly-food-packaging-materials',
        ),
        'inc/sustainable-packaging-small-businesses-post-sync.php' => array(
            'version' => '2026-08-18-sustainable-packaging-v2',
            'option' => 'custom_box_sustainable_packaging_sync_version',
            'slug' => 'sustainable-packaging-small-businesses',
        ),
        'inc/best-compostable-packaging-small-batch-cosmetics-post-sync.php' => array(
            'version' => '2026-08-19-compostable-cosmetics-v1',
            'option' => 'custom_box_compostable_cosmetics_sync_version',
            'slug' => 'best-compostable-packaging-small-batch-cosmetics',
        ),
        'inc/why-vpn-paper-box-manufacturer-vietnam-post-sync.php' => array(
            'version' => '2026-08-15-vpn-paper-box-manufacturer-v3',
            'option' => 'custom_box_why_vpn_paper_box_manufacturer_vietnam_sync_version',
            'slug' => 'why-vpn-paper-box-manufacturer-vietnam',
        ),
        'inc/light-brown-recycled-kraft-paper-roll-post-sync.php' => array(
            'version' => '2026-08-15-light-brown-recycled-kraft-paper-roll-v2',
            'option' => 'custom_box_light_brown_recycled_kraft_paper_roll_sync_version',
            'slug' => 'light-brown-recycled-kraft-paper-roll',
        ),
        'inc/custom-vial-box-product-sync.php' => array(
            'version' => 'custom-vial-boxes-seo-20260921-v5',
            'option' => 'custom_box_custom_vial_boxes_sync_version',
            'slug' => 'custom-vial-packaging-box',
        ),
        'inc/how-good-product-packaging-helps-business-grow-post-sync.php' => array(
            'version' => '2026-08-11-v1',
            'option' => 'custom_box_good_packaging_growth_sync_version',
            'slug' => 'how-good-product-packaging-helps-business-grow',
        ),
        'inc/does-product-weight-include-packaging-post-sync.php' => array(
            'version' => '2026-08-11-v1',
            'option' => 'custom_box_product_weight_sync_version',
            'slug' => 'does-product-weight-include-packaging',
        ),
        'inc/food-truck-packaging-and-disposables-post-sync.php' => array(
            'version' => '2026-08-11-v1',
            'option' => 'custom_box_food_truck_packaging_sync_version',
            'slug' => 'food-truck-packaging-and-disposables',
        ),
        'inc/kraft-paper-stand-up-pouches-post-sync.php' => array(
            'version' => '2026-08-11-v1',
            'option' => 'custom_box_kraft_pouch_sync_version',
            'slug' => 'kraft-paper-stand-up-pouches',
        ),
        'inc/kraft-paper-for-bouquet-wrapping-post-sync.php' => array(
            'version' => '2026-08-12-v1',
            'option' => 'custom_box_bouquet_wrap_sync_version',
            'slug' => 'kraft-paper-for-bouquet-wrapping',
        ),
        'inc/girdle-product-packaging-post-sync.php' => array(
            'version' => '2026-08-10-v1',
            'option' => 'custom_box_girdle_packaging_sync_version',
            'slug' => 'girdle-product-packaging-definition-uses',
        ),
        'inc/shoe-box-dimensions-post-sync.php' => array(
            'version' => '2026-08-10-v2',
            'option' => 'custom_box_shoe_box_dimensions_sync_version',
            'slug' => 'shoe-box-dimensions',
        ),
        'inc/large-pizza-box-dimensions-post-sync.php' => array(
            'version' => '2026-08-07-v1',
            'option' => 'custom_box_large_pizza_box_dimensions_sync_version',
            'slug' => 'large-pizza-box-dimensions',
        ),
        'inc/cereal-box-dimensions-post-sync.php' => array(
            'version' => '2026-08-06-v1',
            'option' => 'custom_box_cereal_box_dimensions_sync_version',
            'slug' => 'cereal-box-dimensions',
        ),
        'inc/bakery-paper-packaging-material-selection-post-sync.php' => array(
            'version' => '2026-07-13-v1',
            'option' => 'custom_box_bakery_paper_packaging_material_selection_sync_version',
            'slug' => 'how-to-choose-bakery-packaging-materials',
        ),
        'inc/cardboard-box-weight-post-sync.php' => array(
            'version' => '2026-07-27-v1',
            'option' => 'custom_box_cardboard_box_weight_sync_version',
            'slug' => 'how-much-does-a-cardboard-box-weigh',
        ),
        'inc/how-are-cardboard-boxes-made-post-sync.php' => array(
            'version' => '2026-08-03-v4',
            'option' => 'custom_box_cardboard_boxes_made_sync_version',
            'slug' => 'how-are-cardboard-boxes-made',
        ),
        'inc/packaging-materials-testing-post-sync.php' => array(
            'version' => '2026-08-05-v1',
            'option' => 'custom_box_packaging_materials_testing_sync_version',
            'slug' => 'testing-methods-packaging-materials',
        ),
        'inc/food-packaging-seal-integrity-testing-post-sync.php' => array(
            'version' => '2026-08-06-v1',
            'option' => 'custom_box_food_packaging_seal_integrity_testing_sync_version',
            'slug' => 'food-packaging-seal-integrity-testing',
        ),
        'inc/cosmetic-brand-perception-post-sync.php' => array(
            'version' => '2026-07-06-approved-v1',
            'option' => 'custom_box_cosmetic_brand_perception_sync_version',
            'slug' => 'how-paper-packaging-affects-cosmetic-brand-perception',
        ),
        'inc/cosmetic-paper-packaging-design-post-sync.php' => array(
            'version' => '2026-07-13-v1',
            'option' => 'custom_box_cosmetic_paper_packaging_design_sync_version',
            'slug' => 'how-to-design-paper-packaging-cosmetic-products',
        ),
        'inc/elegant-paper-box-material-selection-post-sync.php' => array(
            'version' => '2026-07-29-v1',
            'option' => 'custom_box_elegant_paper_box_sync_version',
            'slug' => 'what-type-of-paper-for-elegant-packaging-boxes',
        ),
        'inc/e-flute-cardboard-thickness-post-sync.php' => array(
            'version' => '2026-07-29-v1',
            'option' => 'custom_box_e_flute_cardboard_thickness_sync_version',
            'slug' => 'e-flute-corrugated-cardboard-thickness-mm',
        ),
        'inc/food-paper-packaging-selection-post-sync.php' => array(
            'version' => '2026-07-13-v1',
            'option' => 'custom_box_food_paper_packaging_selection_sync_version',
            'slug' => 'what-to-consider-food-paper-packaging',
        ),
        'inc/home-lifestyle-paper-packaging-selection-post-sync.php' => array(
            'version' => '2026-07-23-v1',
            'option' => 'custom_box_home_lifestyle_packaging_sync_version',
            'slug' => 'choose-paper-packaging-home-lifestyle-products',
        ),
        'inc/how-paper-bags-support-retail-packaging-post-sync.php' => array(
            'version' => '2026-07-21-v3',
            'option' => 'custom_box_retail_paper_bags_sync_version',
            'slug' => 'how-paper-bags-support-retail-packaging',
        ),
        'inc/where-do-paper-bags-come-from-post-sync.php' => array(
            'version' => '2026-07-25-v3',
            'option' => 'custom_box_paper_bag_origin_sync_version',
            'slug' => 'where-do-paper-bags-come-from',
        ),
        'inc/how-to-choose-candle-packaging-materials-post-sync.php' => array(
            'version' => '2026-07-15-v2',
            'option' => 'custom_box_candle_packaging_materials_sync_version',
            'slug' => 'how-to-choose-candle-packaging-materials',
        ),
        'inc/how-to-create-premium-food-packaging-with-paper-boxes-post-sync.php' => array(
            'version' => '2026-07-13-v2',
            'option' => 'custom_box_premium_food_packaging_sync_version',
            'slug' => 'how-to-create-premium-food-packaging-with-paper-boxes',
        ),
        'inc/how-to-design-supplement-packaging-layout-post-sync.php' => array(
            'version' => '2026-07-17-v1',
            'option' => 'custom_box_supplement_packaging_layout_sync_version',
            'slug' => 'how-to-design-supplement-packaging-layout',
        ),
        'inc/how-to-package-chocolate-gift-sets-post-sync.php' => array(
            'version' => '2026-07-13-v1',
            'option' => 'custom_box_chocolate_gift_sets_packaging_sync_version',
            'slug' => 'how-to-package-chocolate-gift-sets',
        ),
        'inc/how-to-package-electronics-accessories-safely-post-sync.php' => array(
            'version' => '2026-07-18-v4',
            'option' => 'custom_box_electronics_accessories_packaging_sync_version',
            'slug' => 'how-to-package-electronics-accessories-safely',
        ),
        'inc/how-to-plan-fashion-product-packaging-post-sync.php' => array(
            'version' => '2026-07-22-v1',
            'option' => 'custom_box_fashion_packaging_sync_version',
            'slug' => 'how-to-plan-fashion-product-packaging',
        ),
        'inc/how-to-package-stationery-sets-post-sync.php' => array(
            'version' => '2026-07-25-v1',
            'option' => 'custom_box_stationery_packaging_sync_version',
            'slug' => 'how-to-package-stationery-sets-paper-boxes',
        ),
        'inc/how-to-plan-corporate-gift-packaging-post-sync.php' => array(
            'version' => '2026-07-24-v1',
            'option' => 'custom_box_corporate_gift_packaging_sync_version',
            'slug' => 'how-to-plan-corporate-gift-packaging',
        ),
        'inc/how-to-protect-bottles-in-paper-gift-packaging-post-sync.php' => array(
            'version' => '2026-07-14-v1',
            'option' => 'custom_box_bottle_gift_packaging_protection_sync_version',
            'slug' => 'how-to-protect-bottles-in-paper-gift-packaging',
        ),
        'inc/jewelry-paper-box-packaging-post-sync.php' => array(
            'version' => '2026-07-13-v1',
            'option' => 'custom_box_jewelry_paper_box_packaging_sync_version',
            'slug' => 'how-to-package-jewelry-products-with-paper-boxes',
        ),
        'inc/packaging-inserts-protection-presentation-post-sync.php' => array(
            'version' => '2026-07-20-v1',
            'option' => 'custom_box_packaging_inserts_presentation_sync_version',
            'slug' => 'packaging-inserts-protection-presentation',
        ),
        'inc/paper-bag-production-post-sync.php' => array(
            'version' => '2026-07-30-v1',
            'option' => 'custom_box_paper_bag_production_sync_version',
            'slug' => 'how-to-produce-paper-bags',
        ),
        'inc/paper-box-dieline-post-sync.php' => array(
            'version' => '2026-07-30-v4',
            'option' => 'custom_box_paper_box_dieline_sync_version',
            'slug' => 'what-is-a-dieline-in-packaging',
        ),
        'inc/cardboard-box-dieline-guide-post-sync.php' => array(
            'version' => '2026-09-15-cardboard-box-dieline-guide-v1',
            'option' => 'custom_box_cardboard_box_dieline_guide_sync_version',
            'slug' => 'cardboard-box-dieline-guide',
        ),
        'inc/perfume-paper-box-structure-post-sync.php' => array(
            'version' => '2026-07-13-v1',
            'option' => 'custom_box_perfume_paper_box_structure_sync_version',
            'slug' => 'how-to-choose-paper-box-structure-for-perfume-packaging',
        ),
        'inc/pharmaceutical-paper-packaging-information-post-sync.php' => array(
            'version' => '2026-07-16-v1',
            'option' => 'custom_box_pharmaceutical_packaging_information_sync_version',
            'slug' => 'what-information-pharmaceutical-paper-packaging',
        ),
        'inc/rigid-box-vs-folding-carton-post-sync.php' => array(
            'version' => '2026-07-27-v1',
            'option' => 'custom_box_rigid_box_folding_carton_sync_version',
            'slug' => 'rigid-box-vs-folding-carton',
        ),
        'inc/wholesale-rigid-boxes-post-sync.php' => array(
            'version' => '2026-10-08-wholesale-rigid-boxes-v1',
            'option' => 'custom_box_wholesale_rigid_boxes_sync_version',
            'slug' => 'wholesale-rigid-boxes',
        ),
        'inc/skincare-paper-packaging-selection-post-sync.php' => array(
            'version' => '2026-07-13-v1',
            'option' => 'custom_box_skincare_paper_packaging_selection_sync_version',
            'slug' => 'what-to-consider-for-skincare-packaging',
        ),
        'inc/standard-box-dimensions-shipping-post-sync.php' => array(
            'version' => '2026-07-23-v1',
            'option' => 'custom_box_shipping_box_dimensions_sync_version',
            'slug' => 'standard-box-dimensions-for-shipping',
        ),
    );
}

function custom_box_post_sync_version_values(array $registry): array
{
    global $wpdb;

    $option_names = array_values(array_unique(array_column($registry, 'option')));
    if (!$option_names) {
        return array();
    }

    $placeholders = implode(', ', array_fill(0, count($option_names), '%s'));
    $query = "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name IN ({$placeholders})";
    $prepared = call_user_func_array(array($wpdb, 'prepare'), array_merge(array($query), $option_names));
    $rows = $wpdb->get_results($prepared, ARRAY_A);
    $values = array();

    foreach ((array) $rows as $row) {
        $values[(string) $row['option_name']] = (string) maybe_unserialize($row['option_value']);
    }

    return $values;
}

function custom_box_post_sync_requested_slug(array $registry): string
{
    $pagenow = isset($GLOBALS['pagenow']) ? (string) $GLOBALS['pagenow'] : '';
    if ('post.php' !== $pagenow || empty($_GET['post'])) {
        return '';
    }

    $post_id = absint(wp_unslash($_GET['post']));
    if (!$post_id) {
        return '';
    }

    $slug = (string) get_post_field('post_name', $post_id);
    if (!$slug) {
        return '';
    }

    foreach ($registry as $entry) {
        if (in_array($slug, $entry['slugs'] ?? array($entry['slug']), true)) {
            return $slug;
        }
    }

    return '';
}

function custom_box_post_sync_health_audit_file(array $registry, array $versions): string
{
    if (!current_user_can('manage_options')) {
        return '';
    }

    $interval = max(15 * MINUTE_IN_SECONDS, (int) apply_filters('custom_box_post_sync_health_interval', HOUR_IN_SECONDS));
    $last_run = (int) get_option('custom_box_post_sync_health_last_run', 0);

    if ($last_run && (time() - $last_run) < $interval) {
        return '';
    }

    $files = array_keys($registry);
    $count = count($files);
    if (!$count) {
        return '';
    }

    $cursor = (int) get_option('custom_box_post_sync_health_cursor', 0);
    $selected = '';

    for ($offset = 0; $offset < $count; $offset++) {
        $index = ($cursor + $offset) % $count;
        $file = $files[$index];
        $entry = $registry[$file];
        $stored = isset($versions[$entry['option']]) ? $versions[$entry['option']] : '';

        if ($stored === $entry['version']) {
            $selected = $file;
            $cursor = ($index + 1) % $count;
            break;
        }
    }

    update_option('custom_box_post_sync_health_last_run', time(), false);
    update_option('custom_box_post_sync_health_cursor', $cursor, false);

    return $selected;
}

function custom_box_post_sync_files_to_load(): array
{
    if (!is_admin()) {
        return array();
    }

    if (!current_user_can('manage_options')) {
        return array();
    }

    if (
        (function_exists('wp_doing_ajax') && wp_doing_ajax())
        || (defined('REST_REQUEST') && REST_REQUEST)
        || (defined('DOING_CRON') && DOING_CRON)
    ) {
        return array();
    }

    $registry = custom_box_post_sync_registry();
    $versions = custom_box_post_sync_version_values($registry);
    $requested_slug = custom_box_post_sync_requested_slug($registry);
    $force_all = isset($_GET['custom_box_run_post_syncs'])
        && '1' === sanitize_text_field(wp_unslash($_GET['custom_box_run_post_syncs']));
    $files = array();

    foreach ($registry as $file => $entry) {
        $stored = isset($versions[$entry['option']]) ? $versions[$entry['option']] : '';

        if ($force_all || $stored !== $entry['version'] || ($requested_slug && in_array($requested_slug, $entry['slugs'] ?? array($entry['slug']), true))) {
            if (!$force_all && !$requested_slug && $stored !== $entry['version'] && function_exists('custom_box_admin_task_due') && !custom_box_admin_task_due('post-sync-' . $file, get_template_directory() . '/' . $file, 5 * MINUTE_IN_SECONDS)) {
                continue;
            }
            $files[] = $file;
            if (!$force_all && !$requested_slug) {
                break; // Limit to one sync per request to prevent timeout (ERR_TIMED_OUT)
            }
        }
    }

    if (!$force_all && !$files) {
        $health_file = custom_box_post_sync_health_audit_file($registry, $versions);
        if ($health_file) {
            $files[] = $health_file;
        }
    }

    return array_values(array_unique($files));
}
