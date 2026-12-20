<?php
// updatePerson.php : met à jour la personne dont l'id est donné

// Récupération des données envoyées par formUpdate.php
$id = $_POST["valId"];
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Connexion au serveur (port 3307 = MariaDB sur ce PC ; remettre 3306 avant de rendre)
$conn = mysqli_connect("localhost", "root", "", "db_persons", 3307);

// Requête préparée : le WHERE limite la modification à la personne choisie
$stmt = mysqli_prepare($conn, "UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
// "ssdi" : deux chaînes, un nombre décimal, un entier
mysqli_stmt_bind_param($stmt, "ssdi", $nom, $prenom, $points, $id);
mysqli_stmt_execute($stmt);

// Fermeture
mysqli_stmt_close($stmt);
mysqli_close($conn);

// Redirection vers la page principale
header("Location: index.php");
exit;
?>
