<?php
// °_° Réinitialisation de la session sur demande °_°
require 'functions/functionsMath.php';
$efface = false;
// °_° Traite la confirmation envoyée par le formulaire °_°
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    setcookie(session_name(), '', time() - 3600, '/');
    session_destroy();
    $efface = true;
}
$titre = 'RESET';
require 'includes/header.php';
?>
<!-- °_° Formulaire et résultat de la réinitialisation °_° -->
<section class="reset">
    <h1>RESET</h1>
    <div class="boite">
        <div class="alerte">
            <h2>⚠ Attention — Action irréversible</h2>
            <p>La réinitialisation supprime l’ensemble des variables de session, déconnecte l’utilisateur courant et remet à zéro l’historique des opérations mathématiques enregistrées.</p>
        </div>
        <form method="post" action="reset.php">
            <button type="submit" class="btn">Réinitialiser toutes les sessions</button>
        </form>
        <?php if ($efface): ?><p class="succes" role="status">✓ Toutes les sessions et données temporaires ont été réinitialisées avec succès.</p><?php endif; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
