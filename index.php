<?php
// index.php : page principale de la mini-application

// Connexion au serveur (port 3307 = MariaDB sur ce PC ; remettre 3306 avant de rendre)
$conn = mysqli_connect("localhost", "root", "", "db_persons", 3307);
$result = mysqli_query($conn, "SELECT id, nom, prenom, points FROM person ORDER BY id");

$lignes = 0; // nombre de personnes
$total = 0;  // somme des points
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <style>
        table { border-collapse: collapse; width: 600px; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        th { background: #0a7ab8; color: white; }
    </style>
</head>
<body>
    <table>
        <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th></tr>
        <?php while ($row = mysqli_fetch_assoc($result)) {
            $lignes++;
            $total += $row["points"];
        ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["nom"]); ?></td>
                <td><?php echo htmlspecialchars($row["prenom"]); ?></td>
                <td><?php echo $row["points"]; ?></td>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="2"><?php echo $lignes; ?> ligne(s)</td>
            <td colspan="2">Total point(s) = <?php echo $total; ?></td>
        </tr>
    </table>
    <p>
        <a href="dateJson.php">Console Tableau</a> |
        <a href="formDelete.php">Supprimer</a> |
        <a href="formUpdate.php">Modifier</a> |
        <a href="formAdd.php">Ajouter</a>
    </p>
</body>
</html>
<?php mysqli_close($conn); ?>
