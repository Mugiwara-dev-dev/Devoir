<?php
require 'db.php';

function getProduitByLibelle($libelle) {
  global $connexion; // Utilisation de la variable de connexion globale
  $sql = "SELECT * FROM produits WHERE libelle = :libelle"; // Requete SQL avec parametre
  $stmt = $connexion->prepare($sql); // Preparation de la requete
    $stmt->execute([':libelle' => $libelle]); // Execution de la requete avec liaison du parametre
    return $stmt->fetch(); // Recuperation du resultat
}
 function createProduit($libelle, $description, $prix, $quantite) {
  global $connexion; // Utilisation de la variable de connexion globale
    $sql = "INSERT INTO produits (libelle, description, prix, quantite) VALUES (:libelle, :description, :prix, :quantite)"; // Requete SQL avec parametres
         $stmt = $connexion->prepare($sql); // Preparation de la requete
         $stmt->bindParam(':libelle', $libelle); // Liaison des parametres
         $stmt->bindParam(':description', $description);
         $stmt->bindParam(':prix', $prix);
         $stmt->bindParam(':quantite', $quantite);
         return $stmt->execute();
 }