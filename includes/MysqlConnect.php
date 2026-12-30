<?php
/**
 * Connexion MySQL unique du site.
 *
 * À inclure avec require_once. Fournit $pdo.
 * Les paramètres viennent de config.php (fichier .env du serveur).
 */
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . HOSTNAME_DB . ';dbname=' . NAME_DB . ';charset=utf8',
        USER_DB,
        PASSWORD_DB,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    // Le détail va dans le journal du serveur, jamais à l'écran.
    error_log('Connexion MySQL impossible : ' . $e->getMessage());

    if (!headers_sent()) {
        http_response_code(503);
    }
    exit('Le site est momentanément indisponible. Merci de réessayer plus tard.');
}
