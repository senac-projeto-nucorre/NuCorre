<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 9;
$product = nc_get_product_by_id($productId);

$feedback = $_SESSION['nc_product_feedback'][$productId] ?? null;
unset($_SESSION['nc_product_feedback'][$productId]);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product !== null) {
    nc_require_login();
    $action = (string)($_POST['action'] ?? 'add');
    $variationId = (int)($_POST['variation_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    $result = nc_add_to_cart((int)$product['id'], $variationId, $quantity);
    if ($result['ok'] && $action === 'buy') {
        header('Location: carrinho.php');
        exit;
    }

    $_SESSION['nc_product_feedback'][$productId] = [
        'type' => $result['ok'] ? 'success' : 'error',
        'text' => $result['message'],
    ];
    header('Location: produto.php?id=' . $productId, true, 303);
    exit;
}

$cartCount = nc_get_cart_count();
$relatedProducts = $product ? nc_get_related_products((int)$product['id']) : [];

$defaultVariation = null;
if ($product && !empty($product['variations'])) {
    foreach ($product['variations'] as $v) {
        if ((int)$v['stock'] > 0) {
            $defaultVariation = $v;
            break;
        }
    }
    if ($defaultVariation === null) {
        $defaultVariation = $product['variations'][0];
    }
}

$pageTitle = ($product ? $product['name'] : 'Produto') . ' — NuCorre';
$basePath = '../';
$activeNav = 'produtos';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 py-4 py-md-5">
    <div class="nc-container">
        <?php if ($product === null): ?>
            <div class="nc-auth-card mx-auto text-center">
                <h1 class="nc-heading nc-text-yellow fs-2 mb-3">Produto indisponível</h1>
                <p class="nc-text-muted mb-4">Não encontramos o produto solicitado.</p>
                <a href="buscar.php" class="btn btn-nc-primary">Voltar ao catálogo</a>
            </div>
        <?php else: ?>
            <?php if ($feedback !== null): ?>
                <div class="alert <?= $feedback['type'] === 'success' ? 'nc-alert-success' : 'nc-alert-error' ?> d-flex justify-content-between align-items-center mb-4" role="alert">
                    <span><?= htmlspecialchars($feedback['text'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php if ($feedback['type'] === 'success'): ?>
                        <a href="carrinho.php" class="btn btn-sm btn-nc-primary ms-3">Ver carrinho</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Main Product Section -->
            <section class="row g-4 align-items-start mb-5">
                <div class="col-12 col-lg-8">
                    <div class="nc-detail-image-box">
                        <img src="../<?= htmlspecialchars(ltrim((string)$product['image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <h1 class="fw-bold nc-text-yellow fs-2 mb-2">
                        <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                    </h1>

                    <p class="fs-4 fw-semibold nc-text-yellow mb-4">
                        <?= htmlspecialchars(nc_format_brl((float)$product['price']), ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <div class="mb-3">
                        <h2 class="h6 nc-text-orange fw-bold mb-1">Descrição do produto:</h2>
                        <p class="small nc-text-muted mb-0">
                            <?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>

                    <form method="POST" action="produto.php?id=<?= (int)$product['id'] ?>">
            <?= nc_csrf_field() ?>
                        <input type="hidden" name="variation_id" id="ncSelectedVariationId" value="<?= (int)($defaultVariation['id'] ?? 0) ?>">
                        <input type="hidden" name="quantity" value="1">

                        <div class="mb-4">
                            <h2 class="h6 nc-text-orange fw-bold mb-2">Variações e disponibilidade:</h2>
                            <?php if (!empty($product['variations'])): ?>
                                <div class="d-flex flex-wrap gap-2 mb-2" role="group" aria-label="Escolha o tamanho">
                                    <?php foreach ($product['variations'] as $var): ?>
                                        <?php
                                        $isSelected = $defaultVariation && (int)$defaultVariation['id'] === (int)$var['id'];
                                        $hasStock = (int)$var['stock'] > 0;
                                        ?>
                                        <button type="button"
                                                class="nc-size-btn <?= $isSelected ? 'active' : '' ?>"
                                                data-variation-id="<?= (int)$var['id'] ?>"
                                                data-stock="<?= (int)$var['stock'] ?>"
                                                data-color="<?= htmlspecialchars($var['color'], ENT_QUOTES, 'UTF-8') ?>"
                                                <?= $hasStock ? '' : 'disabled' ?>>
                                            <?= htmlspecialchars($var['size'], ENT_QUOTES, 'UTF-8') ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <p class="small nc-text-muted mb-0" id="ncStockText">
                                    <?php if ($defaultVariation && (int)$defaultVariation['stock'] > 0): ?>
                                        Cor: <?= htmlspecialchars($defaultVariation['color'], ENT_QUOTES, 'UTF-8') ?> &middot;
                                        <?= (int)$defaultVariation['stock'] ?> unidades disponíveis em estoque.
                                    <?php else: ?>
                                        Produto temporariamente sem estoque.
                                    <?php endif; ?>
                                </p>
                            <?php else: ?>
                                <p class="small nc-text-muted mb-0">Atributos e opções de seleção indisponíveis.</p>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="action" value="buy" class="btn btn-nc-primary"
                                    <?= ($defaultVariation && (int)$defaultVariation['stock'] > 0) ? '' : 'disabled' ?>>
                                Comprar
                            </button>
                            <button type="submit" name="action" value="add" class="btn btn-nc-gold"
                                    <?= ($defaultVariation && (int)$defaultVariation['stock'] > 0) ? '' : 'disabled' ?>>
                                Adicionar ao carrinho
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Info & Complementary Info Cards -->
            <section class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <div class="nc-info-box">
                        <h2 class="mb-2">Informações do produto</h2>
                        <p>
                            <?= htmlspecialchars($product['info'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="nc-info-box">
                        <h2 class="mb-2">Informações complementares</h2>
                        <p>
                            <?= htmlspecialchars($product['extra_info'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
            </section>

            <!-- Related Products Row -->
            <section aria-label="Produtos relacionados">
                <div class="row g-3">
                    <?php foreach ($relatedProducts as $rel): ?>
                        <div class="col-12 col-sm-4">
                            <a href="produto.php?id=<?= (int)$rel['id'] ?>" class="nc-frame" style="aspect-ratio: 4 / 3;" title="<?= htmlspecialchars($rel['name'], ENT_QUOTES, 'UTF-8') ?>">
                                <img src="../<?= htmlspecialchars(ltrim((string)$rel['image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($rel['name'], ENT_QUOTES, 'UTF-8') ?>"
                                     loading="lazy">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>