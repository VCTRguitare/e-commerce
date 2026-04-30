<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

if (isset($_POST['inscription']) && isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO utilisateurs (email, mdp, date_creation, role) VALUES (?, ?, CURRENT_DATE(), 'client')";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$email, $hashedPassword]);
    $infos = "SELECT id FROM utilisateurs WHERE email = ?";
    $stmt = $pdo->prepare($infos);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $panier_query = "INSERT INTO commandes (prix_total, statut, id_client) VALUES (0, 'en attente', ?)";
    $stmt_panier = $pdo->prepare($panier_query);
    $stmt_panier->execute([$user['id']]);
    session_start();
    $_SESSION['user_id'] = $user['id'];
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Inscription</h1>
    <div class="inscription-form">
        <form method="post">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required><br>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required><br>

            <button type="submit" name="inscription">S'inscrire</button>
        </form>
        <p>Vous avez déja un compte ? <a href="se_connecter.php">Connectez-vous</a></p>
    </div>
</body>
</html>