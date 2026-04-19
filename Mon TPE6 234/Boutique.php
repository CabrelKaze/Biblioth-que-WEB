<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<?php
 include("variables.inc.php");
 if (!isset($_REQUEST['id'])) $id=1;
 else $id=$_REQUEST['id'];
?>
<html>
<head>
<title>Librairie - catalogue</title>
<link href="look.css" rel="stylesheet" type="text/css"/>
</head>
<body>
<div class='titre'><a href='boutique.php'>Boutique <i>Librairie</i></a></div>
<table class='catalogue'>
<tr>
<td class='liste'>
<div class='tdTitre'>Nos livres</div>
<?php
$db = mysqli_connect("localhost", "root", "");
mysqli_select_db($db,"librairie");
$sql="select * from $livres";
$resultat = mysqli_query($db,$sql);
while ($livre=mysqli_fetch_array($resultat))
{
print ("-> ");
print ("<a href=".$_SERVER['PHP_SELF']."?id=".$livre['codeLivre'].">".$livre['titre']."</a>");
print ("<br/>");
 }
?>
</td>
<td class='detail'>
<?php
$sql="select * from $livres where codeLivre='$id'";
$resultat=mysqli_query($db,$sql);
$produit =mysqli_fetch_array($resultat);
print("<div class='tdTitre'>[ref :".$produit['REF']."]</div>");
?>
<div class='description'>
<?php
 print("ISBN: ". nl2br($produit['ISBN'])."<br/><br/>");
 print("Auteur : ". nl2br($produit['auteur'])."<br/><br/>");
 print("Stock : ".$produit['stock']."<br/><br/>");
 print("Prix : ".$produit['pu']."<br/><br/>");
 mysqli_close($db);
?>
<form action="ajout_caddie.php" method="post">
<input type="hidden" name="id" value="<?php echo $id; ?>"/>
<input type="submit" value="ajouter au panier"/>
</form>
<?php
if (isset($_COOKIE['monpanier']))
{
print("<div class='panier'>");
$tab=str_split("," .$_COOKIE['monpanier']);
$nblivres=sizeof($tab)-1;
print ("Dans votre panier : ".$nblivres." livre(s)<br/>");
print("<form action='voir_caddie.php' method='POST'>");
print("<input type='submit' value='voir la commande'/></form>");
print("cookie : {".$_COOKIE['monpanier']."}");
print("</div>");
}
?>
</div>
</td>
</tr>
</table>
</body>
</html>

