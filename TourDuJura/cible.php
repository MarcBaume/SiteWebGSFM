<?php
  include("Header.php"); 
?>
   <body>
  <div id="corps">


<div id="info">
<Center>
	<img src="images/LogoTourDuJura.jpg" width="70%" alt=""  align="center"  />
</center>

<!-- End Preload Script -->
   <body>
<?
    // On se connecte à MySQL
 require_once __DIR__ . '/../includes/config.php';
 require_once __DIR__ . '/../includes/requete.php';
 $con = mysqli_connect(HOSTNAME_DB, USER_DB, PASSWORD_DB);
if (!$con)
  {
  die('Could not connect: ' . mysql_error());
  }
  else
  {
  
  mysqli_select_db($con ,'dxvv_jurachrono' );
}
  
//ajout inscription
try
{
if (strlen($_POST['prenom']) > 0 ) 
{
$Nom=ucwords(strtolower($_POST['nom']));
$localite= ucwords( strtolower($_POST['ville']));

$sql = 'INSERT INTO TourDuJura (`Nom`, `Prenom`, `Localite`,`Annee`,`Telephone`,`Remarques`, `email`,`IDParcours`)
 VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

// Une inscription par parcours coché (Parcours1 à Parcours27)
for ($i = 1; $i <= 27; $i++)
{
	$parcours = $_POST['Parcours'.$i] ?? 0;
	if ($parcours > 0)
	{
		$ok = requetePreparee($con, $sql, [
			$Nom,
			$_POST['prenom'],
			$localite,
			$_POST['date'] ?? '',
			$_POST['Telephone'] ?? '',
			$_POST['Remarque'] ?? '',
			$_POST['email'] ?? '',
			$parcours,
		]);
		if (!$ok)
		{
			echo "Error insert : Informations" . mysqli_error($con);
		}
	}
}
mysqli_close($con);

	

     mail($_POST['email'], 'Confirmation site web', "Bonjour ".$_POST['prenom']." ".$_POST['Nom'] .","."\n".
	 "Votre inscription est enregistrée, le Jura défi Chrono vous souhaite une bonne Course au Tour du Jura  ".
	 "\n"."Vous pouvez consulter votre inscription sur la liste des points de passage" );
	 ?> 

</br>
</br>

Votre inscription a été validée, veuillez vérifier si votre Nom est inscrit. </br>
dans la liste des athlètes inscrits si il ne se trouve pas dans l'heure qui suis, envoyez un mail à l'adresse suivante: marcbaume12@gmail.com
 </br>
 </br>
 
 <li>
 <a href="index2021.php">Retour page accueil</a>
 </li>
</br>
</br>
<?php
}
}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
?>

</br>

<p class="titleCenter">Partenaire </p>
<fieldset>
<table width="100%">
<tr>
<td>
<center>
	<img src="images/logo_GSFM.jpg" height="100px" alt=""  align="center"  />
</center>
</td>
<td>
<Center>
	<img src="images/bfm.jpg" height="100px" alt=""  align="center"  />
</center>
</td>
<td>
<Center>
	<img src="images/mulebar.png" height="100px" alt=""  align="center"  />
</center>
</td>
<td>
<Center>
	<img src="images/lepays.png" height="60px" alt="" align="center"  />
</center>
</td>
<td>
<Center>
	<img src="images/Miserez.png" height="80px" alt="" align="center"  />
</center>
</td>
<td>
<Center>
	<img src="images/mobiliere.jpg" height="80px" alt="" align="center"  />
</center>
</td>
</tr>
</TABLE>
</fieldset>
</div>
</div>
</body>
</html>



