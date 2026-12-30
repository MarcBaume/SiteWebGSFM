<?php
$titrePage = 'Le Club';

$comite = [
    ['Président', 'Patrick Jeanbourquin', '078/629.55.74', 'jeanbourquin_p@yahoo.fr', ''],
    ['Vice Président', 'Claude Oeuvray', '078/862.89.57', '', ''],
    ['Trésorier', 'Michel Joly', '079/276.42.19', '', ''],
    ['Secrétaire', 'Noémie Montagnat-Rentier', '078/612.60.03', '', 'Renseignements inscriptions au club adultes'],
    ['Responsable promotion du club', 'Céline Dubois', '079/355.82.60', '', 'Renseignements entraînements, JS, inscriptions au club des enfants'],
    ['Responsable communication / Informations', 'Mavi Garcia', '076/331.31.02', '', ''],
];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include __DIR__ . '/head.php'; ?>

<main class="page">
    <h1>Le club</h1>

    <div class="carte evenement">
        <div class="evenement-texte">
            <p>Nous sommes un groupe pratiquant principalement la course à pied. Le groupe est ouvert aux enfants et aux adultes.</p>
            <p>Si vous avez envie de vous entraîner avec une bonne équipe, nous serons ravis de vous accueillir.</p>
            <a class="bouton-lien" href="formulaire_club.php">Formulaire d'inscription</a>
        </div>
        <a class="evenement-image" href="images/img_accueil2.jpg"><img src="images/img_accueil2.jpg" width="1200" height="800" alt="Les membres du club"></a>
    </div>

    <section class="section" id="contacts">
        <h2>Contacts</h2>
        <p><a href="mailto:information.gsfm@gmail.com">information.gsfm@gmail.com</a></p>
        <div class="grille">
            <?php foreach ($comite as [$fonction, $nom, $telephone, $email, $remarque]): ?>
                <article class="carte">
                    <p class="fonction"><?= $fonction ?></p>
                    <h3><?= $nom ?></h3>
                    <ul class="infos">
                        <li><i class="fa fa-phone" aria-hidden="true"></i> <a href="tel:<?= preg_replace('/\D/', '', $telephone) ?>"><?= $telephone ?></a></li>
                        <?php if ($email): ?>
                            <li><i class="fa fa-envelope-o" aria-hidden="true"></i> <a href="mailto:<?= $email ?>"><?= $email ?></a></li>
                        <?php endif; ?>
                    </ul>
                    <?php if ($remarque): ?><p class="remarque"><?= $remarque ?></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <h2>Liens</h2>
        <div class="boutons">
            <a class="bouton-lien secondaire" href="http://www.letropheejurassien.ch" target="_blank" rel="noopener">Trophée Jurassien</a>
            <a class="bouton-lien secondaire" href="http://www.4foulees.ch" target="_blank" rel="noopener">4 Foulées</a>
            <a class="bouton-lien secondaire" href="http://juradefi.ch/" target="_blank" rel="noopener">Jura Défi</a>
        </div>
    </section>

    <?php include __DIR__ . '/sponsors.php'; ?>

    <p class="lien-admin"><a href="admin/zone_admin.php"><i class="fa fa-lock" aria-hidden="true"></i> Zone administrateurs</a></p>
</main>

<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
