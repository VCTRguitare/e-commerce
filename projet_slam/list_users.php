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
    <title>Liste des utilisateurs</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'header.php';?>
    <h1>Liste des utilisateurs</h1>

    <?php
    $query = "SELECT id, nom, email, date_creation, role FROM utilisateurs";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($utilisateurs) > 0) {
        echo "<table><tr><th>ID</th><th>Nom</th><th>Email</th><th>Date de création</th><th>Rôle</th></tr>";
        foreach ($utilisateurs as $utilisateur) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($utilisateur['id']) . "</td>";
            echo "<td>" . htmlspecialchars($utilisateur['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($utilisateur['email']) . "</td>";
            echo "<td>" . htmlspecialchars($utilisateur['date_creation']) . "</td>";
            echo "<td>" . htmlspecialchars($utilisateur['role']) . "</td>";
            echo "<td><form method='post' action='modify_user.php?id_utilisateur=" . urlencode($utilisateur['id']) . "'>
            <button type='submit' name='modify_user' class='bouton-admin'>Modifier</button>
            </form></td>";
            echo "<td><form method='post' action='delete_user.php'>
            <input type='hidden' name='id_utilisateur' value='" . htmlspecialchars($utilisateur['id']) . "'>
            <button type='submit' name='delete_user' class='bouton-admin'>Supprimer</button>
            </form></td>";
            echo "<td><a href='profil.php?id_utilisateur=" . urlencode($utilisateur['id']) . "'>Voir le profil</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Aucun utilisateur trouvé.</p>";
    }
    ?>
    
</body>
</html>