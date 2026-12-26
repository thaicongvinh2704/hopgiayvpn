<?php
defined('ABSPATH') || exit;
$profile = $args['category_buying_profile'];
$selection_id = $profile['selection_id'] ?? 'box-styles';
$sample_id = $profile['sample_id'] ?? 'sample-approval';
$order_id = $profile['order_id'] ?? 'box-quote';
$faq_id = $profile['faq_id'] ?? 'faq';
$quote_url = $args['archive_primary_cta']['url'];
$quote_label = $args['archive_primary_cta']['label'];
[$image, $alt, $caption] = $profile['image'];
$image_path = '/assets/images/category-workbench/' . $image . '.webp';
?>
<div class="vpn-category-buying">
    <section class="vpn-category-buying__section" id="<?php echo esc_attr($selection_id); ?>" aria-labelledby="<?php echo esc_attr($selection_id . '-title'); ?>">
        <div class="container">
            <h2 id="<?php echo esc_attr($selection_id . '-title'); ?>"><?php echo esc_html($profile['selection']); ?></h2>
            <p class="vpn-category-buying__intro"><?php echo esc_html($profile['recommendation']); ?></p>
            <div class="vpn-category-buying__options<?php echo count($profile['options']) > 3 ? ' vpn-category-buying__options--wide' : ''; ?>">
                <?php foreach ($profile['options'] as $option) : ?>
                    <?php
                    [$label, $description] = $option;
                    $reference = !empty($option[2]) ? get_page_by_path($option[2], OBJECT, 'product') : null;
                    ?>
                    <article>
                        <h3><?php echo esc_html($label); ?></h3>
                        <p><?php echo esc_html($description); ?></p>
                        <?php if ($reference && 'publish' === $reference->post_status) : ?>
                            <a href="<?php echo esc_url(get_permalink($reference)); ?>" aria-label="<?php echo esc_attr('View ' . $label . ' example'); ?>">View box example <span aria-hidden="true">→</span></a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php custom_box_render_factory_gallery($quote_url); ?>

    <section class="vpn-category-buying__section" id="<?php echo esc_attr($sample_id); ?>" aria-labelledby="<?php echo esc_attr($sample_id . '-title'); ?>">
        <div class="container">
            <h2 id="<?php echo esc_attr($sample_id . '-title'); ?>"><?php echo esc_html($profile['sample']); ?></h2>
            <?php if (!empty($profile['sample_intro'])) : ?>
                <p<?php if (!empty($profile['sample_anchor'])) { printf(' id="%s"', esc_attr($profile['sample_anchor'])); } ?> class="vpn-category-buying__intro"><?php echo esc_html($profile['sample_intro']); ?></p>
            <?php endif; ?>
            <div class="vpn-category-buying__sample">
                <?php if (is_readable(get_template_directory() . $image_path)) : ?>
                    <figure>
                        <img src="<?php echo esc_url(get_template_directory_uri() . $image_path); ?>" alt="<?php echo esc_attr($alt); ?>" width="1200" height="900" loading="lazy" decoding="async">
                        <figcaption><?php echo esc_html($caption); ?></figcaption>
                    </figure>
                <?php endif; ?>
                <ol>
                    <?php foreach ($profile['checks'] as [$label, $description]) : ?>
                        <li><h3><?php echo esc_html($label); ?></h3><p><?php echo esc_html($description); ?></p></li>
                    <?php endforeach; ?>
                </ol>
            </div>
            <?php if (!empty($profile['reference'])) : ?>
                <p class="vpn-category-buying__reference">
                    <a href="<?php echo esc_url($profile['reference'][1]); ?>"><?php echo esc_html($profile['reference'][0]); ?> <span aria-hidden="true">↗</span></a>
                </p>
            <?php endif; ?>
            <?php if (!empty($profile['sample_links'])) : ?>
                <ul class="vpn-category-buying__resources">
                    <?php foreach ($profile['sample_links'] as [$label, $url]) : ?>
                        <li><a href="<?php echo esc_url(str_starts_with($url, '/') ? home_url($url) : $url); ?>"><?php echo esc_html($label); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>

    <section class="vpn-category-buying__section vpn-category-buying__order" id="<?php echo esc_attr($order_id); ?>" aria-labelledby="<?php echo esc_attr($order_id . '-title'); ?>">
        <div class="container">
            <h2 id="<?php echo esc_attr($order_id . '-title'); ?>"><?php echo esc_html($profile['order']); ?></h2>
            <div class="vpn-category-buying__order-grid">
                <div>
                    <h3>What to send</h3>
                    <p><?php echo esc_html($profile['brief']); ?></p>
                    <h3>What to compare in the quote</h3>
                    <p><?php echo esc_html($profile['cost']); ?></p>
                </div>
                <div class="vpn-category-buying__timing">
                    <h3>Minimum order and timing</h3>
                    <dl>
                        <div><dt>General starting MOQ</dt><dd>1,000 units</dd></div>
                        <div><dt>Sample planning range</dt><dd>7–15 days</dd></div>
                        <div><dt>Production after sample approval</dt><dd>7–45 days</dd></div>
                    </dl>
                    <p>Ask us to confirm the minimum for your structure and quantity by size and artwork. Confirm the order schedule and freight transit separately in your quote.</p>
                </div>
            </div>
            <a class="btn-primary vpn-category-buying__cta" href="<?php echo esc_url($quote_url); ?>"><?php echo esc_html($quote_label); ?> <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section class="vpn-category-buying__section vpn-category-buying__faq" id="<?php echo esc_attr($faq_id); ?>" aria-labelledby="<?php echo esc_attr($faq_id . '-title'); ?>">
        <div class="container">
            <h2 id="<?php echo esc_attr($faq_id . '-title'); ?>"><?php echo esc_html($profile['label'] . ' FAQs'); ?></h2>
            <?php foreach ($profile['faq'] as [$question, $answer]) : ?>
                <details><summary><?php echo esc_html($question); ?></summary><p><?php echo esc_html($answer); ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>
</div>
