<?php
session_start() ;
$add_prod=true;//indique que nous sommes sur la page d'ajout de produit
include '../../header.php';
include '../../navbar.php';

$errorMessage = $_SESSION['error'] ?? null; //récupérer le message d'erreur s'il existe
unset($_SESSION['error']); //supprimer le message d'erreur après l'avoir affiché
?>

<main>
     <div class="container text-black text-center py-3 mt-5">
                 <h1>Ajouter un produit</h1>
             </div>
             <?php if(isset($errorMessage)): //vérifier si un message d'erreur existe?> 
             <div class="alert alert-danger" role="alert">
                <?php echo $errorMessage; ?>
             </div>
                <?php endif //fin du if?> 

                 <div class="container">
                 <form action="/actions/auth/create_produit_action.php" method="POST">
                     <div class="mb-3">
                         <label for="libelle" class="form-label">Libelle</label>
                         <input type="text" class="form-control" id="libelle" placeholder="entrer le libelle du produit" name="libelle">
                     </div>
                     <div class="mb-3">
                         <label for="description" class="form-label">Description</label>
                         <input type="text" class="form-control" id="description" placeholder="entrer la description du produit" name="description">
                     </div>
                     <div class="mb-3">
                         <label for="prix" class="form-label">Prix</label>
                         <input type="number" class="form-control" id="prix" placeholder="entrer le prix du produit" name="prix">
                     </div>
                     <div class="mb-3">
                         <label for="quantite" class="form-label">Quantité</label>
                         <input type="number" class="form-control" id="quantite" placeholder="entrer la quantité du produit" name="quantite">
                     </div>
                     <div class="col-12">
                         <button type="submit" class="btn btn-primary">Ajouter le produit</button>
                     </div>

                 </form>
             </div>
</main>
    <?php include '../../footer.php'; ?>
