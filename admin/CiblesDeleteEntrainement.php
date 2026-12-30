
<?php

try
{
echo $_POST['supp'];

$supp= $_POST['supp'];
echo $supp;

    $pdo_options[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
	require_once __DIR__ . '/../includes/MysqlConnect.php';
	$bdd = $pdo;

	$req = $bdd->prepare('DELETE FROM Entrainement WHERE ID=?');
	$req->execute(array(
	$_POST['supp'],
	));

header('Location: modif_entrainement.php');

}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
?>


