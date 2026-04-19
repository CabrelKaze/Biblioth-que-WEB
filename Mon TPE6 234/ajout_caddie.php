<?php

include("variables.inc.php");
setcookie("monpanier",$_COOKIE['monpanier'].",".$_REQUEST['id']);
header("Location: $url/boutique.php?id=".$_REQUEST['id']);
?>
