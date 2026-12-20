<?php
// dateJson.php : affiche le contenu de la table au format JSON

// Connexion au serveur (port 3307 = MariaDB sur ce PC ; remettre 3306 avant de rendre)
$conn = mysqli_connect("localhost", "root", "", "db_persons", 3307);
$result = mysqli_query($conn, "SELECT id, nom, prenom, points FROM person ORDER BY id");

// Toutes les lignes dans un seul tableau PHP
$personnes = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_close($conn);

// Conversion en JSON (les caractères HTML sont échappés par sécurité)
$json = json_encode($personnes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>JSON</title>
</head>
<body>
    <pre><?php echo $json; ?></pre>
    <p><a href="index.php">Retour</a></p>
    <script>
        // Même tableau affiché dans la console (F12)
        console.table(<?php echo $json; ?>);
    </script>
</body>
</html>
