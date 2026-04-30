<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site e-commerce</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'header.php';?>
    <h1>Site e-commerce !</h1>

    <?php
    $query = "SELECT produits.*, categories.nom AS categorie FROM produits
    INNER JOIN categories ON produits.id_categorie = categories.id";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<div class='display-products'>";
    foreach ($produits as $produit) {
        echo "<div class='display-product'><a href='produit.php?produit=" . urlencode($produit['id']) . "'><div class='product-image'><img src='" . $produit['image_url'] . "' alt='" . $produit['nom'] . "'></div></a>";
        echo "<a href='produit.php?produit=" . urlencode($produit['id']) . "' class='product-link'><p>" . $produit['nom'] . "</p></a>";
        if ($produit['stock'] == 0) {
            echo "<p>En rupture de stock</p>";
        }
        echo "<a href='produit.php?categorie=" . urlencode($produit['id_categorie']) . "' class='product-category'><p>" . $produit['categorie'] . "</p></a></div>";
    }
    echo "</div>";
    ?>
</body>
</html>