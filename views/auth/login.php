         <?php
         session_start();
          $login = true;
            include '../../header.php';
            include '../../navbar.php';

            $errorMessage = $_SESSION['error'] ?? null; //récupérer le message d'erreur s'il existe
            unset($_SESSION['error']); //supprimer le message d'erreur après l'avoir affiché
            ?>
            ?>
         <main>
             <div class="container text-black text-center py-3 mt-5">
                 <h1>Connectez-vous</h1>
             </div>
              <?php if(isset($errorMessage)): //vérifier si un message d'erreur existe?> 
             <div class="alert alert-danger" role="alert">
                <?php echo $errorMessage; ?>
             </div>
                <?php endif //fin du if?> 

             <div class="container">
                 <form action="/actions/auth/login_action.php" method="POST">
                    
                     <div class="mb-3">
                         <label for="email" class="form-label">Email</label>
                         <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email">
                     </div>
                     <div class="mb-3">
                         <label for="password" class="form-label">Mot De Passe</label>
                         <input type="password" class="form-control" id="password" placeholder="entrer votre mot de passe" name="password">
                     </div>
                     <div class="col-12">
                         <button type="submit" class="btn btn-primary">Se connecter</button>
                     </div>

                 </form>
             </div>
         </main>


         <?php include '../../footer.php'; ?>