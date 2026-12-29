<?php
// °_° Déconnexion : efface l'utilisateur et l'historique, conserve le compteur total °_°
require 'functions/functionsMath.php';
unset($_SESSION['prenom'], $_SESSION['operations'], $_SESSION['dernier']);
$titre = 'Logout';
require 'includes/header.php';
?>
<!-- °_° Confirmation de déconnexion °_° -->
<section class="carte"><h1>Logout</h1><p>Vous êtes déconnecté.</p><a class="btn" href="login.php">Se reconnecter</a></section>
<?php require 'includes/footer.php'; ?>
