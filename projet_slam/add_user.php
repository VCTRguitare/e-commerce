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
    <title>Ajouter un utilisateur</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php';?>
    <h1>Ajouter un utilisateur</h1>

    <div>
        <form method="post" action="user_added.php">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" required>
            <label for="email">Email :</label>
            <input type="email" name="email" required>
            <label for="password">Mot de passe :</label>
            <input type="password" name="password" required>
            <label for="role">Rôle :</label>
            <select name="role" required>
                <option value="client">Client</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="ajouter_utilisateur">Ajouter l'utilisateur</button>
        </form>
    </div>
    
</body>
</html>