<?php
require_once 'connexion.php';
require_once 'session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_POST['delete_product']) && isset($_POST['id_produit'])) {
    $id_produit = $_POST['id_produit'];

    $query_delete = "DELETE FROM produits WHERE id = ?";
    $stmt_delete = $pdo->prepare($query_delete);
    $stmt_delete->execute([$id_produit]);

    header('Location: admin.php');
    exit();
}

header('Location: admin.php');
exit();
?>