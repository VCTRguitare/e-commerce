<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if ($_POST['id_produit'] ?? null && $_POST['quantite'] ?? null) {
    $id_produit = $_POST['id_produit'];
    $quantite = $_POST['quantite'];

    $query_id = "SELECT id FROM commandes WHERE id_client = ? AND statut = 'en attente'";
    $stmt_id = $pdo->prepare($query_id);
    $stmt_id->execute([$_SESSION['user_id']]);
    $commande = $stmt_id->fetch(PDO::FETCH_ASSOC);
    $query_prix = "SELECT prix FROM produits WHERE id = ?";
    $stmt_prix = $pdo->prepare($query_prix);
    $stmt_prix->execute([$id_produit]);
    $prix = $stmt_prix->fetch(PDO::FETCH_ASSOC);

    $check_query = "SELECT id FROM produits_commandes WHERE id_produit = ? AND id_commande = ?";
    $stmt_check = $pdo->prepare($check_query);
    $stmt_check->execute([$id_produit, $commande['id']]);
    $produit_commande = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if ($produit_commande) {
        $update_query = "UPDATE produits_commandes SET quantite = quantite + ?, prix = prix + ? WHERE id = ?";
        $update_query2 = "UPDATE commandes SET prix_total = prix_total + ? WHERE id = ?";
        $stmt_update = $pdo->prepare($update_query);
        $stmt_update->execute([$quantite, $prix['prix'] * $quantite, $produit_commande['id']]);
        $stmt_update2 = $pdo->prepare($update_query2);
        $stmt_update2->execute([$prix['prix'] * $quantite, $commande['id']]);
    }
    else {
        $queries = "INSERT INTO produits_commandes (prix, quantite, id_produit, id_commande) VALUES (?, ?, ?, ?);
        UPDATE commandes SET prix_total = prix_total + ? WHERE id = ?;";
        $stmt = $pdo->prepare($queries);
        $stmt->execute([$prix['prix'] * $quantite, $quantite, $id_produit, $commande['id'], $prix['prix'] * $quantite, $commande['id']]);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php 
    if (isset($_GET['produit'])) {
        $query = "SELECT nom FROM produits WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$_GET['produit']]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($produit) {
            echo "<title>" . htmlspecialchars($produit['nom']) . "</title>";
        }
        else {
            echo "<title>Produit introuvable</title>";
        }
    }
    elseif (isset($_GET['categorie'])) {
        $query = "SELECT nom FROM categories WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$_GET['categorie']]);
        $categorie = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($categorie) {
            echo "<title>" . htmlspecialchars($categorie['nom']) . "</title>";
        }
        else {
            echo "<title>Catégorie introuvable</title>";
        }
    }
    ?>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'header.php';?>
    <h1>Votre panier</h1>

    <?php
    if (isset($_GET['produit'])) {
        $query = "SELECT * FROM produits WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$_GET['produit']]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$produit) {
            header('Location: index.php');
            exit();
        }
        echo "<div class='page-display-product'>";
        echo "<div class='product-image-page'><img src='" . $produit['image_url'] . "' alt='" . $produit['nom'] . "'></div>";
        echo "<h2>" . $produit['nom'] . "</h2>";
        echo "<p>" . $produit['prix'] . "€</p>";
        echo "<p>" . $produit['description'] . "</p>";
        if ($produit['stock'] == 0) {
            echo "<p>En rupture de stock</p>";
        }
        else {
            echo "<div class='form-container'><form method='post'>";
            echo "<input type='hidden' name='id_produit' value='" . $produit['id'] . "'>";
            echo "<input type='number' id='quantite' name='quantite' value='1' min='1' max='" . $produit['stock'] . "'>";
            echo "<button type='submit'>Ajouter au panier</button>";
            echo "</form></div>";
        }
        echo "</div>";
    }
    elseif (isset($_GET['categorie'])) {
        $query = "SELECT * FROM produits WHERE id_categorie = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$_GET['categorie']]);
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<div class='display-products'>";
        foreach ($produits as $produit) {
            echo "<div class='display-product'><a href='produit.php?produit=" . urlencode($produit['id']) . "'><div class='product-image'><img src='" . $produit['image_url'] . "' alt='" . $produit['nom'] . "'></div></a>";
            echo "<a href='produit.php?produit=" . urlencode($produit['id']) . "' class='product-link'><p>" . $produit['nom'] . "</p></a></div>";
            if ($produit['stock'] == 0) {
                echo "<p>En rupture de stock</p>";
            }
        }
        echo "</div>";
    }
    else {
        header('Location: index.php');
        exit();
    }
    ?>
</body>
</html>