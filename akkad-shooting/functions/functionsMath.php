<?php
// °_° Fonctions communes : session, sécurité et calculatrice °_°
if (session_status() === PHP_SESSION_NONE) { session_start(); }
date_default_timezone_set('Europe/Brussels');
// °_° Opérations mathématiques °_°
function addition(float $a, float $b): float { return $a + $b; }
function soustraction(float $a, float $b): float { return $a - $b; }
function multiplication(float $a, float $b): float { return $a * $b; }
function division(float $a, float $b): ?float { return $b == 0 ? null : $a / $b; }
// °_° Protège les valeurs affichées contre l'injection de code °_°
function e(mixed $texte): string { return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8'); }
// °_° Vérifie l'état de connexion °_°
function estConnecte(): bool { return isset($_SESSION['prenom']); }
// °_° Protège les pages réservées aux utilisateurs connectés °_°
function exigerConnexion(): void {
    if (!estConnecte()) { header('Location: login.php'); exit; }
}
// °_° Traite puis affiche une page de calcul pour l'opération demandée °_°
function pageCalcul(string $type, string $titre, string $signe): void {
    exigerConnexion();
    $erreur = $a = $b = $resultat = '';
    // °_° Valide les nombres envoyés puis calcule le résultat °_°
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $a = is_string($_POST['nb1'] ?? null) ? $_POST['nb1'] : '';
        $b = is_string($_POST['nb2'] ?? null) ? $_POST['nb2'] : '';
        if (!is_numeric($a) || !is_numeric($b)) {
            $erreur = 'Veuillez introduire uniquement des nombres.';
        } else {
            $r = $type((float) $a, (float) $b);
            if ($r === null) {
                $erreur = 'Vous ne pouvez pas faire une division par 0.';
            } elseif (!is_finite($r)) {
                $erreur = 'Nombres trop grands.';
            } else {
                // °_° Ajoute l'opération à l'historique et met à jour le compteur °_°
                $op = ['type' => $type, 'titre' => $titre, 'nb1' => $a + 0, 'nb2' => $b + 0, 'resultat' => $r];
                $_SESSION['operations'][] = $op;
                $_SESSION['dernier'] = $op;
                $_SESSION['total'] = ($_SESSION['total'] ?? 0) + 1;
                // °_° Évite de recompter l'opération lors d'un rafraîchissement °_°
                header('Location: ' . $type . '.php', true, 303);
                exit;
            }
        }
    } elseif (($_SESSION['dernier']['type'] ?? '') === $type) {
        // °_° Réaffiche une fois le calcul après la redirection °_°
        ['nb1' => $a, 'nb2' => $b, 'resultat' => $resultat] = $_SESSION['dernier'];
        unset($_SESSION['dernier']);
    }
    // °_° Affiche le formulaire de calcul entouré des éléments communs °_°
    require __DIR__ . '/../includes/header.php';
    ?>
    <section class="calcul">
        <h1><?= e($titre) ?></h1>
        <?php if ($erreur): ?><p class="erreur" role="alert"><?= e($erreur) ?></p><?php endif; ?>
        <form class="boite" method="post" action="<?= e($type) ?>.php">
            <div class="champ">
                <label for="nb1">Nombre 1</label>
                <input type="number" step="any" id="nb1" name="nb1" value="<?= e($a) ?>" required>
            </div>
            <img class="signe" src="images/<?= e($signe) ?>.svg" alt="<?= e($titre) ?>">
            <div class="champ">
                <label for="nb2">Nombre 2</label>
                <input type="number" step="any" id="nb2" name="nb2" value="<?= e($b) ?>" required>
            </div>
            <img class="signe" src="images/egal.svg" alt="égal">
            <div class="champ">
                <label for="resultat">Résultat</label>
                <input type="text" id="resultat" value="<?= e($resultat) ?>" readonly>
            </div>
            <button type="submit" class="btn">Calculer</button>
        </form>
    </section>
    <?php
    require __DIR__ . '/../includes/footer.php';
}
