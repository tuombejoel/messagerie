<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gestion_ecole";

//pour Créer une nouvelle connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    // Afficher une erreur et arrêter l'exécution si la connexion échoue
    die("Connexion échouée : " . $conn->connect_error);
}
?>