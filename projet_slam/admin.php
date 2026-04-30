<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_POST['modifier_produit']) && isset($_POST['id_produit'])) {
    $id_produit = $_POST['id_produit'];
    $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : null;
    $nom = !empty($_POST['nom']) ? $_POST['nom'] : null;
    $prix = !empty($_POST['prix']) ? $_POST['prix'] : null;
    $description = !empty($_POST['description']) ? $_POST['description'] : null;
    $stock = !empty($_POST['stock']) ? $_POST['stock'] : null;

    $query_update = "UPDATE produits SET image_url = COALESCE(?, image_url), nom = COALESCE(?, nom), prix = COALESCE(?, prix), description = COALESCE(?, description), stock = COALESCE(?, stock) WHERE id = ?";
    $stmt_update = $pdo->prepare($query_update);
    $stmt_update->execute([$image_url, $nom, $prix, $description, $stock, $id_produit]);

    header('Location: admin.php');
    exit();
}

if (isset($_POST['modifier_utilisateur']) && isset($_POST['id_utilisateur'])) {
    $id_utilisateur = $_POST['id_utilisateur'];
    $nom = !empty($_POST['nom']) ? $_POST['nom'] : null;
    $email = !empty($_POST['email']) ? $_POST['email'] : null;
    $role = !empty($_POST['role']) ? $_POST['role'] : null;
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    $query_update = "UPDATE utilisateurs SET nom = COALESCE(?, nom), email = COALESCE(?, email), role = COALESCE(?, role), mdp = COALESCE(?, mdp) WHERE id = ?";
    $stmt_update = $pdo->prepare($query_update);
    $stmt_update->execute([$nom, $email, $role, $password, $id_utilisateur]);

    header('Location: admin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil Administrateur</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <?php include 'header.php';?>
    <h1>Ma page d'administration</h1>

    <?php
    $query_stock = "SELECT * FROM produits";
    $stmt = $pdo->prepare($query_stock);
    $stmt->execute();
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Gestion des utilisateurs</h2>";
    echo "<p><a href='add_user.php'>Ajouter un utilisateur</a></p>";
    echo "<p><a href='list_users.php'>Liste des utilisateurs</a></p>";

    echo "<h2>Gestion des commandes</h2>";
    echo "<p><a href='list_orders.php'>Liste des commandes</a></p>";

    echo "<h2>Gestion des produits</h2>";
    echo "<p><a href='add_product.php'>Ajouter un produit</a></p>";

    echo "<p>Stock des produits:</p><div class='display-products'>";
    foreach ($produits as $produit) {
        echo "<div class='display-product-3'>";
        echo "<div class='product-image'><img src='" . $produit['image_url'] . "' alt='" . $produit['nom'] . "'></div>";
        echo "<p>" . htmlspecialchars($produit['nom']) . " : " . htmlspecialchars($produit['stock']) . "</p>";
        echo "<div><form method='post' action='modify_product.php?id_produit=" . urlencode($produit['id']) . "'>";
        echo "<button type='submit' name='modify_product' class='bouton-admin'>Modifier le produit</button>
            </form></div>";
        echo "<div><form method='post' action='delete_product.php'>";
        echo "<input type='hidden' name='id_produit' value='" . htmlspecialchars($produit['id']) . "'>
            <button type='submit' name='delete_product' class='bouton-admin'>Supprimer le produit</button>
            </form></div>";
        echo "</div>";
    }
    echo "</div>";
    ?>

</body>
</html>