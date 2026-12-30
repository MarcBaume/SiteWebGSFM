<?php
/**
 * Menu principal. Il est affiché par head.php ; les anciennes pages qui
 * l'incluent encore elles-mêmes ne l'affichent pas une deuxième fois.
 */
if (defined('MENU_AFFICHE')) {
    return;
}
define('MENU_AFFICHE', true);

$liensMenu = [
    'index.php'   => 'Accueil',
    'https://defichrono.ch/pages/informations.php?IdRace=168' => 'Course des Franches',
    'club.php'    => 'Le Club',
    'Tournoi.php' => 'Tournoi unihockey',
    'camp.php'    => 'Camp Tenero',
    'photo.php'   => 'Photos',
];
$pageCourante = basename($_SERVER['SCRIPT_NAME']);
?>
<nav class="menu" id="menu-principal" aria-label="Menu principal">
    <?php foreach ($liensMenu as $adresse => $libelle): ?>
        <a href="<?= htmlspecialchars($adresse) ?>"<?= $adresse === $pageCourante ? ' aria-current="page"' : '' ?>><?= $libelle ?></a>
    <?php endforeach; ?>
</nav>
