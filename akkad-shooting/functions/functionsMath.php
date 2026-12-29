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
