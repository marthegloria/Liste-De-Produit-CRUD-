<?php
// create.php
// Ce fichier affiche le formulaire d'ajout et insère les données dans la base

require_once 'db.php';

// Si le formulaire a été soumis via la méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // On récupère les données du formulaire en s'assurant qu'elles sont sécurisées
    $nom_produit = trim($_POST['nom_produit']);
    $categorie = trim($_POST['categorie']);
    $prix = trim($_POST['prix']);
    $quantite = trim($_POST['quantite']);
    $date_ajout = trim($_POST['date_ajout']);

    // Requête SQL d'insertion (préparée pour éviter les injections SQL)
    $sql = "INSERT INTO produits (nom_produit, categorie, prix, quantite, date_ajout) 
            VALUES (:nom_produit, :categorie, :prix, :quantite, :date_ajout)";

    // Préparation de la requête avec PDO
    $stmt = $pdo->prepare($sql);

    // On lie les paramètres (:nom_produit) aux variables PHP
    $stmt->bindParam(':nom_produit', $nom_produit);
    $stmt->bindParam(':categorie', $categorie);
    $stmt->bindParam(':prix', $prix);
    $stmt->bindParam(':quantite', $quantite);
    $stmt->bindParam(':date_ajout', $date_ajout);

    // Exécution de la requête
    if ($stmt->execute()) {
        // Redirection vers index.php après un ajout réussi
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de l'ajout du produit.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Produit</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"], input[type="date"] {
            width: 300px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn { padding: 10px 15px; background-color: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 4px; }
        .btn-cancel { background-color: #777; text-decoration: none; padding: 10px 15px; color: white; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>Ajouter un Produit</h2>

    <!-- Formulaire d'ajout qui envoie les données à ce même fichier (create.php) via POST -->
    <form action="create.php" method="POST">
        <div class="form-group">
            <label for="nom_produit">Nom du produit :</label>
            <input type="text" id="nom_produit" name="nom_produit" required>
        </div>
        
        <div class="form-group">
            <label for="categorie">Catégorie :</label>
            <input type="text" id="categorie" name="categorie" required>
        </div>
        
        <div class="form-group">
            <label for="prix">Prix :</label>
            <!-- Permet d'entrer un nombre avec 2 décimales -->
            <input type="number" step="0.01" id="prix" name="prix" required>
        </div>
        
        <div class="form-group">
            <label for="quantite">Quantité :</label>
            <input type="number" id="quantite" name="quantite" required>
        </div>
        
        <div class="form-group">
            <label for="date_ajout">Date d'ajout :</label>
            <input type="date" id="date_ajout" name="date_ajout" required>
        </div>

        <button type="submit" class="btn">Enregistrer</button>
        <a href="index.php" class="btn-cancel">Annuler</a>
    </form>

</body>
</html>
