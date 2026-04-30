<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (!isset($_SESSION['user_id'])) {
    header('Location: se_connecter.php');
    exit();
}

if (isset($_GET['id_utilisateur']) && $_GET['id_utilisateur'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <?php include 'header.php';
    if (isset($_GET['id_utilisateur']) && $_SESSION['role'] === 'admin') {
        $user_id = $_GET['id_utilisateur'];
        $query_name = "SELECT nom FROM utilisateurs WHERE id = ?";
        $stmt_name = $pdo->prepare($query_name);
        $stmt_name->execute([$user_id]);
        $name = $stmt_name->fetch(PDO::FETCH_ASSOC);
        echo "<h1>Profil de l'utilisateur " . htmlspecialchars($name['nom']) . "</h1>";
    }
    else {
        $user_id = $_SESSION['user_id'];
        echo "<h1>Mon profil</h1>";
    }

    $query = "SELECT nom, email FROM utilisateurs WHERE id = ?";
    $stmt = $pdo->prepare($query);
    if (isset($_GET['id_utilisateur']) && $_SESSION['role'] === 'admin') {
        $stmt->execute([$_GET['id_utilisateur']]);
    }
    else {
        $stmt->execute([$_SESSION['user_id']]);
    }
    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($client) {
        echo "<div class='profile-info'>";
        echo "<p>Nom : " . htmlspecialchars($client['nom']) . "</p>";
        echo "<p>Email : " . htmlspecialchars($client['email']) . "</p></div>";
    }
    else {
        echo "<div class='profile-info'><p>Utilisateur introuvable</p></div>";
    }

    if (!isset($_POST['historique'])) {
        echo "<div class='form-container'><form method='post'>
            <button type='submit' name='historique'>Historique des commandes</button>
            </form></div>";
    } 
    elseif (isset($_POST['historique'])) {
        $history_query = "SELECT commandes.id, commandes.prix_total, commandes.date_commande, commandes.statut, produits.nom AS produit, produits_commandes.quantite FROM commandes
        INNER JOIN produits_commandes ON commandes.id = produits_commandes.id_commande
        INNER JOIN produits ON produits_commandes.id_produit = produits.id
        WHERE commandes.id_client = ? AND commandes.statut = 'validée'
        ORDER BY commandes.date_commande DESC";
        $stmt = $pdo->prepare($history_query);
        if (isset($_GET['id_utilisateur']) && $_SESSION['role'] === 'admin') {
            $stmt->execute([$_GET['id_utilisateur']]);
        }
        else {
            $stmt->execute([$_SESSION['user_id']]);
        }
        $historique = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<div class='display-historique'><p>Vos achats passés:</p>";
        for ($i = 0; $i < count($historique); $i++) {
            if (isset($historique[$i-1]) && $historique[$i]['date_commande'] == $historique[$i-1]['date_commande']) {
                echo "<p>" . htmlspecialchars($historique[$i]['produit']) . " : " . htmlspecialchars($historique[$i]['quantite']) . "</p>";
            }
            else {
                echo "<div class='historique-item'><p>Commande du " . htmlspecialchars($historique[$i]['date_commande']) . "</p>";
                echo "<p>" . htmlspecialchars($historique[$i]['produit']) . "  : " . htmlspecialchars($historique[$i]['quantite']) . "</p>";
            }
            if (isset($historique[$i+1]) && $historique[$i]['date_commande'] != $historique[$i+1]['date_commande']) {
                echo "<p>Prix total: " . htmlspecialchars($historique[$i]['prix_total']) . "€</p></div>";
            }
            elseif (!isset($historique[$i+1])) {
                echo "<p>Prix total: " . htmlspecialchars($historique[$i]['prix_total']) . "€</p></div>";
            }
        }
        echo "</div>";
        if (count($historique) == 0) {
            echo "<div class='display-historique'><p>Aucun achat passé</p></div>";
        }
    }

    echo "<div class='form-container'><form method='post' action='panier.php" . (isset($_GET['id_utilisateur']) ? "?id_utilisateur=" . urlencode($_GET['id_utilisateur']) : "") . "'>
        <button type='submit' name='panier'>". (isset($_GET['id_utilisateur']) ? "Voir le panier de l'utilisateur" : "Voir mon panier") ."</button>
        </form></div>";
    ?>

</body>
</html>