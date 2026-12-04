<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();

$feedback = $_SESSION['nc_cart_feedback'] ?? null;
unset($_SESSION['nc_cart_feedback']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    nc_require_login();
    $action = (string)($_POST['action'] ?? 'update_cep');

    if ($action === 'update_qty') {
        $key = (string)($_POST['key'] ?? '');
        $qty = (int)($_POST['quantity'] ?? 1);
        $res = nc_update_cart_quantity($key, $qty);
        $feedback = ['type' => $res['ok'] ? 'success' : 'error', 'text' => $res['message']];
    } elseif ($action === 'remove_item') {
        $key = (string)($_POST['key'] ?? '');
        $res = nc_remove_from_cart($key);
        $feedback = ['type' => $res['ok'] ? 'success' : 'error', 'text' => $res['message']];
    } elseif ($action === 'update_cep') {
        $cep = trim((string)($_POST['cep'] ?? ''));
        nc_set_cep($cep);
        if ($cep !== '' && !preg_match('/^\d{5}-?\d{3}$/', $cep)) {
            $feedback = ['type' => 'error', 'text' => 'Informe um CEP válido no formato 00000-000.'];
        } else {
            $feedback = ['type' => 'success', 'text' => 'CEP atualizado para cálculo de entrega.'];
        }
    } elseif ($action === 'checkout') {
        $cep = trim((string)($_POST['cep'] ?? ''));
        if ($cep !== '' && !preg_match('/^\d{5}-?\d{3}$/D', $cep)) {
            $feedback = ['type' => 'error', 'text' => 'Informe um CEP válido no formato 00000-000.'];
        } else {
            nc_set_cep($cep);
            if (!nc_get_cart_items()) {
                $feedback = ['type' => 'error', 'text' => 'Selecione ao menos um produto antes de finalizar a compra.'];
            } else {
                header('Location: pagamento.php', true, 303);
                exit;
            }
        }
    }
    if ($feedback !== null) $_SESSION['nc_cart_feedback'] = $feedback;
    header('Location: carrinho.php', true, 303);
    exit;
}

$items = nc_get_cart_items();
$totals = nc_get_cart_totals();
$cartCount = nc_get_cart_count();

