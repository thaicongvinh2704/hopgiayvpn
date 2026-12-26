<?php
/** Help buyers reach the right catalog page or factory quote form. */

defined('ABSPATH') || exit;

$packaging_paths = array(
    'Pizza boxes'       => '/custom-pizza-boxes-manufacturer/',
    'Folding cartons'   => '/products/folding-carton-boxes/',
    'Handleless bags'   => '/product/custom-brown-kraft-grocery-bags/',
    'Bakery paper bags' => '/products/custom-bakery-bread-paper-bags/',
    'Custom paper bag manufacturing' => '/custom-paper-bags-manufacturer/',
);
?>

<section class="home-packaging-category-section" id="packaging-quote-paths" aria-labelledby="packaging-quote-paths-title">
    <div class="container">
        <div class="home-packaging-category-head">
            <h2 id="packaging-quote-paths-title">Find Packaging for Your Next Order</h2>
            <p>Compare available styles or contact our Vietnam factory with your dimensions and order quantity.</p>
        </div>
        <div class="home-packaging-category-cards">
            <?php foreach ($packaging_paths as $label => $path) : ?>
                <a class="home-packaging-category-card" href="<?php echo esc_url(home_url($path)); ?>">
                    <span class="home-packaging-category-title"><?php echo esc_html($label); ?></span>
                </a>
            <?php endforeach; ?>
            <a class="home-packaging-category-card" href="<?php echo esc_url(home_url('/custom-packaging-boxes-manufacturer/#factory-quote')); ?>">
                <span class="home-packaging-category-title">Request a Factory Quote</span>
            </a>
        </div>
    </div>
</section>
