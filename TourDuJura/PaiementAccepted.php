<?php
  include("Header.php"); 
?>
   <body>
  <div id="corps">


<div id="info">
<Center>
	<img src="images/LogoTourDuJura.jpg" width="70%" alt=""  align="center"  />
</center>

	<h3> Merci pour le paiement du tirage au sort : <?php echo $_GET["nom"] . " ".$_GET["prenom"]?> </h3>
	</br> 
	<?php
	require_once __DIR__ . '/../includes/config.php';
	require_once __DIR__ . '/../includes/requete.php';
	$con = mysqli_connect(HOSTNAME_DB, USER_DB, PASSWORD_DB);
	mysqli_select_db($con ,'dxvv_jurachrono' );
	$sql = 'INSERT INTO Tirage (`Nom`, `Prenom`,`Email`,`Remarque`,`Temps`)
	VALUES (?, ?, ?, ?, ?)';
	$result = requetePreparee($con, $sql, [
		$_GET['nom'] ?? '',
		$_GET['prenom'] ?? '',
		$_GET['email'] ?? '',
		$_GET['Remarque'] ?? '',
		$_GET['temps'] ?? '',
	]);
?>
		 <a style="background:#dfdfdf ; Padding:10px ;color:black"  href="https://www.gsfranches-montagnes.ch/TourDuJura/index.php">
			Retour au site Web
		</a>

</div>
</div>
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
</tr>
</TABLE>
</body>
</html>