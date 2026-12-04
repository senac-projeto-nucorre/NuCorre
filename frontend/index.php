<?php
require_once __DIR__ . '/../backend/services/cart_service.php';
require_once __DIR__ . '/components/product_card.php';

nc_ensure_session();
$cartCount = nc_get_cart_count();
$sections = nc_get_home_sections();

$carouselSlides = [
    ['image' => 'assets/images/carrossel.svg', 'alt' => 'NuCorre — Vista o seu melhor. Corra mais longe.'],
    ['image' => 'assets/images/08_carrosel_limites_1280x400.svg', 'alt' => 'NuCorre — Supere seus limites'],
    ['image' => 'assets/images/09_carrossel_qualidade_1280x400.svg', 'alt' => 'NuCorre — Qualidade e conforto'],
    ['image' => 'assets/images/10_carrossel_movimento_1280x400.svg', 'alt' => 'NuCorre — Performance em movimento'],
];

$pageTitle = 'NuCorre — Início';
$basePath = '';
$activeNav = 'inicio';

require __DIR__ . '/components/head.php';
require __DIR__ . '/components/navbar.php';
?>

<main class="flex-grow-1">
    <h1 class="visually-hidden">NuCorre — Vista o seu melhor</h1>

    <!-- Hero Carousel (full-bleed like the prototype) -->
    <section aria-label="Destaques principais">
        <div id="ncHeroCarousel" class="carousel slide nc-hero-wrapper" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php foreach ($carouselSlides as $index => $slide): ?>
                    <button type="button"
                            data-bs-target="#ncHeroCarousel"
                            data-bs-slide-to="<?= $index ?>"
                            class="<?= $index === 0 ? 'active' : '' ?>"
                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                            aria-label="Slide <?= $index + 1 ?>"></button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php foreach ($carouselSlides as $index => $slide): ?>
                    <div class="carousel-item nc-hero-slide <?= $index === 0 ? 'active' : '' ?>">
                        <a href="pages/buscar.php" class="d-block">
                            <img src="<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($slide['alt'], ENT_QUOTES, 'UTF-8') ?>">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#ncHeroCarousel" data-bs-slide="prev" aria-label="Slide anterior">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#ncHeroCarousel" data-bs-slide="next" aria-label="Próximo slide">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </section>

    <div class="nc-container">
        <div class="d-flex flex-column gap-4 gap-lg-5 py-4 py-lg-5">

            <!-- Campaign banner -->
            <section aria-label="Campanha NuCorre">
                <a href="pages/buscar.php?categoria=tudo" class="nc-banner-link">
                    <img src="assets/images/nu_corre_banner.svg.svg"
                         alt="NuCorre — Vista o seu melhor. Corra mais longe."
                         loading="lazy">
                </a>
            </section>

            <!-- Product Row 1 -->
            <section aria-label="Produtos em destaque">
                <div class="row g-3">
                    <?php foreach ($sections['top_row'] as $product): ?>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <?php nc_render_product_card($product, '', '1 / 1', false, 'center'); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Lifestyle banner -->
            <section aria-label="NuCorre com você">
                <a href="pages/buscar.php?categoria=tudo" class="nc-banner-link">
                    <img src="assets/images/com_voce.svg.svg"
                         alt="NuCorre — com você em cada treino"
                         loading="lazy">
                </a>
            </section>

            <!-- 2x2 Showcase Grid -->
            <section aria-label="Coleções por categoria">
                <div class="row g-2">
                    <?php foreach ($sections['showcase_grid'] as $item): ?>
                        <div class="col-6">
                            <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                               class="nc-frame"
                               style="aspect-ratio: 16 / 9;">
                                <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8') ?>"
                                     loading="lazy">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Product Row 2 -->
            <section aria-label="Agasalhos e jaquetas">
                <div class="row g-3">
                    <?php foreach ($sections['jackets_row'] as $product): ?>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <?php nc_render_product_card($product, '', '16 / 10', false, 'center'); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

        </div>
    </div>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/components/footer.php';
?>
