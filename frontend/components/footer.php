<?php
/**
 * Shared footer component matching the black NuCorre footer in the prototype screens.
 * Expects $basePath ('' or '../') and optional $centeredFooter (bool).
 */
$basePath = $basePath ?? '';
$centeredFooter = $centeredFooter ?? false;
?>
<footer class="nc-footer <?= $centeredFooter ? 'text-center' : '' ?>">
    <div class="container">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>index.php" class="nc-footer-logo">
            NuCorre
        </a>

        <div class="d-flex flex-column gap-2 <?= $centeredFooter ? 'align-items-center' : 'align-items-start' ?>">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/buscar.php?categoria=tudo" class="nc-footer-link">
                Calçados, roupas, acessórios...
            </a>
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>pages/buscar.php" class="nc-footer-link">
                Masculino, feminino, infantil e muito mais
            </a>
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>index.php#avaliacao" class="nc-footer-link">
                Avalie nossa loja
            </a>
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>index.php#sobre" class="nc-footer-link">
                Sobre a NuCorre
            </a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>js/main.js"></script>
</body>
</html>
