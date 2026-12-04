<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();
$cartCount = nc_get_cart_count();

$feedback = null;
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim((string)($_POST['identificacao'] ?? ''));
    $password = (string)($_POST['senha'] ?? '');

    if ($identifier === '' || $password === '') {
        $feedback = [
            'type' => 'error',
            'text' => 'Preencha sua identificação e senha para continuar.',
        ];
    } else {
        $pdo = nc_get_pdo();
        if ($pdo === null) {
            $feedback = [
                'type' => 'success',
                'text' => 'Interface validada! Configure backend/config/database.php para autenticar no MySQL.',
            ];
        } else {
            try {
                $stmt = $pdo->prepare(
                    'SELECT cod_usuario, nome, email, senha_hash, tipo, ativo
                     FROM usuario
                     WHERE email = :ident OR nome = :ident
                     LIMIT 1'
                );
                $stmt->execute([':ident' => $identifier]);
                $user = $stmt->fetch();

                if ($user && (int)$user['ativo'] === 1 && password_verify($password, (string)$user['senha_hash'])) {
                    $_SESSION['nc_user'] = [
                        'id' => (int)$user['cod_usuario'],
                        'name' => $user['nome'],
                        'email' => $user['email'],
                        'role' => $user['tipo'],
                    ];
                    header('Location: ../index.php');
                    exit;
                }

                $feedback = [
                    'type' => 'error',
                    'text' => 'Identificação ou senha inválidos.',
                ];
            } catch (PDOException $e) {
                $feedback = [
                    'type' => 'error',
                    'text' => 'Não foi possível validar o acesso no momento.',
                ];
            }
        }
    }
}

$pageTitle = 'Entrar na NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">
    <section class="nc-auth-card" aria-labelledby="login-title">
        <h1 id="login-title" class="nc-heading nc-text-yellow fs-2 mb-4">Entrar na NuCorre</h1>

        <?php if ($feedback !== null): ?>
            <div class="alert <?= $feedback['type'] === 'success' ? 'nc-alert-success' : 'nc-alert-error' ?> py-2 px-3 small mb-3" role="alert">
                <?= htmlspecialchars($feedback['text'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <div class="mb-3">
                <label for="identificacao" class="nc-label">Identificação</label>
                <input type="text"
                       id="identificacao"
                       name="identificacao"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Identificador de acesso a validar"
                       required>
            </div>

            <div class="mb-4">
                <label for="senha" class="nc-label">Senha</label>
                <input type="password"
                       id="senha"
                       name="senha"
                       class="form-control nc-input"
                       placeholder="Digite sua senha"
                       required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-nc-primary">Entrar</button>
                <a href="cadastro.php" class="btn btn-nc-primary text-decoration-none">Ainda não tenho conta</a>
            </div>
        </form>
    </section>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>
