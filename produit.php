<?php
session_start();
$produit=true;//indique que nous sommes sur la page des produits
include 'header.php';
include 'navbar.php';
?>
<main>
    <div class="container text-black text-center py-3 mt-5"><!--margin top pour eviter le chevauchement avec la navbar-->
         <h1>Aucun produits disponible</h1>
         <a href="/views/auth/add_prod.php"><button type="button" class="btn btn-success">
              + Ajouter produit
         </button></a>
        
  </div>
</div>

     </div>
 </main>

 <?php include 'footer.php'; ?>

