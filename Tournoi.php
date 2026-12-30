<?php
$titrePage = 'Tournoi unihockey';

$infos = [
    ['fa-calendar-o', 'samedi 20 novembre 2027'],
    ['fa-map-marker', 'Salle polyvalente, Le Noirmont'],
    ['fa-cutlery', 'Restauration disponible sur place'],
    ['fa-shower', 'Vestiaires et douches disponibles sur place'],
];

// Titre, podium, classement PDF, photo
$resultats = [
    ['2026 : Petit tournoi', ["Les Dragons", 'Red Tigers', 'FC Bayern Moniques'], '', ''],
    ['2026 : Grand tournoi', ['Les Rugueux', 'HC Cuites sans frontières', 'La 5s'], '', ''],
    ['2025 : Petit tournoi', ["Les mouillés d'chaud", 'Très cru', 'Les Rugueux'], '', ''],
    ['2025 : Grand tournoi', ['FC Bayern Monique', 'Les Rastas Rhockey', 'HC Lugano'], '', ''],
    ['2024 : Petit tournoi', ['Marina Coiffure', 'Le Real du Noirmont', 'Le Bayern de Monique'], 'Classement final petit tournoi2024.pdf', 'Vainqueur petit tournoi 2023.jpg'],
    ['2024 : Grand tournoi', ['Glovelier Sharks', "Les Chasseurs d'Apéro", 'Creew’N'], 'Classement final grand tournoi2024.pdf', 'Les finalistes du Grand Tournoi2024.jpg'],
];

$classements2023 = [
    'Classement final grand tournoi'  => 'Classement final grand tournoi2023.pdf',
    'Classement final petit tournoi'  => 'Classement final petit tournoi2023.pdf',
    'Phase de poules grand tournoi'   => 'Classement phase de poules grand tournoi2023.pdf',
    'Phase de poules petit tournoi'   => 'Classement petit tournoi phase de poules2023.pdf',
];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include __DIR__ . '/head.php'; ?>

<img class="banniere" src="images/CouvertureTournoiV2.jpg" width="5000" height="1167" alt="">

<main class="page">
    <h1 class="invisible">Tournoi unihockey</h1>

    <section class="carte evenement">
        <div class="evenement-texte">
            <h2>Édition 2027</h2>
            <ul class="infos">
                <?php foreach ($infos as [$icone, $texte]): ?>
                    <li><i class="fa <?= $icone ?>" aria-hidden="true"></i> <span><?= $texte ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <img class="evenement-image" src="images/Tournoi2025_2.jpg" width="1600" height="1200" alt="Le tournoi 2025"
             data-diaporama="images/Tournoi2025_2.jpg|images/Tournoi2025_3.jpg|images/Tournoi2025_4.jpg|images/Tournoi2025_1.jpg">
    </section>

    <section class="section">
        <h2>Deux petits tournois</h2>
        <div class="grille">
            <article class="carte">
                <h3>Premier tournoi</h3>
                <ul class="infos">
                    <li><i class="fa fa-users" aria-hidden="true"></i> <span>2 adultes et 3 enfants 2011 et plus jeunes</span></li>
                    <li><i class="fa fa-clock-o" aria-hidden="true"></i> <span>11h00 à 14h00 (horaire provisoire)</span></li>
                </ul>
            </article>
            <article class="carte">
                <h3>Deuxième tournoi</h3>
                <ul class="infos">
                    <li><i class="fa fa-users" aria-hidden="true"></i> <span>4 adultes</span></li>
                    <li><i class="fa fa-clock-o" aria-hidden="true"></i> <span>17h00 à 20h00 (horaire provisoire)</span></li>
                </ul>
            </article>
        </div>
    </section>

    <section class="section">
        <h2>Inscriptions</h2>
        <div class="carte">
            <ul class="infos">
                <li><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> <span>Dans les 2 tournois, le nombre d'équipes est limité.</span></li>
                <li><i class="fa fa-info-circle" aria-hidden="true"></i> <span>Les intéressés recevront des informations complémentaires après la séance du comité du 9 novembre.</span></li>
                <li><i class="fa fa-envelope-o" aria-hidden="true"></i> <span>Joly Michel, <a href="tel:0792764219">079 276 42 19</a> ou <a href="mailto:michel.joly53@gmail.com">michel.joly53@gmail.com</a></span></li>
            </ul>
        </div>
    </section>

    <section class="section">
        <h2>Résultats</h2>
        <div class="grille grille-large">
            <?php foreach ($resultats as [$titre, $podium, $pdf, $photo]): ?>
                <article class="carte">
                    <h3><i class="fa fa-trophy" aria-hidden="true"></i> <?= $titre ?></h3>
                    <ol class="podium">
                        <?php foreach ($podium as $equipe): ?><li><?= $equipe ?></li><?php endforeach; ?>
                    </ol>
                    <?php if ($photo): ?>
                        <a href="images/<?= rawurlencode($photo) ?>"><img class="photo-resultat" src="images/<?= rawurlencode($photo) ?>" width="1600" height="1200" alt="Photo du tournoi" loading="lazy"></a>
                    <?php endif; ?>
                    <?php if ($pdf): ?>
                        <a href="pdf/<?= rawurlencode($pdf) ?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> Classement final</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
            <article class="carte">
                <h3><i class="fa fa-trophy" aria-hidden="true"></i> 2023</h3>
                <ul class="infos">
                    <?php foreach ($classements2023 as $libelle => $pdf): ?>
                        <li><i class="fa fa-file-pdf-o" aria-hidden="true"></i> <a href="pdf/<?= rawurlencode($pdf) ?>" target="_blank"><?= $libelle ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
