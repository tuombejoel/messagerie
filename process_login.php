<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password_input = $_POST['password']; // Mot de passe entré par l'utilisateur

    // Requête pour récupérer l'utilisateur par son email
    $sql = "SELECT * FROM utilisateurs WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $hashed_password_from_db = $user['mot_de_passe'];

        // Vérifier si le mot de passe entré correspond au mot de passe haché
        if (password_verify($password_input, $hashed_password_from_db)) {
            // Connexion réussie
            $_SESSION['email'] = $user['email'];
            header("Location: index.php");
            exit();
        } else {
            // Mot de passe incorrect
            header("Location: index.php?error=login_failed");
            exit();
        }
    } else {
        // Utilisateur non trouvé
        header("Location: index.php?error=login_failed");
        exit();
    }
}
?>