-- Fichier SQL pour créer la base de données et la table produits

-- Création de la base de données (optionnel, selon l'environnement de l'école)
CREATE DATABASE IF NOT EXISTS magasin;
USE magasin;

-- Création de la table produits
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_produit VARCHAR(150) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    quantite INT NOT NULL,
    date_ajout DATE NOT NULL
);
