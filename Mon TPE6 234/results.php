<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<title>Bibliothèque - cathalogue des livres</title>
</head>

<body>
	<h1>RECHERCHE D'UN LIVRE</h1>

<?php
//Reaction des variables de noms courts
$typeRech=$_POST['typeRech'];
$termeRech=$_POST['termeRech'];

$termeRech=trim($termeRech);
if(!$typeRech || !$termeRech){
	echo "vous n'avez entré aucun critère de recherche.Réessayez!:";
	exit;
}
$typeRech=addslashes($typeRech);
$termeRech=addslashes($termeRech);

$db=mysqli_connect("localhost", "root", "");//voir aussi mysql_pconnect

if(!$db){
	echo"Erreur : echec de la connexion a la base de données Essayer plutard:";
	exit;
	
}
mysqli_select_db($db, "librairie");
$query = "select * from livres where " .$typeRech. " like '" .$termeRech. "'";
//voir l'utilisation de la fonction INSTR()dans where par rapport à la clause like
$result=mysqli_query($db, $query);

$num_results = mysqli_num_rows($result);
echo '<p>nombre de livres trouvés:'.$num_results. '</p>';
for($i=0;$i<$num_results;$i++) {//voire boucle while $row=mysql_fetch_array($result){
	$row=mysqli_fetch_array($result);//obtenir chaque
	echo'<p><strong>'.($i+1).'.Titre:';//ordre des livres trouvés
	echo htmlspecialchars(stripslashes($row['titre']));
	echo '</strong><br/>Auteur:';
	echo stripslashes($row['auteur']);
	echo '</strong><br/>REF:';
	echo stripslashes($row['REF']);
	echo'<br/> ISBN:';
	echo stripslashes($row['ISBN']);
	echo '<br/> Qté :';
	echo stripslashes($row['stock']);
	echo'<br/>Prix:';
	echo stripslashes($row['pu']);
	echo'</p>';
}
mysqli_close($db);
?>

</body>
</html>
