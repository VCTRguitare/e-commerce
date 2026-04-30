<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_POST['ajouter_utilisateur'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query_insert = "INSERT INTO utilisateurs (nom, email, mdp, date_creation, role) VALUES (?, ?, ?, CURRENT_DATE(), ?)";
    $stmt_insert = $pdo->prepare($query_insert);
    $stmt_insert->execute([$nom, $email, $hashedPassword, $role]);
    $infos = "SELECT id FROM utilisateurs WHERE email = ?";
    $stmt = $pdo->prepare($infos);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $panier_query = "INSERT INTO commandes (prix_total, statut, id_client) VALUES (0, 'en attente', ?)";
    $stmt_panier = $pdo->prepare($panier_query);
    $stmt_panier->execute([$user['id']]);
}

header('Location: list_users.php');
exit();
?>