$pageTitle = 'Seu Carrinho — NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 py-4 py-md-5">
    <div class="nc-container">
        <?php if ($feedback !== null): ?>
            <div class="alert <?= $feedback['type'] === 'success' ? 'nc-alert-success' : 'nc-alert-error' ?> py-2 px-3 small mb-4" role="alert">
                <?= htmlspecialchars($feedback['text'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="row g-4 align-items-start">
            <!-- Left Column: Cart Box + CEP -->
            <div class="col-12 col-lg-8">
                <section class="nc-cart-panel mb-4" aria-labelledby="cart-heading">
                    <?php if (empty($items)): ?>
                        <h1 id="cart-heading" class="nc-cart-heading mb-2">Seu carrinho está vazio :(</h1>
                        <p class="nc-cart-subtitle mb-2">Nenhum produto selecionado</p>
                        <p class="nc-text-muted small mb-0">Selecione um produto.</p>
                    <?php else: ?>
                        <h1 id="cart-heading" class="nc-cart-heading mb-1">Seu carrinho</h1>
                        <p class="nc-cart-subtitle mb-4">Produtos selecionados</p>

                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($items as $item): ?>
                                <div class="nc-cart-item d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="produto.php?id=<?= (int)$item['product_id'] ?>" class="nc-frame flex-shrink-0" style="width: 78px; height: 78px;">
                                            <img src="../<?= htmlspecialchars(ltrim((string)$item['image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                                 alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                                        </a>
                                        <div>
                                            <a href="produto.php?id=<?= (int)$item['product_id'] ?>" class="fw-bold text-decoration-none d-block">
                                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                            <span class="small nc-text-muted d-block">
                                                Tamanho: <?= htmlspecialchars($item['size'], ENT_QUOTES, 'UTF-8') ?> &middot;
                                                Cor: <?= htmlspecialchars($item['color'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                            <span class="small fw-semibold nc-text-yellow">
                                                <?= htmlspecialchars(nc_format_brl((float)$item['price']), ENT_QUOTES, 'UTF-8') ?> un.
                                            </span>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <form method="POST" action="carrinho.php" class="d-inline-flex align-items-center gap-1">
            <?= nc_csrf_field() ?>
                                            <input type="hidden" name="action" value="update_qty">
                                            <input type="hidden" name="key" value="<?= htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" name="quantity" value="<?= (int)$item['quantity'] - 1 ?>" class="nc-cart-qty" aria-label="Diminuir quantidade">-</button>
                                            <span class="px-2 fw-bold"><?= (int)$item['quantity'] ?></span>
                                            <button type="submit" name="quantity" value="<?= (int)$item['quantity'] + 1 ?>" class="nc-cart-qty" aria-label="Aumentar quantidade">+</button>
                                        </form>

                                        <span class="nc-cart-price ms-2" style="min-width: 82px; text-align: right;">
                                            <?= htmlspecialchars(nc_format_brl((float)$item['price'] * (int)$item['quantity']), ENT_QUOTES, 'UTF-8') ?>
                                        </span>

                                        <form method="POST" action="carrinho.php" class="d-inline">
            <?= nc_csrf_field() ?>
                                            <input type="hidden" name="action" value="remove_item">
                                            <input type="hidden" name="key" value="<?= htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn btn-sm btn-link nc-text-muted text-decoration-none fw-bold" title="Remover item" aria-label="Remover item">&times;</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- CEP para entrega -->
                <form method="POST" action="carrinho.php" id="ncCartCepForm">
                    <?= nc_csrf_field() ?>
                    <button type="submit" name="action" value="update_cep" hidden>Calcular CEP</button>
                    <label for="ncCartCep" class="nc-label">CEP para entrega</label>
                    <input type="text"
                           id="ncCartCep"
                           name="cep"
                           class="form-control nc-input"
                           data-nc-mask="cep"
                           value="<?= htmlspecialchars($totals['cep'], ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="INFORME O CEP"
                           maxlength="9">
                </form>
            </div>

            <!-- Right Column: Resumo da compra -->
            <div class="col-12 col-lg-4">
                <aside class="nc-cart-panel nc-cart-summary" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="nc-cart-heading mb-3">Resumo da compra</h2>

                    <p class="nc-cart-text fw-semibold mb-2">Itens do pedido</p>

                    <div class="d-flex justify-content-between small mb-1">
                        <span>Subtotal</span>
                        <span><?= $totals['has_items'] ? htmlspecialchars(nc_format_brl($totals['subtotal']), ENT_QUOTES, 'UTF-8') : '&mdash;' ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Entrega</span>
                        <span><?= $totals['has_items'] ? htmlspecialchars(nc_format_brl($totals['shipping']), ENT_QUOTES, 'UTF-8') : '&mdash;' ?></span>
                    </div>
                    <div class="d-flex justify-content-between small fw-bold mb-4 pt-1 border-top">
                        <span>Total</span>
                        <span><?= $totals['has_items'] ? htmlspecialchars(nc_format_brl($totals['total']), ENT_QUOTES, 'UTF-8') : '&mdash;' ?></span>
                    </div>

                    <h3 class="h6 fw-bold mb-2">Forma de pagamento</h3>
                    <p class="nc-cart-text small mb-4">
                        <?= $totals['has_items'] ? 'Escolha o método de pagamento.' : 'Opções de pagamento a validar.' ?>
                    </p>

                    <div class="d-grid mb-3">
                        <button type="submit" form="ncCartCepForm" name="action" value="checkout" class="btn btn-nc-dark">Finalizar a compra</button>
                    </div>

                    <p class="small nc-text-orange mb-0">Nucorre junto com você.</p>
                </aside>
            </div>
        </div>
    </div>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>