<section class="hero" aria-labelledby="home-hero-title" data-home-hero data-first-screen-content>

    <div class="container hero-wrapper">

        <!-- LEFT CONTENT -->
        <div class="hero-content" data-home-hero-copy>

            <!-- Eyebrow -->
            <span class="hero-eyebrow">
                VPN Paper Box
            </span>

            <!-- Headline -->
            <h1 id="home-hero-title" data-home-hero-title>
                Paper Box Manufacturer <br>
                <span class="highlight">in Vietnam</span>
            </h1>

            <!-- Subtext -->
            <details class="hero-intro" open data-responsive-disclosure>
                <summary>Custom folding cartons and pizza boxes made in Ho Chi Minh City.</summary>
                <p data-home-hero-value-proposition>
                    VPN Paper Box is a custom paper box manufacturer in Vietnam. Our Ho Chi Minh City factory makes printed folding cartons for retail brands and corrugated pizza boxes for foodservice buyers, from the first sample through final packing.
                </p>
            </details>

            <!-- Features -->
            <ul class="hero-features" data-home-proof-list>
                <li><strong>High-volume and repeat orders</strong></li>
                <li>Sampling: <strong>7–15 days</strong></li>
                <li>Production: <strong>7–45 days after sample approval</strong></li>
            </ul>

            <!-- CTA -->
            <div class="hero-buttons" data-home-hero-actions>
                <a href="#quote" class="btn-primary" data-primary-quote-action>Request a Factory Quote</a>
                <a href="#home-sample-approval" class="btn-outline" data-secondary-sample-action>See the Sample Process</a>
            </div>

        </div>

        <!-- RIGHT IMAGE -->
        <div class="hero-image home-hero-slideshow" data-home-hero-media data-hero-slideshow role="region" aria-roledescription="carousel" aria-label="Packaging examples">
            <div class="home-hero-slideshow__stage" aria-live="off">
                <div class="home-hero-slideshow__slide is-active" data-hero-slide role="group" aria-roledescription="slide" aria-label="1 of 3: Watch box">
                    <a class="image-link" href="<?php echo esc_url(home_url('/product/custom-watch-box-with-pillow-insert/')); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/product-banner1.webp'); ?>" srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/product-banner1-mobile.webp'); ?> 480w, <?php echo esc_url(get_template_directory_uri() . '/assets/images/product-banner1.webp'); ?> 666w" alt="Watch presentation box with a cushion and matching lid" width="666" height="374" decoding="async" fetchpriority="high" sizes="(max-width: 767px) calc(100vw - 36px), 50vw">
                        <span class="slide-name">Watch box with pillow insert</span>
                    </a>
                </div>
                <div class="home-hero-slideshow__slide" data-hero-slide role="group" aria-roledescription="slide" aria-label="2 of 3: Paper shopping bag" aria-hidden="true" hidden>
                    <a class="image-link" href="<?php echo esc_url(home_url('/product/custom-black-boutique-paper-bags/')); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-hero/vpn-black-paper-bag-approved-960.webp'); ?>" srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-hero/vpn-black-paper-bag-approved-480.webp'); ?> 480w, <?php echo esc_url(get_template_directory_uri() . '/assets/images/home-hero/vpn-black-paper-bag-approved-960.webp'); ?> 960w" sizes="(max-width: 767px) calc(100vw - 36px), (max-width: 1024px) 620px, 50vw" alt="Black paper shopping bag with silver VPN Paper Box branding, design illustration" width="960" height="640" loading="lazy" decoding="async" fetchpriority="low">
                        <span class="slide-name">Black boutique paper bag</span>
                    </a>
                </div>
                <div class="home-hero-slideshow__slide" data-hero-slide role="group" aria-roledescription="slide" aria-label="3 of 3: Bread paper bag" aria-hidden="true" hidden>
                    <a class="image-link" href="<?php echo esc_url(home_url('/product/custom-brown-kraft-bakery-paper-bags/')); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-hero/vpn-bread-paper-bags-approved-960.webp'); ?>" srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-hero/vpn-bread-paper-bags-approved-480.webp'); ?> 480w, <?php echo esc_url(get_template_directory_uri() . '/assets/images/home-hero/vpn-bread-paper-bags-approved-960.webp'); ?> 960w" sizes="(max-width: 767px) calc(100vw - 36px), (max-width: 1024px) 620px, 50vw" alt="Kraft bakery bags with VPN Paper Box branding, design illustration" width="960" height="640" loading="lazy" decoding="async" fetchpriority="low">
                        <span class="slide-name">Kraft bakery paper bag</span>
                    </a>
                </div>
            </div>
            <div class="home-hero-slideshow__controls" data-hero-controls hidden>
                <div class="home-hero-slideshow__dots" role="group" aria-label="Choose a packaging image">
                    <button type="button" data-hero-select="0" aria-label="Show watch box" aria-pressed="true"><span></span></button>
                    <button type="button" data-hero-select="1" aria-label="Show paper shopping bag" aria-pressed="false"><span></span></button>
                    <button type="button" data-hero-select="2" aria-label="Show bread paper bag" aria-pressed="false"><span></span></button>
                </div>
            </div>
        </div>

    </div>

