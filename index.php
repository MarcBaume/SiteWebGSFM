<?php
require_once __DIR__ . '/includes/MysqlConnect.php';

$evenements    = $pdo->query('SELECT * FROM calendrier ORDER BY ind ASC')->fetchAll();
$entrainements = $pdo->query('SELECT * FROM Entrainement ORDER BY num ASC')->fetchAll();

/** Protège une valeur placée dans un attribut HTML. */
function attribut($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8', false);
}

/** Affiche une ligne « icône + texte », sauf si le texte est vide. $html est affiché tel quel. */
function ligneInfo($icone, $html)
{
    if (trim((string) $html) !== '') {
        echo '<li><i class="fa ', $icone, '" aria-hidden="true"></i> <span>', $html, '</span></li>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php include __DIR__ . '/head.php'; ?>

<div class="accueil-photo">
    <img src="images/membre.png" width="1024" height="312" alt="Les membres du club"
         data-diaporama="images/membre.png|images/membre1.png|images/membre2.png|images/membre3.png|images/membre4.png">
</div>

<main class="page">
    <h1 class="invisible">Groupe Sportif Franches-Montagnes</h1>

    <?php if ($evenements): ?>
    <section class="section">
        <h2>Manifestations</h2>
        <?php foreach ($evenements as $evenement): ?>
            <article class="carte evenement">
                <div class="evenement-texte">
                    <h3><?= $evenement['Titre'] ?></h3>
                    <ul class="infos">
                        <?php
                        ligneInfo('fa-calendar-o', $evenement['date']);
                        ligneInfo('fa-clock-o', $evenement['heure']);
                        ligneInfo('fa-map-marker', $evenement['lieu']);
                        ?>
                    </ul>
                    <?php if (strlen((string) $evenement['pathWeb']) > 1): ?>
                        <a class="bouton-lien" href="<?= attribut($evenement['pathWeb']) ?>">Plus d'informations</a>
                    <?php endif; ?>
                </div>
                <?php if (strlen((string) $evenement['pathImage']) > 1): ?>
                    <img class="evenement-image" src="<?= attribut($evenement['pathImage']) ?>" alt="">
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <?php if ($entrainements): ?>
    <section class="section">
        <h2>Entraînements</h2>
        <div class="grille">
            <?php foreach ($entrainements as $entrainement): ?>
                <article class="carte">
                    <h3><?= $entrainement['jour'] ?></h3>
                    <ul class="infos">
                        <?php
                        ligneInfo('fa-map-marker', $entrainement['lieu']);
                        ligneInfo('fa-clock-o', $entrainement['debut'] . ' - ' . $entrainement['fin']);
                        ligneInfo('fa-info-circle', $entrainement['activite']);
                        ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="section">
        <h2>Le Club</h2>
        <div class="carte evenement">
            <div class="evenement-texte">
                <p>Un groupe ouvert aux enfants et aux adultes, qui pratique principalement la course à pied.</p>
                <a class="bouton-lien" href="club.php">Découvrir le club</a>
            </div>
            <img class="evenement-image" src="images/img_accueil2.jpg" width="1200" height="800" alt="" loading="lazy">
        </div>
    </section>

    <?php include __DIR__ . '/sponsors.php'; ?>
</main>

<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
