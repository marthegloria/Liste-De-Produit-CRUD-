<?php
// edit.php
// Ce fichier permet de modifier les informations d'un produit existant

require_once 'db.php';

// Vérifier si l'ID du produit est passé dans l'URL (méthode GET)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Récupération des données actuelles du produit
    $sql = "SELECT * FROM produits WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $produit = $stmt->fetch();

    // Si le produit n'existe pas, redirection vers index.php
    if (!$produit) {
        header("Location: index.php");
        exit();
    }
} else {
    // Si aucun ID n'est fourni, on redirige à l'accueil
    header("Location: index.php");
    exit();
}

// Si le formulaire a été soumis via la méthode POST (mise à jour)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération sécurisée des données du formulaire POST
    $id = trim($_POST['id']);
    $nom_produit = trim($_POST['nom_produit']);
    $categorie = trim($_POST['categorie']);
    $prix = trim($_POST['prix']);
    $quantite = trim($_POST['quantite']);
    $date_ajout = trim($_POST['date_ajout']);

    // Requête SQL de mise à jour (préparée pour éviter l'injection SQL)
    $update_sql = "UPDATE produits SET nom_produit = :nom_produit, categorie = :categorie, prix = :prix, quantite = :quantite, date_ajout = :date_ajout WHERE id = :id";
    $update_stmt = $pdo->prepare($update_sql);

    // On lie les paramètres
    $update_stmt->bindParam(':nom_produit', $nom_produit);
    $update_stmt->bindParam(':categorie', $categorie);
    $update_stmt->bindParam(':prix', $prix);
    $update_stmt->bindParam(':quantite', $quantite);
    $update_stmt->bindParam(':date_ajout', $date_ajout);
    $update_stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // Exécution de la mise à jour
    if ($update_stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de la mise à jour du produit.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le Produit</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"], input[type="date"] {
            width: 300px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn { padding: 10px 15px; background-color: #2196F3; color: white; border: none; cursor: pointer; border-radius: 4px; }
        .btn-cancel { background-color: #777; text-decoration: none; padding: 10px 15px; color: white; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>Modifier le Produit</h2>

    <!-- Le formulaire renvoie les données à edit.php via POST -->
    <form action="edit.php?id=<?= $produit['id'] ?>" method="POST">
        <!-- Champ caché pour renvoyer l'ID du produit de façon sécurisée -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($produit['id']) ?>">

        <div class="form-group">
            <label for="nom_produit">Nom du produit :</label>
            <!-- L'attribut value est pré-rempli avec la donnée existante de la base -->
            <input type="text" id="nom_produit" name="nom_produit" value="<?= htmlspecialchars($produit['nom_produit']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="categorie">Catégorie :</label>
            <input type="text" id="categorie" name="categorie" value="<?= htmlspecialchars($produit['categorie']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="prix">Prix :</label>
            <input type="number" step="0.01" id="prix" name="prix" value="<?= htmlspecialchars($produit['prix']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="quantite">Quantité :</label>
            <input type="number" id="quantite" name="quantite" value="<?= htmlspecialchars($produit['quantite']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="date_ajout">Date d'ajout :</label>
            <input type="date" id="date_ajout" name="date_ajout" value="<?= htmlspecialchars($produit['date_ajout']) ?>" required>
        </div>

        <button type="submit" class="btn">Mettre à jour</button>
        <a href="index.php" class="btn-cancel">Annuler</a>
    </form>

</body>
</html>