</section>

<!-- BRAND SLIDER -->
<section class="brand-section home-client-brands" aria-labelledby="home-client-brands-title" data-home-client-brands>
    <h2 id="home-client-brands-title" class="screen-reader-text">Client brands</h2>
    <div
        class="brand-slider"
        role="region"
        aria-label="Client brand logos"
        tabindex="0"
        data-manual-logo-scroller
    >
        <div class="brand-track" role="list">

            <?php
            $brand_logos = array(
                array('file' => 'dcons-logo.webp', 'name' => 'DCONS', 'width' => 225, 'height' => 225),
                array('file' => 'hibiscus-gift-logo.webp', 'name' => 'Hibiscus Gift', 'width' => 500, 'height' => 500),
                array('file' => 'iplus-logo.webp', 'name' => 'iPlus', 'width' => 225, 'height' => 225),
                array('file' => 'lcsgroup-logo.webp', 'name' => 'LCS Group', 'width' => 705, 'height' => 354),
                array('file' => 'lovedears.webp', 'name' => 'Love Dears', 'width' => 225, 'height' => 225),
                array('file' => 'mkt-logo.webp', 'name' => 'MKT', 'width' => 500, 'height' => 500),
                array('file' => 'saokim-logo.webp', 'name' => 'Sao Kim', 'width' => 666, 'height' => 375),
                array('file' => 'sharon-logo-.webp', 'name' => 'Sharon', 'width' => 500, 'height' => 500),
                array('file' => 'tien-giang-logo.webp', 'name' => 'Tien Giang', 'width' => 500, 'height' => 500),
                array('file' => 'trungtamdungcu-logo.webp', 'name' => 'Trung Tam Dung Cu', 'width' => 500, 'height' => 500),
            );
            ?>

            <?php for ($logo_loop = 0; $logo_loop < 2; $logo_loop++) : ?>
                <div
                    class="brand-logo-group"
                    role="presentation"
                    <?php echo 0 === $logo_loop ? '' : 'aria-hidden="true"'; ?>
                >
                    <?php foreach ($brand_logos as $logo) : ?>
                        <?php $logo_class = sanitize_html_class(pathinfo($logo['file'], PATHINFO_FILENAME)); ?>
                        <span class="brand-logo-item" role="listitem">
                            <img
                                class="client-logo client-logo-<?php echo esc_attr($logo_class); ?>"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/client-logos/' . $logo['file']); ?>"
                                alt="<?php echo esc_attr($logo['name']); ?>"
                                width="<?php echo esc_attr($logo['width']); ?>"
                                height="<?php echo esc_attr($logo['height']); ?>"
                                loading="lazy"
                                decoding="async"
                            >
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>

        </div>
    </div>
</section>
