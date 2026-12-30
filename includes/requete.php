<?php
/**
 * Exécute une requête SQL préparée avec mysqli.
 *
 * Les valeurs sont envoyées séparément du texte SQL : elles ne peuvent
 * donc jamais modifier la requête. Utiliser un « ? » par valeur.
 *
 * @return mysqli_result|bool le résultat d'un SELECT, true pour les autres
 *                            requêtes, false en cas d'erreur
 */
function requetePreparee($con, $sql, array $valeurs)
{
    $requete = mysqli_prepare($con, $sql);
    if (!$requete) {
        return false;
    }

    $valeurs = array_map('strval', array_values($valeurs));
    mysqli_stmt_bind_param($requete, str_repeat('s', count($valeurs)), ...$valeurs);

    if (!mysqli_stmt_execute($requete)) {
        return false;
    }

    $resultat = mysqli_stmt_get_result($requete);

    return $resultat === false ? true : $resultat;
}
