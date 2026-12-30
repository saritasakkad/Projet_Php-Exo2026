<?php
// °_° Affiche l'état de la session en mode diagnostic °_°
require 'functions/functionsMath.php';
$titre = 'DEBUG';
require 'includes/header.php';
// °_° Prépare les valeurs affichées dans les cartes de résumé °_°
$cartes = [
    'État de connexion' => estConnecte() ? 'Connecté' : 'Déconnecté',
    'Prénom' => $_SESSION['prenom'] ?? '—',
    'Nombre d’opérations' => count($_SESSION['operations'] ?? []), // °_° Nombre d'éléments de l'historique actuel °_°
    'Compteur total' => $_SESSION['total'] ?? 0, // °_° Total conservé après la déconnexion °_°
];
?>
<!-- °_° Résumé de la session et contenu détaillé °_° -->
<div class="debug">
    <div class="titre">
        <h1>DEBUG</h1>
        <span>Diagnostic système</span>
    </div>
    <div class="resume">
        <?php foreach ($cartes as $nom => $valeur): ?>
            <article class="boite"><h2><?= e($nom) ?></h2><p><?= e($valeur) ?></p></article>
        <?php endforeach; ?>
    </div>
    <section class="console">
        <div class="titre"><h2>Contenu des sessions ($_SESSION)</h2><span>PHP Session</span></div>
        <pre><?= e(print_r($_SESSION, true)) ?></pre>
    </section>
</div>
<?php require 'includes/footer.php'; ?>