<?php
/**
 * Shared footer component matching the black NuCorre footer in the prototype screens.
 * Expects $basePath ('' or '../').
 */
$basePath = $basePath ?? '';
$footerLinkBase = htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8');
?>
<footer class="nc-footer">
    <div class="nc-container">
        <a href="<?= $footerLinkBase ?>index.php" class="nc-footer-logo">
            NuCorre
        </a>

        <div class="nc-footer-grid">
            <section aria-labelledby="footer-categories">
                <h2 id="footer-categories" class="nc-footer-heading">Categorias</h2>
                <ul class="nc-footer-list">
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>pages/buscar.php?categoria=tudo">Lançamentos</a></li>
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>pages/buscar.php?categoria=tudo">Masculino</a></li>
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>pages/buscar.php?categoria=tudo">Feminino</a></li>
                </ul>
            </section>

            <section aria-labelledby="footer-support">
                <h2 id="footer-support" class="nc-footer-heading">Atendimento</h2>
                <ul class="nc-footer-list">
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>index.php#sobre">Guia de tamanhos</a></li>
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>index.php#avaliacao">Avalie nossa loja</a></li>
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>index.php#sobre">Sobre a NuCorre</a></li>
                </ul>
            </section>

            <section aria-labelledby="footer-about">
                <h2 id="footer-about" class="nc-footer-heading">Sobre a NuCorre</h2>
                <ul class="nc-footer-list">
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>index.php#sobre">Fale conosco</a></li>
                    <li><a class="nc-footer-link" href="<?= $footerLinkBase ?>index.php#sobre">Nossa história</a></li>
                </ul>
            </section>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $footerLinkBase ?>js/main.js"></script>
</body>
</html>
