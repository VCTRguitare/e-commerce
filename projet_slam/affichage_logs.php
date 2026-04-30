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
    <title>Affichage des logs</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
</head>

<body>
    
    <?php include 'header.php';?>
    <h1>Historique des logs</h1>

    <?php
    $query_logs = "SELECT logs_activite.*, utilisateurs.nom FROM logs_activite
    LEFT JOIN utilisateurs on logs_activite.id_utilisateur = utilisateurs.id";
    $stmt = $pdo->prepare($query_logs);
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="container">
        <table id="tableLogs" class="display">
            <thead>
                <tr>
                    <th>Date et Heure</th>
                    <th>URL Visitée</th>
                    <th>Adresse IP</th>
                    <th>Utilisateur</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= htmlspecialchars($log['date_visite']) ?></td>
                    <td><?= htmlspecialchars($log['url_page']) ?></td>
                    <td><?= htmlspecialchars($log['adresse_ip']) ?></td>
                    <td><?= $log['nom'] ? htmlspecialchars($log['nom']) : '<i>Anonyme</i>' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tableLogs').DataTable({
                "order": [[ 0, "desc" ]],
                "language": {
            "search": "Rechercher :",
            "lengthMenu": "Afficher _MENU_ entrées",
            "info": "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
            "infoEmpty": "Affichage de 0 à 0 sur 0 entrées",
            "infoFiltered": "(filtré de _MAX_ entrées totales)",
            "paginate": {
                "first": "Premier",
                "last": "Dernier",
                "next": "Suivant",
                "previous": "Précédent"
            },
            "emptyTable": "Aucune donnée disponible dans le tableau"
        }
            });
        });
    </script>

</body>
</html>