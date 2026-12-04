<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';
require_once __DIR__ . '/../components/product_card.php';

nc_ensure_session();
$cartCount = nc_get_cart_count();

$query = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['categoria'] ?? 'tudo'));
$allowedCategories = [
    'tudo' => 'Tudo',
    'camisas' => 'Camisas',
    'calcados' => 'Tênis',
    'bermudas' => 'Bermudas',
];
if (!array_key_exists($category, $allowedCategories)) {
    $category = 'tudo';
}

$results = nc_search_products($query, $category);

$pageTitle = 'Buscar Produtos — NuCorre';
$basePath = '../';
$activeNav = 'buscar';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 py-4 py-md-5">
    <div class="nc-container">
        <section aria-labelledby="search-title">
            <h1 id="search-title" class="fs-4 fw-bold nc-text-yellow mb-1">
                Pesquisar produtos da sua preferência
            </h1>
            <p class="nc-text-orange mb-4">Um catálogo mais completo!</p>

            <form method="GET" action="buscar.php" id="ncSearchForm" class="mb-4" role="search">
                <input type="hidden" name="categoria" value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>">
                <label for="ncSearchInput" class="visually-hidden">O que você procura?</label>
                <input type="search"
                       id="ncSearchInput"
                       name="q"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="O que você procura?">
                <button type="submit" class="visually-hidden">Buscar</button>
            </form>

            <!-- Category Filter Buttons -->
            <div class="row g-2 mb-4" role="group" aria-label="Filtrar por categoria">
                <?php foreach ($allowedCategories as $slug => $label): ?>
                    <div class="col-6 col-md-3">
                        <a href="buscar.php?categoria=<?= urlencode($slug) ?>&q=<?= urlencode($query) ?>"
                           class="btn btn-nc-filter w-100 <?= $category === $slug ? 'active' : '' ?>"
                           <?= $category === $slug ? 'aria-current="true"' : '' ?>>
                            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Results Grid -->
            <?php if (empty($results)): ?>
                <div class="text-center py-5">
                    <p class="fs-5 fw-semibold mb-2">Nenhum produto encontrado para sua busca.</p>
                    <p class="nc-text-muted small mb-4">Tente buscar por outro termo ou visualize todos os itens do catálogo.</p>
                    <a href="buscar.php?categoria=tudo" class="btn btn-nc-primary">Ver todos os produtos</a>
                </div>
            <?php else: ?>
                <div class="row g-4 nc-search-grid" id="ncSearchGrid">
                    <?php foreach ($results as $product): ?>
                        <div class="col-12 col-sm-6 col-md-4 nc-search-item"
                             data-name="<?= htmlspecialchars(mb_strtolower($product['name'] . ' ' . $product['brand'], 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>">
                            <?php nc_render_product_card($product, '../', '4 / 3', true, 'start'); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>
