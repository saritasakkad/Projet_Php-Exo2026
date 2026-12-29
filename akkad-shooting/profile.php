<?php
// °_° Prépare les données du profil et de l'historique °_°
require 'functions/functionsMath.php';
exigerConnexion();
$operations = $_SESSION['operations'] ?? [];
$total = $_SESSION['total'] ?? 0;
// °_° Repère la dernière opération pour chaque type de calcul °_°
$dernieres = [];
foreach ($operations as $op) { $dernieres[$op['type']] = $op; }
$signes = ['addition' => '+', 'soustraction' => '−', 'multiplication' => '×', 'division' => '÷'];
$titre = 'Mon Profile';
require 'includes/header.php';
?>
<!-- °_° Informations du profil et statistiques °_° -->
<div class="profil">
    <section class="boite entete">
        <img class="avatar" src="images/profile.png" alt="Image de profil">
        <div>
            <span class="statut">Session active</span>
            <h1>Mon Profile</h1>
            <p class="bienvenue">Bienvenue <?= e($_SESSION['prenom']) ?></p>
        </div>
        <p class="compteur">Vous avez fait <b><?= (int) $total ?></b> opération<?= $total > 1 ? 's mathématiques' : ' mathématique' ?>.</p>
    </section>
    <?php // °_° Affiche une carte par type de calcul effectué °_° ?>
    <div class="dernieres">
        <?php foreach ($signes as $type => $s): if (!isset($dernieres[$type])) { continue; } $op = $dernieres[$type]; ?>
            <article class="boite">
                <h2>Dernière <?= e($type) ?> <span><?= $s ?></span></h2>
                <p><?= e($op['nb1']) ?> <?= $s ?> <?= e($op['nb2']) ?> = <b><?= e($op['resultat']) ?></b></p>
            </article>
        <?php endforeach; ?>
    </div>
    <!-- °_° Historique complet des opérations °_° -->
    <section class="boite historique">
        <h2>Historique des opérations</h2>
        <div class="tableau">
            <table>
                <thead><tr><th>Opération</th><th>Nombre 1</th><th>Nombre 2</th><th>Résultat</th></tr></thead>
                <tbody>
                <?php foreach ($operations as $op): ?>
                    <tr><td data-label="Opération"><?= e($op['titre']) ?> (<?= $signes[$op['type']] ?>)</td><td data-label="Nombre 1"><?= e($op['nb1']) ?></td><td data-label="Nombre 2"><?= e($op['nb2']) ?></td><td data-label="Résultat"><?= e($op['resultat']) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$operations): ?><tr><td colspan="4">Aucune opération pour le moment.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require 'includes/footer.php'; ?>

