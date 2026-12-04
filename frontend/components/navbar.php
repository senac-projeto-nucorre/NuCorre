
<?php
$basePath = $basePath ?? '';
$activeNav = $activeNav ?? '';
$cartCount = $cartCount ?? 0;
?>

<header class="nc-navbar sticky-top">
    <nav class="navbar navbar-expand-md py-2" aria-label="Navegação principal">
        <div class="container">
            <a class="nc-logo-text nc-brand me-4" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>index.php" aria-label="NuCorre Início">
                NUCORRE
            </a>

            <div class="d-flex align-items-center gap-3 order-md-3 ms-auto">
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/login.php"
                   class="nc-icon-btn"
                   aria-label="Minha conta"
                   title="Minha conta">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M5 20c0-3.87 3.13-7 7-7s7 3.13 7 7"></path>
                    </svg>
                </a>

                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/carrinho.php"
                   class="nc-icon-btn"
                   aria-label="Carrinho de compras"
                   title="Carrinho">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="20" r="1.5"></circle>
                        <circle cx="17" cy="20" r="1.5"></circle>
                        <path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h9.8a1 1 0 0 0 .97-.76L21 8H7"></path>
                    </svg>

                    <?php if ($cartCount > 0): ?>
                        <span class="nc-cart-badge"><?= (int)$cartCount ?></span>
                    <?php endif; ?>
                </a>

                <button class="navbar-toggler nc-navbar-toggler ms-1"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#ncNavbarMenu"
                        aria-controls="ncNavbarMenu"
                        aria-expanded="false"
                        aria-label="Abrir menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>

            <div class="collapse navbar-collapse order-md-2 mt-2 mt-md-0" id="ncNavbarMenu">
                <ul class="navbar-nav gap-md-4">

                    <li class="nav-item">
                        <a class="nc-nav-link <?= $activeNav === 'inicio' ? 'active' : '' ?>"
                           href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>index.php">
                            Início
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nc-nav-link <?= $activeNav === 'produtos' ? 'active' : '' ?>"
                           href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/produto.php?id=9">
                            Produtos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nc-nav-link <?= $activeNav === 'buscar' ? 'active' : '' ?>"
                           href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/buscar.php">
                            Buscar
                        </a>
                    </li>

                    <?php if (($_SESSION['nc_user']['role'] ?? '') === 'administrador'): ?>

                        <li class="nav-item">
                            <a class="nc-nav-link"
                               href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/admin/controle_clientes.php">
                                Controle de clientes
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nc-nav-link"
                               href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/admin/cadastro_produtos.php">
                                Cadastro de produtos
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>
</header>
