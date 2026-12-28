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

