<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id_produit'])) {
    $id_produit = $_GET['id_produit'];
    $query_produit = "SELECT * FROM produits WHERE id = ?";
    $stmt_produit = $pdo->prepare($query_produit);
    $stmt_produit->execute([$id_produit]);
    $produit = $stmt_produit->fetch(PDO::FETCH_ASSOC);

    if (!$produit) {
        echo "<p>Produit introuvable</p>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un produit</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <?php include 'header.php';?>
    <h1>Modification du produit <?php echo htmlspecialchars($produit['nom']); ?></h1>

    <?php
    echo "<p>Retour à la page d'administration : <a href='admin.php'>Admin</a></p>";

    echo "<p>Modifier " . htmlspecialchars($produit['nom']) . "</p><div class='display-product-2'>";
    echo "<div class='product-image'><img src='" . $produit['image_url'] . "' alt='" . $produit['nom'] . "'></div>";
    echo "<form method='post' action='admin.php'>
        <label for='image_url'>URL actuelle : " . htmlspecialchars($produit['image_url']) . "</label>
        <input type=text name='image_url' placeholder='Nouvelle URL'>
        <label for='nom'>Nom actuel : " . htmlspecialchars($produit['nom']) . "</label>
        <input type=text name='nom' placeholder='Nouveau nom'>
        <label for='prix'>Prix actuel : " . htmlspecialchars($produit['prix']) . "€</label>
        <input type=number step='0.01' name='prix' placeholder='Nouveau prix'>
        <label for='description'>Description actuelle : " . htmlspecialchars($produit['description']) . "</label>
        <input type=text name='description' placeholder='Nouvelle description'>
        <label for='stock'>Stock actuel : " . htmlspecialchars($produit['stock']) . "</label>
        <input type='number' name='stock' placeholder='Nouveau stock'>
        <input type='hidden' name='id_produit' value='" . htmlspecialchars($id_produit) . "'>
        <button type='submit' name='modifier_produit'>Modifier le produit</button>
        </form></div>";
    ?>

</body>
</html>