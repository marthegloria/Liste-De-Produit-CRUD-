<?php
// delete.php
// Ce fichier gère la suppression d'un produit spécifique, basé sur son ID

require_once 'db.php';

// On vérifie que l'ID a bien été transmis via GET
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    // Récupérer l'ID de manière sécurisée
    $id = $_GET['id'];

    // Préparation de la requête de suppression
    $sql = "DELETE FROM produits WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // Lier le paramètre pour éviter les injections SQL
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // On exécute la requête de suppression
    if ($stmt->execute()) {
        // En cas de succès, on redirige vers la liste principale
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de la suppression.";
    }

} else {
    // Si on accède à cette page sans ID, on redirige simplement
    header("Location: index.php");
    exit();
}
?>
