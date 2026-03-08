<?php
// index.php
// Ce fichier affiche la liste de tous les produits dans un tableau HTML

// On inclut le fichier de connexion à la base de données
require_once 'db.php';

// Requête SQL pour sélectionner tous les produits
$sql = "SELECT id, nom_produit, categorie, prix, quantite, date_ajout FROM produits ORDER BY id DESC";

// On prépare et exécute la requête
$stmt = $pdo->query($sql);

// On récupère tous les résultats
$produits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Produits (CRUD)</title>
    <!-- CSS de base pour rendre le tableau propre -->
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; }
        .btn-add { background-color: #4CAF50; }
        .btn-edit { background-color: #2196F3; }
        .btn-delete { background-color: #f44336; }
        .action-links a { margin-right: 5px; }
    </style>
</head>
<body>

    <h2>Liste des Produits</h2>
    
    <!-- Lien pour ajouter un nouveau produit -->
    <a href="create.php" class="btn btn-add">+ Ajouter un Produit</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom du Produit</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Date d'ajout</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($produits) > 0): ?>
                <!-- On boucle sur la liste des produits pour créer les lignes du tableau -->
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td><?= htmlspecialchars($produit['id']) ?></td>
                        <td><?= htmlspecialchars($produit['nom_produit']) ?></td>
                        <td><?= htmlspecialchars($produit['categorie']) ?></td>
                        <td><?= htmlspecialchars($produit['prix']) ?> €</td>
                        <td><?= htmlspecialchars($produit['quantite']) ?></td>
                        <td><?= htmlspecialchars($produit['date_ajout']) ?></td>
                        <td class="action-links">
                            <!-- Liens vers Modifier (edit.php) et Supprimer (delete.php), en passant l'ID -->
                            <a href="edit.php?id=<?= $produit['id'] ?>" class="btn btn-edit">Modifier</a>
                            <a href="delete.php?id=<?= $produit['id'] ?>" class="btn btn-delete" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- S'il n'y a aucun produit -->
                <tr>
                    <td colspan="7" style="text-align: center;">Aucun produit trouvé dans la base de données.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
