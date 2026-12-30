<?php

try
{
    $pdo_options[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
	require_once __DIR__ . '/../includes/MysqlConnect.php';
	$bdd = $pdo;
$req = $bdd->prepare('INSERT INTO Event_2(date,nom,lieu) VALUES(?,?,?)');
	$req->execute(array(
	$_POST['date'],
$_POST['nom'],
$_POST['lieu'],
	));
header('Location: modif_event.php');

}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
?>
