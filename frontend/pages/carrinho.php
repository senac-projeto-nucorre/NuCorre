<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();

$feedback = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'update_qty') {
        $key = (string)($_POST['key'] ?? '');
        $qty = (int)($_POST['quantity'] ?? 1);
        $res = nc_update_cart_quantity($key, $qty);
        $feedback = ['type' => $res['ok'] ? 'success' : 'error', 'text' => $res['message']];
    } elseif ($action === 'remove_item') {
        $key = (string)($_POST['key'] ?? '');
        nc_remove_from_cart($key);
        $feedback = ['type' => 'success', 'text' => 'Produto removido do carrinho.'];
    } elseif ($action === 'update_cep') {
        $cep = trim((string)($_POST['cep'] ?? ''));
        nc_set_cep($cep);
        if ($cep !== '' && !preg_match('/^\d{5}-?\d{3}$/', $cep)) {
            $feedback = ['type' => 'error', 'text' => 'Informe um CEP válido no formato 00000-000.'];
        } else {
            $feedback = ['type' => 'success', 'text' => 'CEP atualizado para cálculo de entrega.'];
        }
    } elseif ($action === 'checkout') {
        if (isset($_POST['cep'])) {
            nc_set_cep((string)$_POST['cep']);
        }
        $items = nc_get_cart_items();
        if (empty($items)) {
            $feedback = ['type' => 'error', 'text' => 'Selecione ao menos um produto antes de finalizar a compra.'];
        } else {
            header('Location: pagamento.php');
            exit;
        }
    }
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
    <div class="container">
        <?php if ($feedback !== null): ?>
            <div class="alert <?= $feedback['type'] === 'success' ? 'nc-alert-success' : 'nc-alert-error' ?> py-2 px-3 small mb-4" role="alert">
                <?= htmlspecialchars($feedback['text'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="row g-4 align-items-start">
            <!-- Left Column: Cart Box + CEP -->
            <div class="col-12 col-lg-8">
                <section class="nc-white-box mb-4" style="min-height: 290px;" aria-labelledby="cart-heading">
                    <?php if (empty($items)): ?>
                        <h1 id="cart-heading" class="h4 fw-bold mb-2">Seu carrinho está vazio :(</h1>
                        <p class="fw-semibold mb-2">Nenhum produto selecionado</p>
                        <p class="text-secondary small mb-4">Selecione um produto.</p>
                        <a href="buscar.php" class="btn btn-nc-primary btn-sm">Explorar produtos</a>
                    <?php else: ?>
                        <h1 id="cart-heading" class="h4 fw-bold mb-1">Seu carrinho</h1>
                        <p class="fw-semibold text-secondary mb-4">Produtos selecionados</p>

                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($items as $item): ?>
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="produto.php?id=<?= (int)$item['product_id'] ?>" class="nc-frame flex-shrink-0" style="width: 78px; height: 78px;">
                                            <img src="../<?= htmlspecialchars(ltrim((string)$item['image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                                 alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                                        </a>
                                        <div>
                                            <a href="produto.php?id=<?= (int)$item['product_id'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                            <span class="small text-secondary d-block">
                                                Tamanho: <?= htmlspecialchars($item['size'], ENT_QUOTES, 'UTF-8') ?> &middot;
                                                Cor: <?= htmlspecialchars($item['color'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                            <span class="small fw-semibold text-dark">
                                                <?= htmlspecialchars(nc_format_brl((float)$item['price']), ENT_QUOTES, 'UTF-8') ?> un.
                                            </span>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <form method="POST" action="carrinho.php" class="d-inline-flex align-items-center gap-1">
                                            <input type="hidden" name="action" value="update_qty">
                                            <input type="hidden" name="key" value="<?= htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" name="quantity" value="<?= (int)$item['quantity'] - 1 ?>" class="btn btn-sm btn-outline-dark" aria-label="Diminuir quantidade">-</button>
                                            <span class="px-2 fw-bold"><?= (int)$item['quantity'] ?></span>
                                            <button type="submit" name="quantity" value="<?= (int)$item['quantity'] + 1 ?>" class="btn btn-sm btn-outline-dark" aria-label="Aumentar quantidade">+</button>
                                        </form>

                                        <span class="fw-bold text-dark ms-2" style="min-width: 82px; text-align: right;">
                                            <?= htmlspecialchars(nc_format_brl((float)$item['price'] * (int)$item['quantity']), ENT_QUOTES, 'UTF-8') ?>
                                        </span>

                                        <form method="POST" action="carrinho.php" class="d-inline">
                                            <input type="hidden" name="action" value="remove_item">
                                            <input type="hidden" name="key" value="<?= htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none fw-bold" title="Remover item" aria-label="Remover item">&times;</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- CEP para entrega -->
                <form method="POST" action="carrinho.php">
                    <input type="hidden" name="action" value="update_cep">
                    <label for="ncCartCep" class="nc-label">CEP para entrega</label>
                    <div class="input-group">
                        <input type="text"
                               id="ncCartCep"
                               name="cep"
                               class="form-control nc-input"
                               data-nc-mask="cep"
                               value="<?= htmlspecialchars($totals['cep'], ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="INFORME O CEP"
                               maxlength="9">
                        <button type="submit" class="btn btn-nc-gold px-4">Calcular</button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Resumo da compra -->
            <div class="col-12 col-lg-4">
                <aside class="nc-light-box" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="h5 fw-bold mb-3">Resumo da compra</h2>

                    <p class="small fw-semibold mb-2">Itens do pedido</p>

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
                    <p class="small text-secondary mb-4">
                        <?= $totals['has_items'] ? 'Escolha o método de pagamento.' : 'Opções de pagamento a validar.' ?>
                    </p>

                    <form method="POST" action="carrinho.php">
                        <input type="hidden" name="action" value="checkout">
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-nc-dark">Finalizar a compra</button>
                        </div>
                    </form>

                    <p class="small text-secondary mb-0">Nucorre junto com você.</p>
                </aside>
            </div>
        </div>
    </div>
</main>

<?php
$centeredFooter = true;
require __DIR__ . '/../components/footer.php';
?>
