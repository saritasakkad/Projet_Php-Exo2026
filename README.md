# Akkad Shooting : résumé du site

Site en PHP, CSS et JavaScript pour **Akkad Shooting**, photographe événementiel, artistique et culturel basé à Bruxelles. Il réunit une vitrine photo et une calculatrice réservée aux utilisateurs connectés.

## Les pages

- `index.php` : présentation, Gala 2026 de l’ASBL AMEEA Belgique, galerie de 10 photos (accessible à tous).
- `login.php` : connexion avec un prénom et un mot de passe (visiteurs).
- `addition.php`, `soustraction.php`, `multiplication.php`, `division.php` : calculatrice (utilisateurs connectés).
- `profile.php` : compteur, dernière opération de chaque type, historique (utilisateurs connectés).
- `logout.php` : déconnexion, le compteur total est conservé (accessible à tous).
- `debug.php` : affiche le contenu de la session (accessible à tous).
- `reset.php` : efface toute la session (accessible à tous).

## Fonctionnalités

- Menu pour ordinateur et menu burger sur mobile.
- Galerie avec visionneuse : boutons, flèches du clavier et touche Échap.
- Horloge dans le pied de page.
- Refus des saisies non numériques et de la division par zéro.
- Aucune base de données : les informations sont gardées dans la session PHP.

## Organisation de l'Arborescence du projet

akkad-shooting/
├── assets/
├── css/
│   └── style.css
├── functions/
│   └── functionsMath.php
├── images/
├── includes/
│   ├── footer.php
│   ├── header.php
│   └── menu.php
├── js/
│   └── main.js
├── addition.php
├── debug.php
├── division.php
├── index.php
├── login.php
├── logout.php
├── multiplication.php
├── profile.php
├── reset.php
└── soustraction.php
