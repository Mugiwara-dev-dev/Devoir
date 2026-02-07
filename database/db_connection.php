<?php
$host = "localhost"; // Adresse du serveur MySQL
$dbname = "l2_gl_app";// Nom de la base de donnees
$user = "root";// Nom d'utilisateur MySQL
$password = "";// Mot de passe MySQL

// Bloc try-catch pour gerer les erreurs de connexion
try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        
    ];
    $connexion = new PDO($dsn, $user, $password, $options) // Creation de l'objet PDO
     ;
    //die("Connection reussie:". $connexion->getAttribute(PDO::ATTR_CONNECTION_STATUS));

} catch (PDOException $e) {
        // Gestion des exceptions
    die("Connection echouee: " . $e->getMessage()); // Affichage du message d'erreur
}
?>