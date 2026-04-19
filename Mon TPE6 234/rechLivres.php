<!DOCTYPE html>

<html>
<head>
    <title>Bibliothèque - cathalogue des livres</title>
</head>
<body>
    <h1>RECHERCHE D'UN LIVRE</h1>
    <form action="results.php" method="POST">
        Choisir le champ de recherche :</br>
        <select name="typeRech">
            <option value=""></option>
            <option value="auteur">Auteur</option>
            <option value="titre">titre</option>
            <option value="ISBN">ISBN</option>
        </select>
        </br>
        Entrer le terme de recherche :</br>
        <input name="termeRech" type="text">
        </br>
        <input type="submit" value="rechercher">
        
    </form>


</body>
</html>
