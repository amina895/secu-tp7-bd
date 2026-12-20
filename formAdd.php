<?php // formAdd.php : formulaire d'ajout d'une personne ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter</title>
</head>
<body>
    <!-- Les données sont envoyées à addPerson.php avec la méthode POST -->
    <form action="addPerson.php" method="POST">
        <p>Nom: <input type="text" name="valNom" id="form_nom"></p>
        <p>Prénom: <input type="text" name="valPrenom" id="form_prenom"></p>
        <p>Points: <input type="text" name="valPoints" id="form_points"></p>
        <p><input type="submit" value="Insérer"></p>
        <p><a href="index.php">Annuler</a></p>
    </form>
</body>
</html>
