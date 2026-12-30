<?php
/**
 * En-tête commun : <head>, ouverture de <body>, logo, menu et news.
 * La page appelante fournit le doctype et la balise <html>.
 * Elle peut définir $titrePage avant l'inclusion.
 */
require_once __DIR__ . '/includes/MysqlConnect.php';

// Ancien nom de la connexion, conservé pour les pages qui l'utilisent encore.
$bdd = $pdo;

setlocale(LC_TIME, 'fr_FR.utf8', 'fra');

// Changent à chaque modification, pour que les navigateurs rechargent les fichiers.
$versionCss = filemtime(__DIR__ . '/style/style22.css');
$versionJs  = filemtime(__DIR__ . '/js/site.js');

$news = $pdo->query('SELECT * FROM news ORDER BY num ASC')->fetchAll();
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($titrePage) ? htmlspecialchars($titrePage) . ' | GSFM' : 'GSFM | Groupe Sportif Franches-Montagnes' ?></title>
    <meta property="og:description" content="course des franches, course, jura, franches-montagnes, le noirmont, course à pied, gsfm, groupe sportif, trail, course nature">
    <meta property="og:image" content="/images/CouvertureClub.jpg">
    <meta name="theme-color" content="#013a59">
    <link rel="icon" href="gsfm.png" type="image/png" sizes="32x32">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Oldenburg&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.0.3/dist/leaflet.css">
    <link rel="stylesheet" href="/style/style22.css?v=<?= $versionCss ?>">

    <script src="https://unpkg.com/leaflet@1.0.3/dist/leaflet.js"></script>
    <script src="/js/site.js?v=<?= $versionJs ?>" defer></script>
</head>
<body>

<header class="entete">
    <div class="entete-contenu">
        <a class="entete-logo" href="index.php"><img src="images/logo_GSFM.png" width="2268" height="1134" alt="GSFM, accueil"></a>
        <button class="menu-bouton" type="button" aria-expanded="false" aria-controls="menu-principal">
            <i class="fa fa-bars" aria-hidden="true"></i> Menu
        </button>
        <?php include __DIR__ . '/menu_vertical.php'; ?>
    </div>
</header>

<?php if ($news): ?>
<div class="news">
    <ul class="news-liste">
        <?php foreach ($news as $new): ?>
            <li><i class="fa fa-bullhorn" aria-hidden="true"></i> <span><?= $new['text'] ?></span></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>
