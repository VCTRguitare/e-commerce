<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php';?>
    <h1>Ajouter un produit</h1>

    <div>
        <form method="post" action="product_added.php" enctype="multipart/form-data">
            <label for="image">Image du produit :</label>
            <input type="file" name="image" accept="image/*" required>
            <label for="nom">Nom du produit :</label>
            <input type="text" name="nom" required>
            <label for="prix">Prix :</label>
            <input type="number" step="0.01" name="prix" required>
            <label for="description">Description :</label>
            <input type="text" name="description" required>
            <label for="stock">Stock :</label>
            <input type="number" name="stock" required>
            <label for="id_category">Catégorie :</label>
            <select name="id_category" required>
                <option value="">Sélectionnez une catégorie</option>
                <?php
                $query_categories = "SELECT id, nom FROM categories";
                $stmt_categories = $pdo->query($query_categories);
                while ($category = $stmt_categories->fetch()) {
                    echo "<option value=\"" . $category['id'] . "\">" . $category['nom'] . "</option>";
                }
                ?>
            </select>
            <button type="submit" name="ajouter_produit">Ajouter le produit</button>
        </form>
    </div>
    
</body>
</html>