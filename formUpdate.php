<?php // formUpdate.php : formulaire de mise à jour d'une personne ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier</title>
</head>
<body>
    <!-- Les données sont envoyées à updatePerson.php avec la méthode POST -->
    <form action="updatePerson.php" method="POST">
        <p>Id: <input type="text" name="valId" id="form_id"></p>
        <p>Nom: <input type="text" name="valNom" id="form_nom"></p>
        <p>Prénom: <input type="text" name="valPrenom" id="form_prenom"></p>
        <p>Points: <input type="text" name="valPoints" id="form_points"></p>
        <p><input type="submit" value="Mettre à jour"></p>
        <p><a href="index.php">Annuler</a></p>
    </form>
</body>
</html>
