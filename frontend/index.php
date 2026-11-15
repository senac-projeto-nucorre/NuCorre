<?php
/**
 * Nu Corre - Home (arquivo único)
 */
$projectName = 'Nu Corre';

// Links do menu
$navLinks = [
    ['label' => 'Link 1', 'href' => '#'],
    ['label' => 'Link 2', 'href' => '#'],
    ['label' => 'Link 3', 'href' => '#'],
    ['label' => 'Link 4', 'href' => '#'],
    ['label' => 'Link 5', 'href' => '#'],
];

// Colunas do rodapé
$footerColumns = [
    ['title' => 'NOVIDADES', 'links' => array_fill(0, 6, ['label' => 'LINK', 'href' => '#'])],
    ['title' => 'NOVIDADES', 'links' => array_fill(0, 6, ['label' => 'LINK', 'href' => '#'])],
    ['title' => 'NOVIDADES', 'links' => array_fill(0, 6, ['label' => 'LINK', 'href' => '#'])],
];

// Produtos fictícios (depois trocar por consulta ao MySQL)
$produtosSecao1 = array_fill(0, 3, ['id' => null, 'nome' => 'Produto', 'imagem' => null]);
$produtosSecao2 = array_fill(0, 3, ['id' => null, 'nome' => 'Produto', 'imagem' => null]);
$produtosSecao3 = array_fill(0, 3, ['id' => null, 'nome' => 'Produto', 'imagem' => null]);

// Grade de 3 produtos com botão "Comprar"
function render_product_grid(array $products): void
{
    ?>
    <section class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 sm:gap-10">
            <?php foreach ($products as $p): ?>
                <div class="flex flex-col items-center w-full">
                    <div class="w-full aspect-square border-2 border-brand-gold bg-zinc-900 overflow-hidden transition-all duration-300 hover:shadow-[0_0_20px_rgba(229,160,0,0.6)] hover:border-white mb-3">
                        <?php if (!empty($p['imagem'])): ?>
                            <img src="<?= htmlspecialchars($p['imagem']) ?>"
                                 alt="<?= htmlspecialchars($p['nome'] ?? 'Produto') ?>"
                                 class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <a href="<?= !empty($p['id']) ? 'pages/produto.php?id=' . (int)$p['id'] : '#' ?>"
                       class="block w-full text-center py-1.5 border border-zinc-300 text-white text-sm font-medium transition-all duration-300 hover:bg-brand-gold hover:text-black hover:border-brand-gold hover:shadow-[0_0_12px_rgba(229,160,0,0.8)]">
                        Comprar
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}

// Blocos cinza (placeholders)
function render_placeholder_grid(int $count, string $gridClasses, string $heightClasses): void
{
    ?>
    <div class="grid <?= $gridClasses ?>">
        <?php for ($i = 0; $i < $count; $i++): ?>
            <div class="bg-brand-grayPlaceholder <?= $heightClasses ?>"></div>
        <?php endfor; ?>
    </div>
    <?php
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($projectName) ?> - Loja de roupas.">
    <title><?= htmlspecialchars($projectName) ?></title>

    <!-- Tailwind (CDN: para desenvolvimento) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            gold: '#E5A000',
                            dark: '#1E1E1E',
                            cardBg: '#181818',
                            grayPlaceholder: '#D1D5DB'
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-brand-dark text-white font-sans antialiased min-h-screen flex flex-col selection:bg-brand-gold selection:text-black">

    <!-- Header -->
    <header class="bg-black border-b border-zinc-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between h-16 pr-4 sm:pr-6 lg:pr-8">

            <a href="index.php" class="h-16 w-16 bg-brand-gold flex-shrink-0" aria-label="<?= htmlspecialchars($projectName) ?>"></a>

            <nav class="hidden md:flex items-center space-x-6 lg:space-x-10">
                <?php foreach ($navLinks as $link): ?>
                    <a href="<?= htmlspecialchars($link['href']) ?>"
                       class="text-sm font-medium hover:text-brand-gold hover:underline underline-offset-4 transition-all">
                        <?= htmlspecialchars($link['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="flex items-center space-x-6 text-brand-gold">
                <a href="#" aria-label="Buscar" class="hover:text-white transition-all duration-200 hover:drop-shadow-[0_0_8px_rgba(229,160,0,0.8)]">
                    <i class="fa-solid fa-magnifying-glass text-xl"></i>
                </a>
                <a href="#" aria-label="Carrinho" class="hover:text-white transition-all duration-200 hover:drop-shadow-[0_0_8px_rgba(229,160,0,0.8)]">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                </a>
                <a href="pages/login.php" aria-label="Minha conta" class="hover:text-white transition-all duration-200 hover:drop-shadow-[0_0_8px_rgba(229,160,0,0.8)]">
                    <i class="fa-solid fa-user-gear text-xl"></i>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow space-y-12 sm:space-y-16 pb-16">

        <!-- Banner -->
        <section class="w-full bg-brand-grayPlaceholder h-48 sm:h-64 md:h-80 lg:h-96"></section>

        <!-- Seção 1 -->
        <?php render_product_grid($produtosSecao1); ?>

        <section class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">
            <?php render_placeholder_grid(2, 'grid-cols-1 md:grid-cols-2 gap-6', 'h-36 sm:h-44'); ?>
            <?php render_placeholder_grid(3, 'grid-cols-1 sm:grid-cols-3 gap-6', 'h-64 sm:h-80'); ?>
        </section>

        <!-- Seção 2 -->
        <?php render_product_grid($produtosSecao2); ?>

        <section class="w-full max-w-5xl mx-auto px-4 sm:px-6">
            <?php render_placeholder_grid(4, 'grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6', 'h-48 sm:h-56'); ?>
        </section>

        <!-- Seção 3 -->
        <?php render_product_grid($produtosSecao3); ?>

    </main>

    <!-- Footer -->
    <footer class="bg-brand-gold text-black py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-left">
                <?php foreach ($footerColumns as $col): ?>
                    <div>
                        <h3 class="font-bold text-base mb-4 uppercase tracking-wider"><?= htmlspecialchars($col['title']) ?></h3>
                        <ul class="space-y-2 font-medium text-sm">
                            <?php foreach ($col['links'] as $link): ?>
                                <li>
                                    <a href="<?= htmlspecialchars($link['href']) ?>" class="hover:underline underline-offset-2">
                                        <?= htmlspecialchars($link['label']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>