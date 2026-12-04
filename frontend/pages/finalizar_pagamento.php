<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();
nc_require_login();

$feedback = null;
$completed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cardNumber = preg_replace('/\D+/', '', (string)($_POST['numero_cartao'] ?? ''));
    $cardName = trim((string)($_POST['nome_impresso'] ?? ''));
    $expiry = trim((string)($_POST['validade'] ?? ''));
    $cvv = preg_replace('/\D+/', '', (string)($_POST['cvv'] ?? ''));
    $installments = (int)($_POST['parcelas'] ?? 0);

    if (strlen($cardNumber) < 13 || $cardName === '' || !preg_match('/^\d{2}\/\d{2}$/', $expiry) || strlen($cvv) < 3 || $installments < 1 || $installments > 12) {
        $feedback = [
            'type' => 'error',
            'text' => 'Verifique os dados do cartão e informe a quantidade de parcelas (1 a 12).',
        ];
    } else {
        // Card numbers and CVV are never persisted
        $result = nc_place_order('cartao', $installments);
        $completed = $result['ok'];
        if (!$completed) $feedback = ['type'=>'error','text'=>$result['message']];
    }
}

$cartCount = nc_get_cart_count();

$pageTitle = 'Finalizar Pagamento — NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 nc-checkout-main px-3">
    <section class="nc-checkout-panel" aria-labelledby="card-finish-title">
        <?php if ($completed): ?>
            <div class="nc-light-box text-center">
                <h1 id="card-finish-title" class="nc-heading h2 text-dark mb-3">Compra finalizada!</h1>
                <p class="text-secondary small mb-4">
                    Pedido #<?= (int)$result['id'] ?> registrado. Pagamento demonstrativo, aguardando confirmação.
                </p>
                <a href="../index.php" class="btn btn-nc-gold w-100">Continuar comprando</a>
            </div>
        <?php else: ?>
            <h1 id="card-finish-title" class="h4 fw-bold text-white mb-4">
                Simulação: use apenas dados fictícios de cartão:
            </h1>

            <?php if ($feedback !== null): ?>
                <div class="alert nc-alert-error py-2 px-3 small mb-3" role="alert">
                    <?= htmlspecialchars($feedback['text'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="finalizar_pagamento.php" novalidate autocomplete="off">
            <?= nc_csrf_field() ?>
                <div class="mb-3">
                    <label for="numero_cartao" class="nc-label nc-text-orange">Número do cartão:</label>
                    <input type="text"
                           id="numero_cartao"
                           name="numero_cartao"
                           class="form-control nc-input"
                           data-nc-mask="card"
                           placeholder="0000 1111 2222 3333"
                           maxlength="19"
                           required>
                </div>

                <div class="mb-3">
                    <label for="nome_impresso" class="nc-label nc-text-orange">Nome Impresso:</label>
                    <input type="text"
                           id="nome_impresso"
                           name="nome_impresso"
                           class="form-control nc-input"
                           placeholder="NUCORRE GOMES SILVA COSTA"
                           required>
                </div>

                <div class="mb-3">
                    <label for="validade" class="nc-label nc-text-orange">MM/AA</label>
                    <input type="text"
                           id="validade"
                           name="validade"
                           class="form-control nc-input"
                           data-nc-mask="expiry"
                           placeholder="01/99"
                           maxlength="5"
                           required>
                </div>

                <div class="mb-3">
                    <label for="cvv" class="nc-label nc-text-orange">CVV</label>
                    <input type="password"
                           id="cvv"
                           name="cvv"
                           class="form-control nc-input"
                           placeholder="123"
                           maxlength="4"
                           inputmode="numeric"
                           required>
                </div>

                <div class="mb-4">
                    <label for="parcelas" class="nc-label nc-text-orange">Informe o número de vezes que você quer parcelar:</label>
                    <input type="number"
                           id="parcelas"
                           name="parcelas"
                           class="form-control nc-input"
                           placeholder="Quantidade de parcelas"
                           min="1"
                           max="12"
                           required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-nc-gold">Finalizar compra</button>
                </div>
            </form>
        <?php endif; ?>
    </section>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>