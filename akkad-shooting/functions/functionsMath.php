<?php
// °_° Fonctions communes : session, sécurité et calculatrice °_°
if (session_status() === PHP_SESSION_NONE) { session_start(); }
date_default_timezone_set('Europe/Brussels');
// °_° Opérations mathématiques °_°
function addition(float $a, float $b): float { return $a + $b; }
function soustraction(float $a, float $b): float { return $a - $b; }
function multiplication(float $a, float $b): float { return $a * $b; }
function division(float $a, float $b): ?float { return $b == 0 ? null : $a / $b; }
