<?php

try
{
echo $_POST['num'];

$supp= $_POST['num'];
echo $supp;

    $pdo_options[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
	require_once __DIR__ . '/../includes/MysqlConnect.php';
	$bdd = $pdo;

	$req = $bdd->prepare('DELETE FROM Event_2 WHERE ID=?');
	$req->execute(array(
	$_POST['num'],
	));

header('Location: modif_event.php');

}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
?>