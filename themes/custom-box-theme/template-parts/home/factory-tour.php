<?php
$factory_images_url = get_template_directory_uri() . '/assets/images/';
$factory_video_id   = 'nD0iRaJHgLQ';
$factory_video_url  = 'https://www.youtube.com/watch?v=' . $factory_video_id;
$factory_business   = custom_box_get_business_schema();
$factory_address    = $factory_business['address'];

$priority_boxes = array(
    array(
        'title'       => 'Custom Folding Cartons',
        'destination' => '/products/folding-carton-boxes/',
        'image'       => 'folding-carton-boxes-v2.webp',
        'alt'         => 'Assembled folding carton and its flat dieline',
        'description' => 'Printed paperboard cartons for retail products.',
        'options'     => 'Compare straight or reverse tuck ends for everyday retail packs, sleeves for a separate inner pack, and auto-lock bottoms for faster assembly.',
        'quote'       => 'Send the assembled inside dimensions, product weight, quantity per size and artwork, and whether the carton will be filled by hand or machine.',
        'sample'      => 'Pack the actual product using your usual filling method. Check the fold lines, glue seam and closure. For an auto-lock carton, lift the loaded box and confirm that the base stays locked.',
        'path'        => '/products/folding-carton-boxes/',
        'link'        => 'Explore folding carton styles',
    ),
    array(
        'title'       => 'Custom Pizza Boxes',
        'destination' => '/product/kraft-pizza-delivery-box/',
        'image'       => 'pizza-boxes.webp',
        'alt'         => 'Closed kraft pizza box with sample logo artwork',
        'description' => 'Custom printed corrugated boxes for pizzerias, delivery kitchens and distributors.',
        'options'     => 'Compare kraft and white print surfaces, lid styles and vent placement for the way you pack and deliver.',
        'quote'       => 'Send the pizza diameter and height, required inside box size, quantity per size and artwork, and typical time from packing to delivery. Specify direct food contact or a liner and the destination market.',
        'sample'      => 'Stack the filled boxes in your delivery bag for a typical trip. Check lid clearance, whether the tabs stay closed, and whether steam or grease softens the base.',
        'path'        => '/custom-pizza-boxes-manufacturer/',
        'link'        => 'See how we manufacture pizza boxes',
    ),
);
?>

<section class="home-factory-tour" aria-labelledby="home-factory-tour-title">
    <div class="container">
        <div class="home-factory-tour__intro">
            <h2 id="home-factory-tour-title">Inside Our Paper Box Factory in Vietnam</h2>
            <address>
                <a href="<?php echo esc_url($factory_business['hasMap']); ?>">
                    <?php echo esc_html($factory_address['streetAddress'] . ', ' . $factory_address['addressRegion'] . ', Vietnam'); ?>
                </a>
            </address>
            <details class="factory-text">
                <summary>What we do in-house</summary>
                <p>VPN Paper Box is the packaging brand of <?php echo esc_html($factory_business['legalName']); ?>. At our Ho Chi Minh City factory, our team handles structural design, sampling, offset printing, die cutting, finishing, assembly, quality checks and packing in-house. <a href="<?php echo esc_url(home_url('/about/')); ?>">About VPN’s manufacturing business</a>.</p>
            </details>
        </div>

        <div class="home-factory-tour__media">
            <figure class="home-factory-tour__video">
                <div class="factory-video-frame">
                    <button class="factory-video-launch" type="button"
                        data-youtube-video-id="<?php echo esc_attr($factory_video_id); ?>"
                        aria-label="Watch the VPN Paper Box factory tour">
                        <img src="<?php echo esc_url($factory_images_url . 'anh-nha-may-2-16x9-100kb.webp'); ?>"
                            alt="" width="1280" height="720" loading="lazy" decoding="async">
                        <span class="factory-video-play" aria-hidden="true"></span>
                        <span class="factory-video-launch-label" aria-hidden="true">Watch the factory tour</span>
                    </button>
                </div>
                <figcaption>
                    <a href="<?php echo esc_url($factory_video_url); ?>" target="_blank" rel="noopener">Open the factory tour on YouTube</a>
                    <span aria-hidden="true"> · </span>
                    <a href="<?php echo esc_url(home_url('/custom-packaging-boxes-manufacturer/#manufacturing-workshop')); ?>">See printing and die-cutting equipment</a>
                </figcaption>
            </figure>

            <div class="home-factory-tour__photos">
                <figure>
                    <a class="image-link" href="<?php echo esc_url(home_url('/custom-packaging-boxes-manufacturer/#manufacturing-workshop')); ?>" aria-label="See printing and die-cutting equipment">
                        <img src="<?php echo esc_url($factory_images_url . 'anh-nha-may-1.webp'); ?>"
                            alt="VPN technician operating a Ryobi offset press at the workshop" width="1280" height="720" loading="lazy" decoding="async">
                    </a>
                    <figcaption>Offset printing</figcaption>
                </figure>
                <figure>
                    <a class="image-link" href="<?php echo esc_url($factory_business['hasMap']); ?>" aria-label="View our factory on the map">
                        <img src="<?php echo esc_url($factory_images_url . 'anh-nha-may-fly.webp'); ?>"
                            alt="Aerial view of the VPN facility and surrounding buildings" width="998" height="561" loading="lazy" decoding="async">
                    </a>
                    <figcaption>VPN facility in Ho Chi Minh City</figcaption>
                </figure>
            </div>
        </div>

        <section class="home-factory-tour__products" aria-labelledby="home-custom-boxes-title">
            <h2 id="home-custom-boxes-title">Custom Folding Cartons and Pizza Boxes</h2>
            <p>Build your quote around the box you need, then check the physical sample in your own packing or delivery process.</p>
            <div class="home-factory-tour__products-grid">
                <?php foreach ($priority_boxes as $box) : ?>
                    <article class="home-factory-tour__product compact-box">
                        <figure>
                            <a class="image-link" href="<?php echo esc_url(home_url($box['destination'])); ?>">
                                <img src="<?php echo esc_url($factory_images_url . 'category-studio-20261010/' . $box['image']); ?>"
                                    alt="<?php echo esc_attr($box['alt']); ?>" width="450" height="570" loading="lazy" decoding="async">
                            </a>
                        </figure>
                        <div class="home-factory-tour__product-intro">
                            <h3><a class="product-name" href="<?php echo esc_url(home_url($box['destination'])); ?>"><?php echo esc_html($box['title']); ?></a></h3>
                            <details class="home-factory-tour__product-details">
                                <summary>Quote &amp; sample details</summary>
                                <div class="home-factory-tour__product-details-body">
                                    <span class="design-note">Design illustration</span>
                                    <p><?php echo esc_html($box['description']); ?></p>
                                    <p><?php echo esc_html($box['options']); ?></p>
                                    <dl>
                                        <div>
                                            <dt>For your quote</dt>
                                            <dd><?php echo esc_html($box['quote']); ?></dd>
                                        </div>
                                        <div>
                                            <dt>On your sample</dt>
                                            <dd><?php echo esc_html($box['sample']); ?></dd>
                                        </div>
                                    </dl>
                                    <a href="<?php echo esc_url(home_url($box['path'])); ?>"><?php echo esc_html($box['link']); ?></a>
                                </div>
                            </details>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>
