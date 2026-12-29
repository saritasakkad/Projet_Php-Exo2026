<?php
// °_° Traitement de la connexion °_°
require 'functions/functionsMath.php';
// °_° Redirige les utilisateurs déjà connectés °_°
if (estConnecte()) { header('Location: profile.php'); exit; }
$erreur = '';
// °_° Vérifie les identifiants envoyés par le formulaire °_°
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
    if ($prenom !== '' && ($_POST['motdepasse'] ?? '') === 'cfitech') {
        session_regenerate_id(true); // °_° Renouvelle l'identifiant de session °_°
        $_SESSION['prenom'] = $prenom;
        header('Location: profile.php'); exit;
    }
    $erreur = 'Prénom ou mot de passe incorrect.';
}
$titre = 'Login';
require 'includes/header.php';
?>
<!-- °_° Formulaire de connexion °_° -->
<section class="carte">
    <h1>Login</h1>
    <p class="intro">Connectez-vous pour avoir accès à la calculatrice</p>
    <?php if ($erreur): ?><p class="erreur" role="alert"><?= $erreur ?></p><?php endif; ?>
    <form method="post" action="login.php">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" placeholder="Prénom" autocomplete="given-name" required>
        <label for="motdepasse">Mot de passe</label>
        <input type="password" id="motdepasse" name="motdepasse" placeholder="Mot de passe" required>
        <button type="submit" class="btn">Se connecter</button>
    </form>
</section>
<?php require 'includes/footer.php'; ?>
