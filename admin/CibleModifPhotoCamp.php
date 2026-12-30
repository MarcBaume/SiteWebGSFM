<?php
/**
 * Enregistre la photo envoyée depuis modif_camp.php.
 *
 * Seules de vraies images sont acceptées. Le nom et l'extension sont choisis
 * ici, jamais par le visiteur : un fichier PHP ne peut donc pas être déposé.
 */
const TAILLE_MAX = 10 * 1024 * 1024; // 10 Mo

const EXTENSIONS = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG  => 'png',
    IMAGETYPE_GIF  => 'gif',
    IMAGETYPE_WEBP => 'webp',
];

function refuser($message)
{
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    exit($message);
}

$fichier = $_FILES['photo'] ?? null;
$page    = $_POST['page'] ?? '';

if (!is_string($page) || $page === '') {
    refuser('Page à modifier non précisée.');
}
if (!$fichier || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
    refuser('Aucune photo choisie.');
}
if (in_array($fichier['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $fichier['size'] > TAILLE_MAX) {
    refuser('Photo trop lourde.');
}
if ($fichier['error'] !== UPLOAD_ERR_OK) {
    refuser('Erreur lors de la transmission du fichier.');
}

// Le type est lu dans le contenu du fichier, pas dans son nom.
$infos = @getimagesize($fichier['tmp_name']);
if (!$infos || !isset(EXTENSIONS[$infos[2]])) {
    refuser('Format refusé : envoyez une image JPG, PNG, GIF ou WebP.');
}

require_once __DIR__ . '/../includes/MysqlConnect.php';

$photo = 'photo_' . bin2hex(random_bytes(8)) . '.' . EXTENSIONS[$infos[2]];
if (!move_uploaded_file($fichier['tmp_name'], __DIR__ . '/../images/' . $photo)) {
    refuser('Erreur lors du déplacement du fichier.');
}

$pdo->prepare('UPDATE `accueil` SET `photo`=? WHERE page=?')->execute([$photo, $page]);

header('Location: modif_accueil.php');
