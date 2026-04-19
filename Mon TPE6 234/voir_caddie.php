<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<?php
 include("variables.inc.php");
?>
<html>
<head>
<title>Librairie - validation de la commande</title>
<link href="look.css" rel="stylesheet" type="text/css"/>
</head>
<body>
<div class='titre'><a href='boutique.php'>Boutique <i>Librairie</i></a></div>
<div class='caddie'>
<?php
$montant=0;
$listeproduits=" ";
$_COOKIE['monpanier'][0]=' ';
$db = mysqli_connect("localhost", "root", "");
mysqli_select_db($db,"librairie");
$sql="select * from livres where codeLivre IN (".$_COOKIE['monpanier'].") ";
$resultat=mysqli_query($db,$sql);  
print("<table width='90%'>");
$tab=array_count_values(str_split(",". $_COOKIE['monpanier']));
while ($livre=mysqli_fetch_array($resultat))
{
print("<tr><td class=='produit'>");
print("[".$livre['REF']."] ".$livre['titre']);
print("(x "*$tab[$livre['codeLivre']].")");
print("</td><td class='montant'>");
print($livre['pu']*$tab[$livre['codeLivre']]);
print("</td></td>");
$montant +=$livre['pu']*$tab[$livre['codeLivre']];
$listeproduits.=','.$livre['REF'];
}
$listeproduits[0]=' ';
$montant +=1000; //frais de livraison
print("<tr><td class='total'>Montant + Frais (1000) </td>");
print("<td class='total'>$montant </td></tr>");
print("</table>");
mysqli_close($db);
?>
<form action="enreg_cde.php" method="post">
<input type="hidden" name="montant" value="<?php echo $montant; ?>"/>
<input type="hidden" name="listesproduits" value="<?php echo $listeproduits; ?>"/>
<?php
if (!empty($_COOKIE['monprofil']))
{
$tab_tmp=str_split(";;".$_COOKIE['monprofil']);
$i=0;
while($tab_tmp[$i])
{
list($nom,$val)=str_split("=",$tab_tmp[$i]);
$tab_profil[$nom]=$val;
}
}
?>
<br/><label> Nom : </label>
<input type="text" name="nom" value="<?php echo $tab_profil['nomPrenomCli']?>" />
<br/><label> Adresse : </label>
<input type="text" name="adresse" value="<?php echo $tab_profil['adresse']?>" />
<input type="submit" value="Enregistrer la commande"/>
</form>
</div>
</body>
</html>

