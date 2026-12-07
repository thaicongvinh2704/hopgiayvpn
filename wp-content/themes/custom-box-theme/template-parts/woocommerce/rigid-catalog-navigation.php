<?php
/** Catalog examples that illustrate three rigid-box opening styles. */
defined('ABSPATH') || exit;

$term = $args['current_term'];
$links = array();
foreach ($args['examples'] as $slug => $example) {
    $url = custom_box_rigid_catalog_example_url($slug, (int) $term->term_id);
    if ($url) {
        $links[] = array($example['label'], $example['detail'], $url);
    }
}
if (!$links) {
    return;
}
?>
<nav class="vpn-rigid-style-links" aria-label="Rigid box examples by opening style">
    <?php foreach ($links as [$label, $detail, $url]) : ?>
        <a href="<?php echo esc_url($url); ?>">
            <span>
                <strong><?php echo esc_html($label); ?></strong>
                <small><?php echo esc_html($detail); ?></small>
            </span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    <?php endforeach; ?>
</nav>
