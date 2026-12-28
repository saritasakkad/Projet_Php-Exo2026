<?php /* °_° Pied de page commun avec navigation et heure °_° */ ?>
<?php $pageFooter = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
</main>
<!-- °_° Liens de pied de page et date/heure °_° -->
<footer class="site-footer">
    <div class="footer-top">
        <!-- °_° Liens de pied de page logo clic pour aler sur mon instagrame °_° -->
        <a href="https://www.instagram.com/akkad_shooting" target="_blank" rel="noopener noreferrer"><img class="logo-footer" src="images/logo-footer.png" alt="Akkad Shooting sur Instagram"></a>
        <nav aria-label="Pied de page">
            <?php foreach (['index.php' => 'Accueil', 'debug.php' => 'Debug', 'reset.php' => 'Reset'] as $url => $nom): ?>
                <a href="<?= $url ?>" class="<?= $url === $pageFooter ? 'active' : '' ?>"><?= $nom ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="footer-bottom">
        <span>&copy; 2026 Akkad Shooting — Photographe officiel &amp; partenaire ASBL AMEEA Belgique. Reproduction interdite sans autorisation.</span>
        <time id="clock"><?= date('d/m/Y H:i') ?></time>
    </div>
</footer>
<!-- °_° Interactions JavaScript communes du site °_° -->
<script src="js/main.js"></script>
</body>
</html>
