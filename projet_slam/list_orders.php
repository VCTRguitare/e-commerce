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
    <title>Liste des commandes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <?php include 'header.php';?>
    <h1>Liste des commandes</h1>

    <?php
    $query_orders = "SELECT commandes.*, produits.nom AS produit, produits_commandes.quantite, utilisateurs.nom AS nom_client FROM commandes
    INNER JOIN produits_commandes ON commandes.id = produits_commandes.id_commande
    INNER JOIN produits ON produits_commandes.id_produit = produits.id
    INNER JOIN utilisateurs ON commandes.id_client = utilisateurs.id
    WHERE commandes.statut = 'validée'
    ORDER BY commandes.id_client ASC, commandes.date_commande DESC, commandes.id DESC";
    $stmt = $pdo->prepare($query_orders);
    $stmt->execute();
    $historique = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<div class='historique-item'>";
    for ($i = 0; $i < count($historique); $i++) {
        if (isset($historique[$i-1]) && $historique[$i]['id_client'] == $historique[$i-1]['id_client']) {
            if (isset($historique[$i-1]) && $historique[$i]['date_commande'] == $historique[$i-1]['date_commande']) {
                echo "<p>" . htmlspecialchars($historique[$i]['produit']) . " : " . htmlspecialchars($historique[$i]['quantite']) . "</p>";
            }
            else {
                echo "<div><p>Commande(s) du " . htmlspecialchars($historique[$i]['date_commande']) . "</p>";
                echo "<p>" . htmlspecialchars($historique[$i]['produit']) . "  : " . htmlspecialchars($historique[$i]['quantite']) . "</p>";
            }
            if (isset($historique[$i+1]) && $historique[$i]['date_commande'] != $historique[$i+1]['date_commande']) {
                echo "<p>Prix total: " . htmlspecialchars($historique[$i]['prix_total']) . "€</p></div>";
            }
            elseif (!isset($historique[$i+1])) {
                echo "<p>Prix total: " . htmlspecialchars($historique[$i]['prix_total']) . "€</p></div>";
            }
        }
        else {
            echo "<div><p>Commande(s) de " . htmlspecialchars($historique[$i]['nom_client']) . "</p>";
            if (isset($historique[$i-1]) && $historique[$i]['date_commande'] == $historique[$i-1]['date_commande']) {
                echo "<p>" . htmlspecialchars($historique[$i]['produit']) . " : " . htmlspecialchars($historique[$i]['quantite']) . "</p>";
            }
            else {
                echo "<div><p>Commande(s) du " . htmlspecialchars($historique[$i]['date_commande']) . "</p>";
                echo "<p>" . htmlspecialchars($historique[$i]['produit']) . "  : " . htmlspecialchars($historique[$i]['quantite']) . "</p>";
            }
            if (isset($historique[$i+1]) && $historique[$i]['date_commande'] != $historique[$i+1]['date_commande']) {
                echo "<p>Prix total: " . htmlspecialchars($historique[$i]['prix_total']) . "€</p></div>";
            }
            elseif (!isset($historique[$i+1])) {
                echo "<p>Prix total: " . htmlspecialchars($historique[$i]['prix_total']) . "€</p></div>";
            }
        }
        if (isset($historique[$i+1]) && $historique[$i]['id_client'] != $historique[$i+1]['id_client']) {
            echo "</div>";
        }
    }
    echo "</div>";
    ?>

</body>
</html>