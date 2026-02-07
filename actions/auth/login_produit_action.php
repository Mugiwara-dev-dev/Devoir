<?php
session_start();
require '../../database/produit_db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   if (!empty($_POST['libelle']) && !empty($_POST['description']) && !empty($_POST['prix']) && !empty($_POST['quantite'])) {

      $libelle = $_POST['libelle'];
      $description = $_POST['description'];
      $prix = $_POST['prix'];
      $quantite = $_POST['quantite'];
      // Verifier si le produit existe deja
      if (!getProduitByLibelle($libelle)) {
         createProduit($libelle, $description, $prix, $quantite);// Enregistrer le produit
         header("Location: /produit.php");
         exit();
      } else $_SESSION['error'] = "Un produit avec ce libelle existe deja."; // Produit existe deja

   } else $_SESSION['error'] = "Veuillez remplir tous les champs obligatoires.";
}
header("Location: /views/auth/add_prod.php");
exit();

