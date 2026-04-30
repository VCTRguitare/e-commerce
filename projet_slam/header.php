<header>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <?php
            if (isset($_SESSION['user_id'])) {
                echo '<li><a href="deconnexion.php">Déconnexion</a></li>';
            } else {
                echo '<li><a href="se_connecter.php">Se connecter</a></li>';
            }
            ?>
            <li><a href="profil.php">Mon profil</a></li>
            <li><a href="panier.php">Mon panier</a></li>
            <?php
            if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                echo '<li><a href="admin.php">Admin</a></li>';
                echo '<li><a href="affichage_logs.php">Logs</a></li>';
            }
            ?>
        </ul>
    </nav>
</header>