<?php
require_once __DIR__ . '/../../backend/services/cart_service.php';

nc_ensure_session();
header('Cache-Control: no-store');
$cartCount = nc_get_cart_count();

$feedback = null;
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (($_POST['action'] ?? '') === 'logout') {
        unset(
            $_SESSION['nc_user'],
            $_SESSION['nc_cart_feedback'],
            $_SESSION['nc_product_feedback']
        );

        session_regenerate_id(true);

        $_SESSION['nc_csrf'] = bin2hex(random_bytes(32));

        header('Location: login.php');
        exit;
    }

    $identifier = trim((string)($_POST['identificacao'] ?? ''));
    $password = (string)($_POST['senha'] ?? '');

    if ($identifier === '' || $password === '') {

        $feedback = [
            'type' => 'error',
            'text' => 'Preencha sua identificação e senha.'
        ];

    } else {

        try {

            $pdo = nc_get_pdo();

            $stmt = $pdo->prepare(
                'SELECT cod_usuario, nome, email, senha_hash, tipo, ativo
                 FROM usuario
                 WHERE email = ?'
            );

            $stmt->execute([$identifier]);
            $user = $stmt->fetch();

            if (!$user && !filter_var($identifier, FILTER_VALIDATE_EMAIL)) {

                $stmt = $pdo->prepare(
                    'SELECT cod_usuario, nome, email, senha_hash, tipo, ativo
                     FROM usuario
                     WHERE nome = ?
                     LIMIT 2'
                );

                $stmt->execute([$identifier]);

                $matches = $stmt->fetchAll();

                $user = count($matches) === 1 ? $matches[0] : false;
            }

            if (
                $user &&
                (int)$user['ativo'] === 1 &&
                password_verify($password, $user['senha_hash'])
            ) {

                session_regenerate_id(true);

                $_SESSION['nc_csrf'] = bin2hex(random_bytes(32));

                $_SESSION['nc_user'] = [
                    'id' => (int)$user['cod_usuario'],
                    'name' => $user['nome'],
                    'email' => $user['email'],
                    'role' => $user['tipo']
                ];

                // Redirecionamento do administrador
                if ($user['tipo'] === 'administrador') {

                    header('Location: admin/controle_clientes.php');
                    exit;
                }

                // Redirecionamento do cliente comum
                header('Location: ../index.php');
                exit;
            }

            $feedback = [
                'type' => 'error',
                'text' => 'Identificação ou senha inválidos. Se houver nomes iguais, use o e-mail.'
            ];

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $feedback = [
                'type' => 'error',
                'text' => 'Não foi possível validar o acesso.'
            ];
        }
    }

} elseif (isset($_GET['necessario'])) {

    $feedback = [
        'type' => 'error',
        'text' => 'Entre na sua conta para usar o carrinho e finalizar pedidos.'
    ];
}

$pageTitle = 'Entrar na NuCorre';
$basePath = '../';
$activeNav = '';

require __DIR__ . '/../components/head.php';
require __DIR__ . '/../components/navbar.php';
?>

<main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">

    <section class="nc-auth-card" aria-labelledby="login-title">

        <h1 id="login-title" class="nc-heading nc-text-yellow fs-2 mb-4">
            Entrar na NuCorre
        </h1>

        <?php if ($feedback !== null): ?>

            <div class="alert <?= $feedback['type'] === 'success' ? 'nc-alert-success' : 'nc-alert-error' ?> py-2 px-3 small mb-3" role="alert">

                <?= htmlspecialchars($feedback['text'], ENT_QUOTES, 'UTF-8') ?>

            </div>

        <?php endif; ?>

        <?php if (nc_user_id() !== null): ?>

            <p class="nc-text-muted">
                Você está conectado como
                <?= htmlspecialchars($_SESSION['nc_user']['name'], ENT_QUOTES, 'UTF-8') ?>.
            </p>

            <form method="POST" action="login.php" class="d-grid gap-2">

                <?= nc_csrf_field() ?>

                <?php if (($_SESSION['nc_user']['role'] ?? '') === 'administrador'): ?>

                    <a href="admin/controle_clientes.php"
                       class="btn btn-nc-primary">
                        Controle de clientes
                    </a>

                    <a href="admin/cadastro_produtos.php"
                       class="btn btn-nc-primary">
                        Cadastro de produtos
                    </a>

                <?php endif; ?>

                <a href="carrinho.php" class="btn btn-nc-primary">
                    Meu carrinho
                </a>

                <button type="submit"
                        name="action"
                        value="logout"
                        class="btn btn-nc-primary">
                    Sair da conta
                </button>

            </form>

        <?php else: ?>

            <form method="POST" action="login.php" novalidate>

                <?= nc_csrf_field() ?>

                <div class="mb-3">

                    <label for="identificacao" class="nc-label">
                        Identificação
                    </label>

                    <input type="text"
                           id="identificacao"
                           name="identificacao"
                           class="form-control nc-input"
                           value="<?= htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Identificador de acesso a validar"
                           required>

                </div>

                <div class="mb-4">

                    <label for="senha" class="nc-label">
                        Senha
                    </label>

                    <input type="password"
                           id="senha"
                           name="senha"
                           class="form-control nc-input"
                           placeholder="Digite sua senha"
                           required>

                </div>

                <div class="d-grid gap-2">

                    <button type="submit" class="btn btn-nc-primary">
                        Entrar
                    </button>

                    <a href="cadastro.php"
                       class="btn btn-nc-primary text-decoration-none">
                        Ainda não tenho conta
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </section>

</main>

<?php
$centeredFooter = false;
require __DIR__ . '/../components/footer.php';
?>
