<?php
	require_once __DIR__ . '/../includes/config.php';
	require_once __DIR__ . '/../includes/requete.php';
	$con = mysqli_connect(HOSTNAME_DB, USER_DB, PASSWORD_DB);
 
	// Nombre de coureur dans la base de donnée
	mysqli_select_db($con ,'dxvv_jurachrono' );

  $sql2 = 'TRUNCATE TABLE Position2;';
   

 $sql = 'INSERT INTO Position2 (`Nom`,`Prenom`,`Localite`)
    VALUES (?, ?, ?)';
 $valeurs = [
    $_REQUEST['Lng'] ?? '',
    $_REQUEST['Lat'] ?? '',
    $_REQUEST['Heure'] ?? '',
 ];

    // Requette Sql
	if (mysqli_query($con,$sql2))
  {
 
    if (requetePreparee($con, $sql, $valeurs))
    {
      print( 1);
    }
    else
    {
      print( -2);
    }
  }
else
  {
    print( -1);
  echo "Error insert : Informations" . mysqli_error($con);
  }  

?>