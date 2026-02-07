         
         <?php
            session_start();
           $index=true;//indique que nous sommes sur la page d'accueil
            include 'header.php';
            include 'navbar.php';
            ?>
         <main>
            <div class="container text-black text-center py-3 mt-5"><!--margin top pour eviter le chevauchement avec la navbar-->
                 <h1>Bienvenue <?=   $_SESSION['user_prenom'] ?? 'Invité' ?> <?=  $_SESSION['user_nom'] ?? '' ?>Sur L2GL APP</h1>
             </div>
         </main>

         <?php include 'footer.php'; ?>