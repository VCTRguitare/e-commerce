<?php
require_once 'connexion.php';
require_once 'session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_POST['delete_user']) && isset($_POST['id_utilisateur'])) {
    $id_utilisateur = $_POST['id_utilisateur'];

    $query_commande = "SELECT commandes.id FROM commandes WHERE id_client = ? AND statut = 'en attente'";
    $stmt_commande = $pdo->prepare($query_commande);
    $stmt_commande->execute([$id_utilisateur]);
    $commandes = $stmt_commande->fetchAll(PDO::FETCH_ASSOC);
    $query_delete = "DELETE FROM utilisateurs WHERE id = ?;
    DELETE FROM produits.commandes WHERE id_commande = ?;
    DELETE FROM commandes WHERE id_client = ? AND statut = 'en attente';";
    $stmt_delete = $pdo->prepare($query_delete);
    $stmt_delete->execute([$id_utilisateur, $commandes[0]['id'], $id_utilisateur]);

    header('Location: admin.php');
    exit();
}

header('Location: admin.php');
exit();
?>