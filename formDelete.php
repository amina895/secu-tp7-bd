<?php // formDelete.php : formulaire de suppression d'une personne ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer</title>
</head>
<body>
    <!-- Seul l'id est nécessaire pour supprimer -->
    <form action="deletePerson.php" method="POST">
        <p>Id: <input type="text" name="valId" id="form_id"></p>
        <p><input type="submit" value="Supprimer"></p>
        <p><a href="index.php">Annuler</a></p>
    </form>
</body>
</html>
