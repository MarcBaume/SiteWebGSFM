<?php

$pdo_options[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
	require_once __DIR__ . '/../includes/MysqlConnect.php';
	$bdd = $pdo;

	$req = $bdd->prepare('UPDATE `accueil` SET `titre`=?,`texte`=? WHERE page=?');
$req->execute(array(
	$_POST['titre'],
	$_POST['texte'],
	$_POST['page'],
	));
	header("Location: modif_accueil.php") 



?>