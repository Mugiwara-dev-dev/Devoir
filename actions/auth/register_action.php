<?php
session_start();
require '../../database/user_db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['password'])) {

      $nom = $_POST['nom'];
      $prenom = $_POST['prenom'];
      $email = $_POST['email'];
      $password = $_POST['password'];
      // Verifier si l'utilisateur existe deja
      if (!getUserByEmail($email)) {
         registerUser($nom, $prenom, $email, $password);// Enregistrer l'utilisateur
         header("Location: /views/auth/login.php");
         exit();
      } else $_SESSION['error'] = "Un compte avec cet email existe deja."; // Utilisateur existe deja

   } else $_SESSION['error'] = "Veuillez remplir tous les champs obligatoires.";
}
header("Location: /views/auth/register.php");
exit();