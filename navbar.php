
 <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
                <div class="container-fluid">
                    <a class="navbar-brand" href="index.php">L2GL APP</a>
                   
                 
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <ul class="navbar-nav me-auto mb-2 mb-md-0">
                            <li class="nav-item"> <a class="nav-link <?=  $index ? 'active' : '' ?> " aria-current="page" href="/">Accueil</a></li>
                            <li class="nav-item"> <a class="nav-link <?=  $produit ? 'active' : '' ?> " aria-current="page" href="produit.php">Produits</a></li>
                            <?php if(!isset($_SESSION['user_id'])): ?><!--si l'utilisateur n'est pas connecté, on affiche les liens de connexion et d'inscription-->
                            <li class="nav-item">  <a class="nav-link <?=  $login ? 'active' :'' ?>" href="/views/auth/login.php">Connexion</a></li>
                            <li class="nav-item"> <a class="nav-link <?=  $register ? 'active' :'' ?> " href="/views/auth/register.php">Inscription</a></li>
                            <?php endif //fin du if?>
                        </ul>
                        <?php if(isset($_SESSION['user_id'])): ?>
                        <form action="/actions/auth/logout_action.php" class="d-flex">
                            <button class="btn btn-outline-danger" type="submit">Deconnexion</button>
                        </form>
                        <?php endif //fin du if?>
                    </div>
                </div>
            </nav>
