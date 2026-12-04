<?php
/**
 * Renders a product card matching the NuCorre visual prototypes.
 *
 * @param array  $product   Product array from catalog_service
 * @param string $basePath  '' or '../'
 * @param string $ratio     CSS aspect ratio e.g. '1 / 1', '4 / 3' or '16 / 10'
 * @param bool   $showPrice When false, only the product name is rendered
 * @param string $align     'start' (default) or 'center'
 */
function nc_render_product_card(
    array $product,
    string $basePath = '',
    string $ratio = '1 / 1',
    bool $showPrice = true,
    string $align = 'start'
): void {
    $href = $basePath . 'pages/produto.php?id=' . (int)$product['id'];
    $imgSrc = $basePath . ltrim((string)$product['image'], '/');
    $priceStr = nc_format_brl((float)$product['price']);
    $centered = $align === 'center';
    ?>
    <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"
       class="nc-product-card<?= $centered ? ' nc-product-card--center' : '' ?> h-100">
        <div class="nc-frame" style="aspect-ratio: <?= htmlspecialchars($ratio, ENT_QUOTES, 'UTF-8') ?>;">
            <img src="<?= htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') ?>"
                 alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                 loading="lazy">
        </div>
        <div class="nc-product-meta">
            <div class="nc-product-title"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php if ($showPrice): ?>
                <div class="nc-product-price"><?= htmlspecialchars($priceStr, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>
    </a>
    <?php
}
