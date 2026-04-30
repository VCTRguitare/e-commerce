<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id_utilisateur'])) {
    $id_utilisateur = $_GET['id_utilisateur'];
    $query_utilisateur = "SELECT * FROM utilisateurs WHERE id = ?";
    $stmt_utilisateur = $pdo->prepare($query_utilisateur);
    $stmt_utilisateur->execute([$id_utilisateur]);
    $utilisateur = $stmt_utilisateur->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur) {
        echo "<p>Utilisateur introuvable</p>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un utilisateur</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <?php include 'header.php';?>
    <h1>Modification de l'utilisateur <?php echo htmlspecialchars($utilisateur['nom']); ?></h1>

    <?php
    echo "<p>Retour à la page d'administration : <a href='admin.php'>Admin</a></p>";

    echo "<p>Modifier " . htmlspecialchars($utilisateur['nom']) . "</p><div class='display-product-2'>";
    echo "<form method='post' action='admin.php'>
        <label for='nom'>Nom actuel : " . htmlspecialchars($utilisateur['nom']) . "</label>
        <input type=text name='nom' placeholder='Nouveau nom'>
        <label for='email'>Email actuel : " . htmlspecialchars($utilisateur['email']) . "</label>
        <input type=email name='email' placeholder='Nouvel email'>
        <input type='hidden' name='id_utilisateur' value='" . htmlspecialchars($id_utilisateur) . "'>
        <label for='role'>Rôle actuel : " . htmlspecialchars($utilisateur['role']) . "</label>
        <select name='role'>
            <option value='admin' " . ($utilisateur['role'] === 'admin' ? 'selected' : '') . ">Admin</option>
            <option value='client' " . ($utilisateur['role'] === 'client' ? 'selected' : '') . ">Client</option>
        </select>
        <label for='password'>Mot de passe (laisser vide pour ne pas changer) :</label>
        <input type='password' name='password' placeholder='Nouveau mot de passe'>
        <button type='submit' name='modifier_utilisateur'>Modifier l'utilisateur</button>
        </form></div>";
    ?>

</body>
</html>