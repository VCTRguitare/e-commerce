<?php
require_once 'connexion.php';
require_once 'session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_POST['ajouter_produit'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $id_category = $_POST['id_category'];

    // Gérer l'upload de l'image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_tmp_path = $_FILES['image']['tmp_name'];
        $image_name = basename($_FILES['image']['name']);
        $image_upload_dir = 'uploads/';
        $image_path = $image_upload_dir . $image_name;

        // Créer le dossier d'upload s'il n'existe pas
        if (!is_dir($image_upload_dir)) {
            mkdir($image_upload_dir, 0755, true);
        }

        // Déplacer le fichier téléchargé vers le dossier d'upload
        if (move_uploaded_file($image_tmp_path, $image_path)) {
            // Insérer le produit dans la base de données
            $query_insert = "INSERT INTO produits (nom, prix, description, stock, image_url, id_categorie) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert = $pdo->prepare($query_insert);
            $stmt_insert->execute([$nom, $prix, $description, $stock, $image_path, $id_category]);

            header('Location: admin.php');
            exit();
        }
        else {
            echo "<p>Erreur lors de l'upload de l'image.</p>";
        }
    }
    else {
        echo "<p>Aucune image sélectionnée ou erreur lors de l'upload.</p>";
    }
}

header('Location: admin.php');
exit();
?>