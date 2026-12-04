<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();
nc_require_login();
$cartCount = nc_get_cart_count();

$customer = nc_checkout_state()['customer'];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer = [
        'cpf' => trim((string)($_POST['cpf'] ?? '')),
        'email' => trim((string)($_POST['email'] ?? '')),
        'telefone' => trim((string)($_POST['telefone'] ?? '')),
        'endereco' => trim((string)($_POST['endereco'] ?? '')),
        'complemento' => trim((string)($_POST['complemento'] ?? '')),
        'cidade' => trim((string)($_POST['cidade'] ?? '')),
    ];

    if (
        !preg_match('/^\d{11}$/D', preg_replace('/\D/', '', $customer['cpf'])) ||
        !filter_var($customer['email'], FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^\d{10,11}$/D', preg_replace('/\D/', '', $customer['telefone'])) ||
        $customer['endereco'] === '' ||
        $customer['cidade'] === '' || mb_strlen($customer['endereco']) > 255 || mb_strlen($customer['complemento']) > 255 || mb_strlen($customer['cidade']) > 100 || strlen($customer['email']) > 120
    ) {
        $error = 'Preencha todos os campos de contato e endereço com dados válidos para continuar.';
    } elseif (!nc_get_cart_items() || nc_checkout_state()['payment_method'] !== 'cartao') {
        $error = 'Selecione os produtos e a forma de pagamento antes de continuar.';
    } else {
        nc_save_checkout('customer', $customer);
        header('Location: finalizar_pagamento.php');
        exit;
    }
}

$pageTitle = 'Dados para Pagamento — NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 nc-checkout-main px-3">
    <section class="nc-checkout-panel" aria-labelledby="card-customer-title">
        <h1 id="card-customer-title" class="h4 fw-bold nc-text-yellow mb-4">
            Para continuar com o pagamento informe seus dados:
        </h1>

        <?php if ($error !== null): ?>
            <div class="alert nc-alert-error py-2 px-3 small mb-3" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="pagamento_cartao.php" novalidate>
            <?= nc_csrf_field() ?>
            <div class="mb-3">
                <label for="cpf" class="nc-label">Informe seu CPF:</label>
                <input type="text"
                       id="cpf"
                       name="cpf"
                       class="form-control nc-input"
                       data-nc-mask="cpf"
                       value="<?= htmlspecialchars($customer['cpf'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="123.456.789-10"
                       maxlength="14"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="nc-label">Informe seu e-mail:</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($customer['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="nucorre@gmail.com"
                       required>
            </div>

            <div class="mb-3">
                <label for="telefone" class="nc-label">número de telefone:</label>
                <input type="tel"
                       id="telefone"
                       name="telefone"
                       class="form-control nc-input"
                       data-nc-mask="phone"
                       value="<?= htmlspecialchars($customer['telefone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="(99)99999-9999"
                       maxlength="15"
                       required>
            </div>

            <div class="mb-3">
                <label for="endereco" class="nc-label">Agora informe seu endereço:</label>
                <input type="text"
                       id="endereco"
                       name="endereco"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($customer['endereco'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Rua Nucorre a melhor"
                       required>
            </div>

            <div class="mb-3">
                <label for="complemento" class="nc-label">Seu bairro, número e complemento:</label>
                <input type="text"
                       id="complemento"
                       name="complemento"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($customer['complemento'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Bairro da Nucorre, 01, apt 01"
                       required>
            </div>

            <div class="mb-4">
                <label for="cidade" class="nc-label">Para finalizar informe sua cidade:</label>
                <input type="text"
                       id="cidade"
                       name="cidade"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($customer['cidade'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="São Paulo"
                       required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-nc-gold">Continuar</button>
            </div>
        </form>
    </section>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>