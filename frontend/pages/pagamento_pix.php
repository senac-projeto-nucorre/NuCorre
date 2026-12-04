<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();
nc_require_login();

$confirmed = false;
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'confirm_pix') {
    $result = nc_place_order('pix');
    $confirmed = $result['ok'];
    $error = $result['message'] ?? null;
}

$totals = nc_get_cart_totals();
$cartCount = nc_get_cart_count();
$totalDisplay = $totals['has_items'] ? nc_format_brl($totals['total']) : 'R$ 0,00';
$pixCode = '00020126580014BR.GOV.BCB.PIX0136nucorre-pagamentos@example.com5204000053039865802BR5913NUCORRE STORE6009SAO PAULO62070503***6304A1B2';

$pageTitle = 'Pagamento via Pix — NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 nc-checkout-main px-3">
    <section class="nc-checkout-panel" aria-labelledby="pix-title">
        <?php if ($confirmed): ?>
            <div class="nc-light-box text-center">
                <h1 id="pix-title" class="nc-heading h2 text-dark mb-3">Pedido confirmado!</h1>
                <p class="text-secondary small mb-4">
                    Pedido #<?= (int)$result['id'] ?> registrado. Pagamento demonstrativo, aguardando confirmação.
                </p>
                <a href="../index.php" class="btn btn-nc-gold w-100">Voltar à loja</a>
            </div>
        <?php else: ?>
            <?php if ($error !== null): ?><div class="alert nc-alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <p class="small text-light">Pix demonstrativo: não realize transferência real.</p>
            <div class="nc-light-box mb-4">
                <h1 id="pix-title" class="nc-heading h3 text-dark mb-3">Escaneie o qr code</h1>
                <div class="bg-white p-3 d-flex justify-content-center align-items-center mx-auto" style="max-width: 280px;">
                    <img src="../assets/images/pix_qrcode.svg" alt="QR Code para pagamento Pix" class="img-fluid">
                </div>
            </div>

            <div class="text-center mb-3">
                <p class="fs-5 fw-bold text-white mb-2">
                    Total da compra: <?= htmlspecialchars($totalDisplay, ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p class="small text-light mb-2">
                    Seu código expira em: <span id="ncPixTimer" data-seconds="300">5m e 0s</span>
                </p>
                <p class="small fw-semibold text-white mb-1">ou</p>
                <p class="small text-light mb-3">copie e cole</p>

                <div id="ncPixCopyBox"
                     class="nc-pix-copy-box text-start mb-2"
                     role="button"
                     tabindex="0"
                     data-pix-code="<?= htmlspecialchars($pixCode, ENT_QUOTES, 'UTF-8') ?>"
                     title="Clique para copiar o código Pix">
                    <?= htmlspecialchars($pixCode, ENT_QUOTES, 'UTF-8') ?>
                </div>
                <p id="ncPixCopyStatus" class="small nc-text-yellow mb-3" aria-live="polite">
                    Clique no quadro acima para copiar o código Pix.
                </p>

                <form method="POST" action="pagamento_pix.php" class="d-grid gap-2">
            <?= nc_csrf_field() ?>
                    <button type="submit" name="action" value="confirm_pix" class="btn btn-nc-gold">
                        Registrar pedido (simulação)
                    </button>
                    <a href="pagamento.php" class="btn btn-nc-dark text-decoration-none">
                        Alterar forma de pagamento
                    </a>
                </form>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>