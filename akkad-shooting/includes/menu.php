<?php // °_° Navigation ordinateur et menu burger mobile °_°
$pageMenu = basename($_SERVER['SCRIPT_NAME'] ?? '');
$calculs = ['addition.php' => 'Addition', 'soustraction.php' => 'Soustraction', 'multiplication.php' => 'Multiplication', 'division.php' => 'Division'];
// °_° Liens affichés selon l'état de connexion °_°
$liens = ['index.php' => 'Accueil'];
$connecte = estConnecte();
if ($connecte) {
    $liens['calc'] = 'Calculatrice';
    $liens['profile.php'] = 'Mon Profile';
    $liens['logout.php'] = 'Logout';
} else {
    $liens['login.php'] = 'Login';
}
// °_° Détermine le lien actif, sauf pour la déconnexion °_°
$actif = fn($url) => $url === $pageMenu && $url !== 'logout.php' ? 'active' : '';
?>
<!-- °_° Liens de navigation pour ordinateur °_° -->
<header class="site-header">
    <a href="index.php" class="site-logo"><img src="images/logo.png" alt="Akkad Shooting"></a>
    <nav class="site-nav" aria-label="Menu principal">
        <?php foreach ($liens as $url => $nom): ?>
            <?php if ($url === 'calc'): ?>
                <div class="sous-menu">
                    <button type="button" class="<?= isset($calculs[$pageMenu]) ? 'active' : '' ?>">Calculatrice ▾</button>
                    <div>
                        <?php foreach ($calculs as $u => $n): ?><a href="<?= $u ?>" class="<?= $actif($u) ?>"><?= $n ?></a><?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= $url ?>" class="<?= $actif($url) ?>"><?= $nom ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
</header>
<!-- °_° Bouton burger et navigation mobile °_° -->
<button type="button" id="menu-toggle" aria-label="Ouvrir le menu"><span></span><span></span><span></span></button>
<nav id="menu-overlay" aria-label="Menu mobile">
    <div class="menu-inner">
        <div class="menu-label">Navigation</div>
        <ul class="menu-nav">
            <?php // °_° Numérote les liens et déplie les opérations de calculatrice °_°
            $i = 0;
            foreach ($liens as $url => $nom): $delai = ++$i * 0.07; ?>
                <li class="menu-item">
                    <?php if ($url === 'calc'): ?>
                        <details>
                            <summary class="menu-link-wrap">
                                <span class="menu-link <?= isset($calculs[$pageMenu]) ? 'active' : '' ?>" style="--delay: <?= $delai ?>s">Calculatrice</span>
                                <span class="menu-number"><?= $i ?></span>
                            </summary>
                            <div class="menu-sous">
                                <?php foreach ($calculs as $u => $n): ?><a href="<?= $u ?>" class="<?= $actif($u) ?>"><?= $n ?></a><?php endforeach; ?>
                            </div>
                        </details>
                    <?php else: ?>
                        <div class="menu-link-wrap">
                            <a href="<?= $url ?>" class="menu-link <?= $actif($url) ?>" style="--delay: <?= $delai ?>s"><?= $nom ?></a>
                            <span class="menu-number"><?= $i ?></span>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="menu-footer">
            <div class="menu-contact">
                <p>Akkad Shooting</p>
                <a href="https://www.instagram.com/akkad_shooting" target="_blank" rel="noopener noreferrer">Suivre sur Instagram</a>
            </div>
        </div>
    </div>
</nav>


