<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();
nc_require_login();

$items = nc_get_cart_items();
$totals = nc_get_cart_totals();
$cartCount = nc_get_cart_count();

$error = null;
$selectedMethod = nc_checkout_state()['payment_method'];
$cep = $totals['cep'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedMethod = (string)($_POST['payment_method'] ?? '');
    $cep = trim((string)($_POST['cep'] ?? ''));

    nc_set_cep($cep);

    if (!$items) {
        $error = 'Seu carrinho está vazio.';
    } elseif ($cep !== '' && !preg_match('/^\d{5}-?\d{3}$/D', $cep)) {
        $error = 'Informe um CEP válido.';
    } elseif (!in_array($selectedMethod, ['cartao', 'pix'], true)) {
        $error = 'Escolha uma forma de pagamento para continuar.';
    } else {
        nc_save_checkout('payment_method', $selectedMethod);
        if ($selectedMethod === 'pix') {
            header('Location: pagamento_pix.php');
        } else {
            header('Location: pagamento_cartao.php');
        }
        exit;
    }
}

$pageTitle = 'Pagamento — NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 nc-checkout-main px-3">
    <section class="nc-checkout-panel" aria-labelledby="pay-title">
        <div class="nc-light-box mb-4">
            <h1 id="pay-title" class="nc-heading h2 text-dark mb-3">Pagamento</h1>
            <p class="fw-bold text-dark mb-3">Escolha a forma de pagamento:</p>

            <?php if ($error !== null): ?>
                <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="pagamento.php" id="ncPaymentForm">
            <?= nc_csrf_field() ?>
                <label class="nc-pay-option">
                    <span>&middot; CARTÃO (CRÉDITO/DÉBITO)</span>
                    <input type="radio" name="payment_method" value="cartao" <?= $selectedMethod === 'cartao' ? 'checked' : '' ?>>
                </label>

                <label class="nc-pay-option mb-3">
                    <span>&middot; PIX</span>
                    <input type="radio" name="payment_method" value="pix" <?= $selectedMethod === 'pix' ? 'checked' : '' ?>>
                </label>

                <p class="small text-secondary mb-0">Em breve com novos métodos de pagamento.</p>
            </form>
        </div>

        <div class="mb-4">
            <h2 class="h5 fw-bold text-white mb-2">Informações da compra:</h2>

            <?php if (empty($items)): ?>
                <p class="small nc-text-muted mb-3">
                    Itens, entrega e valores serão apresentados aqui após a definição do pedido.
                </p>
            <?php else: ?>
                <ul class="list-unstyled small nc-text-muted mb-3">
                    <?php foreach ($items as $item): ?>
                        <li class="d-flex justify-content-between py-1">
                            <span><?= (int)$item['quantity'] ?>x <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($item['size'], ENT_QUOTES, 'UTF-8') ?>)</span>
                            <span><?= htmlspecialchars(nc_format_brl((float)$item['price'] * (int)$item['quantity']), ENT_QUOTES, 'UTF-8') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center fw-bold text-white mb-2">
                <span>Total do pedido</span>
                <span><?= $totals['has_items'] ? htmlspecialchars(nc_format_brl($totals['total']), ENT_QUOTES, 'UTF-8') : '&mdash;' ?></span>
            </div>

            <p class="small nc-text-muted mb-0">
                <?= $totals['has_items'] ? 'Confira seus itens e informe o CEP abaixo.' : 'Dados de referência não informados.' ?>
            </p>
        </div>

        <div class="mb-4">
            <label for="ncPayCep" class="nc-label">CEP</label>
            <input type="text"
                   id="ncPayCep"
                   name="cep"
                   form="ncPaymentForm"
                   class="form-control nc-input"
                   data-nc-mask="cep"
                   value="<?= htmlspecialchars($cep, ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Informe o CEP"
                   maxlength="9">
        </div>

        <div class="d-grid">
            <button type="submit" form="ncPaymentForm" class="btn btn-nc-gold">Continuar</button>
        </div>
    </section>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>