<?php
// persons.php : affiche le contenu de la table person

// Connexion au serveur (port 3307 = MariaDB sur ce PC ; remettre 3306 avant de rendre)
$conn = mysqli_connect("localhost", "root", "", "db_persons", 3307);

// Lecture de toutes les lignes, triées par id
$result = mysqli_query($conn, "SELECT id, nom, prenom, points FROM person ORDER BY id");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <table border="1">
        <?php // Une ligne HTML pour chaque personne ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["nom"]); ?></td>
                <td><?php echo htmlspecialchars($row["prenom"]); ?></td>
                <td><?php echo $row["points"]; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
<?php
// Fermeture de la connexion
mysqli_close($conn);
?>
