<?php
// deletePerson.php : supprime la personne dont l'id est donné

// Récupération de l'id envoyé par formDelete.php
$id = $_POST["valId"];

// Connexion au serveur (port 3307 = MariaDB sur ce PC ; remettre 3306 avant de rendre)
$conn = mysqli_connect("localhost", "root", "", "db_persons", 3307);

// Requête préparée : le WHERE évite de supprimer toute la table
$stmt = mysqli_prepare($conn, "DELETE FROM person WHERE id = ?");
// "i" : un entier
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

// Fermeture
mysqli_stmt_close($stmt);
mysqli_close($conn);

// Redirection vers la page principale
header("Location: index.php");
exit;
?>
