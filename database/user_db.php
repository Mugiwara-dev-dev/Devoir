<?php
require 'db_connection.php';

 function getUserByEmail($email){
     global $connexion; // Utilisation de la variable de connexion globale
     $sql = "SELECT * FROM users WHERE email =:email"; // Requete SQL avec parametre
        $stmt = $connexion->prepare($sql);// Preparation de la requete
        $stmt->execute([':email' => $email]);// Execution de la requete avec liaison du parametre
        return $stmt->fetch();// Recuperation du resultat
 }

 function registerUser($nom, $prenom, $email, $password){
    global $connexion; // Utilisation de la variable de connexion globale
      $sql = "INSERT INTO poduits (libelle, description, prix, quantite) VALUES (:libelle, :description, :prix, :quantite)"; // Requete SQL avec parametres
         $stmt = $connexion->prepare($sql); // Preparation de la requete
         $stmt->bindParam(':libelle', $libelle); // Liaison des parametres
         $stmt->bindParam(':description', $description);
         $stmt->bindParam(':prix', $prix);
         $stmt->bindParam(':quantite', $quantite);
         return $stmt->execute();
 }