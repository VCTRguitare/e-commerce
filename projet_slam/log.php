<?php
function logVisit($pdo) {
    $url = $_SERVER['REQUEST_URI'];
    $ip = $_SERVER['REMOTE_ADDR'];
    // On récupère l'ID utilisateur si la session est active
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    $log = "INSERT INTO logs_activite (url_page, adresse_ip, id_utilisateur) VALUES (?, ?, ?)";
    $query = $pdo->prepare($log);
    $query->execute([$url, $ip, $userId]);
}
?>