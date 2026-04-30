<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (isset($_GET['id_utilisateur']) && $_GET['id_utilisateur'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_POST['retirer'])) {
    $quantite_produit = $_POST['quantite_produit'];
    $quantite = $_POST['quantite'];
    $prix = $_POST['prix'];
    $prix_total = $_POST['prix_total'];
    $id_produit_commande = $_POST['id_produit_commande'];
    $id_commande = $_POST['id_commande'];

    if (isset($quantite_produit) && is_numeric($quantite_produit) && $quantite_produit < $quantite) {
        $update_query = "UPDATE produits_commandes SET prix = prix - ?, quantite = quantite - ? WHERE id = ?;
        UPDATE commandes SET prix_total = prix_total - ? WHERE id = ?";
        $stmt = $pdo->prepare($update_query);
        $stmt->execute([$prix * $quantite_produit, $quantite_produit, $id_produit_commande, $prix * $quantite_produit, $id_commande]);
    }
    elseif (isset($quantite_produit) && is_numeric($quantite_produit) && $quantite_produit == $quantite) {
        $delete_query = "DELETE FROM produits_commandes WHERE id = ?;
        UPDATE commandes SET prix_total = prix_total - ? WHERE id = ?";
        $stmt = $pdo->prepare($delete_query);
        $stmt->execute([$id_produit_commande, $prix, $id_commande]);
    }
}

if (isset($_POST['vider'])) {
    foreach ($_POST['id_produit_commande'] as $id_produit_commande) {
        $delete_query = "DELETE FROM produits_commandes WHERE id = ?";
        $stmt = $pdo->prepare($delete_query);
        $stmt->execute([$id_produit_commande]);
    }

    $delete_query = "UPDATE commandes SET prix_total = 0 WHERE id_client = ? AND statut = 'en attente'";
    $stmt = $pdo->prepare($delete_query);
    $stmt->execute([$_SESSION['user_id']]);
}

if (isset($_POST['valider'])) {
    $_POST['id_produit'];
    $_POST['quantite'];

    for ($i = 0; $i < count($_POST['id_produit']); $i++) {
        $update_stock_query = "UPDATE produits SET stock = stock - ? WHERE id = ?";
        $stmt = $pdo->prepare($update_stock_query);
        $stmt->execute([$_POST['quantite'][$i], $_POST['id_produit'][$i]]);
    }
    $update_query = "UPDATE commandes SET statut = 'validée', date_commande = CURRENT_DATE WHERE id_client = ? AND statut = 'en attente';
    INSERT INTO commandes (id_client, prix_total, statut) VALUES (?, 0, 'en attente')";
    $stmt = $pdo->prepare($update_query);
    $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon panier</title>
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
        echo "<h1>Panier de l'utilisateur " . htmlspecialchars($name['nom']) . "</h1>";
    }
    else {
        echo "<h1>Mon panier</h1>";
    }

    $query = "SELECT produits.id AS id_produit, produits.nom, produits.prix, produits.image_url, produits_commandes.id AS id_produit_commande, produits_commandes.quantite, commandes.id AS id_commande, commandes.prix_total FROM produits
    INNER JOIN produits_commandes
    ON produits_commandes.id_produit = produits.id
    INNER JOIN commandes
    ON commandes.id = produits_commandes.id_commande
    WHERE commandes.id_client = ? AND commandes.statut = 'en attente'";
    $stmt = $pdo->prepare($query);
    if (isset($_GET['id_utilisateur']) && $_SESSION['role'] === 'admin') {
        $stmt->execute([$_GET['id_utilisateur']]);
    }
    else {
        $stmt->execute([$_SESSION['user_id']]);
    }
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<div class='div-panier'>";
    echo "<p>Panier en cours :</p>";
    if (count($produits) == 0) {
        echo "<p>Votre panier est vide.</p>";
    }
    else {

        echo "<div class='inline-buttons'><p>Total à payer : " . htmlspecialchars($produits[0]['prix_total']) . "€</p>";
        echo "<div class='form-container'><form method='post'>";
        foreach ($produits as $produit) {
            echo "<input type='hidden' name='id_produit[]' value='" . htmlspecialchars($produit['id_produit']) . "'>";
            echo "<input type='hidden' name='quantite[]' value='" . htmlspecialchars($produit['quantite']) . "'>";
        }
        echo "<button type='submit' name='valider'>Valider le panier</button>";
        echo "</form></div></div>";

        echo "<div class='display-products'>";
        
        foreach ($produits as $produit) {
            echo "<div class='display-product'>";
            echo "<div class='product-image'><img src='" . $produit['image_url'] . "' alt='" . $produit['nom'] . "'></div>";
            echo "<p>" . htmlspecialchars($produit['nom']) . " x " . htmlspecialchars($produit['quantite']) . "</p>";
            echo "<form method='post' >
                <input type='number' name='quantite_produit' min='1' max='" . htmlspecialchars($produit['quantite']) . "'>
                <input type='hidden' name='quantite' value='" . htmlspecialchars($produit['quantite']) . "'>
                <input type='hidden' name='id_produit_commande' value='" . htmlspecialchars($produit['id_produit_commande']) . "'>
                <input type='hidden' name='prix' value='" . htmlspecialchars($produit['prix']) . "'>
                <input type='hidden' name='prix_total' value='" . htmlspecialchars($produit['prix_total']) . "'>
                <input type='hidden' name='id_commande' value='" . htmlspecialchars($produit['id_commande']) . "'>
                <button type='submit' name='retirer'>Retirer du panier</button>
                </form></div>";
        }
        echo "</div>";
        
        echo "<div class='form-container'><form method='post'>";
        foreach ($produits as $produit) {
            echo "<input type='hidden' name='id_produit_commande[]' value='" . htmlspecialchars($produit['id_produit_commande']) . "'>";
        }
        echo "<button type='submit' name='vider'>Vider le panier</button></form></div>";
    }
    echo "</div>";
    ?>
</body>
</html>