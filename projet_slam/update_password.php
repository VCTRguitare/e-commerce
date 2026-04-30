<?php
require_once 'connexion.php';
require_once 'session.php';
require_once 'log.php';
logVisit($pdo);

if ($_POST['email'] && $_POST['password']) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $query = "UPDATE utilisateurs SET mdp = ? WHERE email = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$hashedPassword, $email]);
    header('Location: se_connecter.php');
    exit();
}

echo "<form method='post'>
    <label for='email'>Email :</label>
    <input type='email' id='email' name='email' required><br>

    <label for='password'>Nouveau mot de passe :</label>
    <input type='password' id='password' name='password' required><br>

    <input type='submit' value='Changer le mot de passe'>
    </form>";
?>