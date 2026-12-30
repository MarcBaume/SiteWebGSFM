<?php
/**
 * En-tête commun : <head>, ouverture de <body>, logo, navigation et news.
 * La page appelante fournit le doctype et la balise <html>.
 */
require_once __DIR__ . '/includes/MysqlConnect.php';

// Ancien nom de la connexion, conservé pour les pages qui l'utilisent encore.
$bdd = $pdo;

setlocale(LC_TIME, 'fr_FR.utf8', 'fra');

// Change à chaque modification du CSS, pour que les navigateurs le rechargent.
$versionCss = filemtime(__DIR__ . '/style/style22.css');

$news = $pdo->query('SELECT * FROM news ORDER BY num ASC')->fetchAll();
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="maximum-scale=1.0, user-scalable=yes">
    <title>GSFM</title>
    <meta property="og:description" content="course des franches, course, jura, franches-montagnes, le noirmont, course à pied, gsfm, groupe sportif, trail, course nature">
    <meta property="og:image" content="/images/CouvertureClub.jpg">
    <link rel="icon" href="gsfm.png" type="image/png" sizes="32x32">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Oldenburg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" media="only screen and (min-width: 401px)" href="/style/style22.css?v=<?= $versionCss ?>">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.0.3/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.0.3/dist/leaflet.js"></script>
</head>
<body>

<header class="entete">
    <img class="entete-logo" src="images/logo_GSFM.png" alt="GSFM">

    <div class="entete-droite">
        <nav class="entete-nav">
            <a class="bouton" href="index.php" title="Accueil" aria-label="Accueil"><i class="fa fa-home"></i></a>
            <a class="bouton" href="club.php" title="Contact" aria-label="Contact"><i class="fa fa-envelope-o"></i></a>
            <a class="bouton" href="photo.php" title="Photos" aria-label="Photos"><i class="fa fa-camera"></i></a>
        </nav>

        <div class="entete-news">
            <?php foreach ($news as $new): ?>
                <div class="titleNews"><i class="fa fa-bullhorn icone"></i></div>
                <div class="paragrapheNews"><?= $new['text'] ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</header>
