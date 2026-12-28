<?php /* °_° En-tête commun : définir $titre avant l'inclusion °_° */
$page = basename($_SERVER['SCRIPT_NAME']); // °_° Nom de la page pour marquer le lien actif °_°
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?></title>
    <!-- °_° Polices Google Fonts du site °_° -->
    <link href="https://fonts.googleapis.com/css2?family=Alegreya+Sans:wght@500;700&amp;family=Instrument+Sans:wght@400;600;700&amp;family=Bebas+Neue&amp;family=Syne:wght@700&amp;display=swap" rel="stylesheet">
    <!-- °_° CSS °_° -->
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body class="<?= $page === 'login.php' ? 'login' : '' ?>">
<!-- °_° Menu commun et conteneur principal de la page °_° -->
<?php require __DIR__ . '/menu.php'; ?>
<main class="akkad <?= $page === 'index.php' ? '' : 'page' ?>">