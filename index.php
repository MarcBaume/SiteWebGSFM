<?php
require_once __DIR__ . '/includes/MysqlConnect.php';

$evenements    = $pdo->query('SELECT * FROM calendrier ORDER BY ind ASC')->fetchAll();
$entrainements = $pdo->query('SELECT * FROM Entrainement ORDER BY num ASC')->fetchAll();

/** Protège une valeur placée dans un attribut HTML. */
function attribut($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8', false);
}

/** Affiche une ligne « icône + texte ». $html est affiché tel quel ; $icone peut être vide. */
function ligneInfo($icone, $html)
{
    ?>
    <div><?php if ($icone !== ''): ?><i class="fa <?= $icone ?> icone"></i><?php endif; ?></div>
    <div><p><?= $html ?></p></div>
    <?php
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php include __DIR__ . '/head.php'; ?>

<img id="images" class="diaporama" src="images/membre.png" alt="Membres du club">

<section class="calendrier paragraphe2">
    <?php foreach ($evenements as $evenement): ?>
        <article class="evenement">
            <div class="title"><?= $evenement['Titre'] ?></div>
            <div class="paragraphe evenement-corps">
                <div class="evenement-colonne">
                    <div class="infos">
                        <?php
                        ligneInfo('fa-calendar-o', $evenement['date']);
                        if (strlen((string) $evenement['heure']) > 1) {
                            ligneInfo('fa-clock-o', $evenement['heure']);
                        }
                        ligneInfo('fa-map-marker', $evenement['lieu']);
                        if (strlen((string) $evenement['pathWeb']) > 1) {
                            ligneInfo('fa-info-circle', '<a class="lien-info" href="' . attribut($evenement['pathWeb']) . '">plus d\'informations...</a>');
                        }
                        ?>
                    </div>
                </div>
                <div class="evenement-colonne">
                    <img class="ImgVignette" src="<?= attribut($evenement['pathImage']) ?>" alt="">
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<section class="entrainements">
    <div class="title">Entrainements</div>
    <div class="paragraphe2">
        <?php foreach ($entrainements as $entrainement): ?>
            <article class="entrainement">
                <div class="title"><?= $entrainement['jour'] ?></div>
                <div class="paragraphe">
                    <div class="infos">
                        <?php
                        ligneInfo('fa-map-marker', $entrainement['lieu']);
                        ligneInfo('fa-clock-o', $entrainement['debut'] . ' - ' . $entrainement['fin']);
                        ligneInfo('', $entrainement['activite']);
                        ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<a class="lien-club" href="club.php">
    <div class="title">Le Club</div>
    <div class="paragraphe2"><img src="vignettes/VignettesClub.png" alt="Le Club"></div>
</a>

<?php include __DIR__ . '/sponsors.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>

<script>
(function () {
    var photos = ['membre.png', 'membre1.png', 'membre2.png', 'membre3.png', 'membre4.png'];
    var diaporama = document.getElementById('images');
    var position = 0;

    setInterval(function () {
        position = (position + 1) % photos.length;

        // L'image n'est remplacée qu'une fois chargée, pour éviter un clignotement.
        var image = new Image();
        image.onload = function () {
            diaporama.src = image.src;
        };
        image.src = 'images/' + photos[position];
    }, 4000);
})();
</script>
</body>
</html>
