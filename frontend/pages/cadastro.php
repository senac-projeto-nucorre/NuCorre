<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();
$cartCount = nc_get_cart_count();

$feedback = null;
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['nome'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['senha'] ?? '');

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $feedback = [
            'type' => 'error',
            'text' => 'Informe um nome de usuário, um e-mail válido e senha com ao menos 6 caracteres.',
        ];
    } else {
        $pdo = nc_get_pdo();
        if ($pdo === null) {
            $feedback = [
                'type' => 'success',
                'text' => 'Dados validados! Configure backend/config/database.php para gravar novos cadastros no MySQL.',
            ];
        } else {
            try {
                $check = $pdo->prepare('SELECT cod_usuario FROM usuario WHERE email = :email LIMIT 1');
                $check->execute([':email' => $email]);
                if ($check->fetch()) {
                    $feedback = [
                        'type' => 'error',
                        'text' => 'Este e-mail já está cadastrado.',
                    ];
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO usuario (nome, email, senha_hash, tipo) VALUES (:nome, :email, :hash, :tipo)'
                    );
                    $stmt->execute([
                        ':nome' => $username,
                        ':email' => $email,
                        ':hash' => password_hash($password, PASSWORD_DEFAULT),
                        ':tipo' => 'cliente',
                    ]);
                    $feedback = [
                        'type' => 'success',
                        'text' => 'Conta criada com sucesso! Você já pode entrar.',
                    ];
                    $username = '';
                    $email = '';
                }
            } catch (PDOException $e) {
                $feedback = [
                    'type' => 'error',
                    'text' => 'Erro ao cadastrar usuário. Tente novamente.',
                ];
            }
        }
    }
}

$pageTitle = 'Crie sua conta — NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">
    <section class="nc-auth-card" aria-labelledby="register-title">
        <h1 id="register-title" class="nc-heading nc-text-yellow fs-2 mb-4">Crie sua conta</h1>

        <?php if ($feedback !== null): ?>
            <div class="alert <?= $feedback['type'] === 'success' ? 'nc-alert-success' : 'nc-alert-error' ?> py-2 px-3 small mb-3" role="alert">
                <?= htmlspecialchars($feedback['text'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="cadastro.php" novalidate>
            <div class="mb-3">
                <label for="nome" class="nc-label">Nome de usuário</label>
                <input type="text"
                       id="nome"
                       name="nome"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Nome de usuário(a)"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="nc-label">Insira seu e-mail</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control nc-input"
                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="exemplo@gmail.com"
                       required>
            </div>

            <div class="mb-4">
                <label for="senha" class="nc-label">Crie uma senha</label>
                <input type="password"
                       id="senha"
                       name="senha"
                       class="form-control nc-input"
                       placeholder="senha123"
                       minlength="6"
                       required>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-nc-primary">Criar conta</button>
            </div>

            <div class="text-center small nc-text-orange my-3">Ou logar com:</div>

            <div class="d-grid gap-2">
                <button type="button" class="btn btn-nc-primary" data-nc-social="Google">Entrar com Google</button>
                <button type="button" class="btn btn-nc-primary" data-nc-social="Apple">Entrar com Apple</button>
            </div>

            <div class="text-center mt-3">
                <a href="login.php" class="small nc-text-yellow text-decoration-none fw-semibold">
                    Já tenho conta &rarr; Entrar
                </a>
            </div>
        </form>
    </section>
</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>
