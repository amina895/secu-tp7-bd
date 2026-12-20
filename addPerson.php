<?php
// addPerson.php : insère dans la table person les données du formulaire

// Récupération des données envoyées par formAdd.php
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Connexion au serveur (port 3307 = MariaDB sur ce PC ; remettre 3306 avant de rendre)
$conn = mysqli_connect("localhost", "root", "", "db_persons", 3307);

// Requête préparée : protège contre les injections SQL (l'id est automatique)
$stmt = mysqli_prepare($conn, "INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)");
// "ssd" : deux chaînes (string) et un nombre décimal (double)
mysqli_stmt_bind_param($stmt, "ssd", $nom, $prenom, $points);
mysqli_stmt_execute($stmt);

// Fermeture
mysqli_stmt_close($stmt);
mysqli_close($conn);

// Redirection vers la page principale
header("Location: index.php");
exit;
?>
