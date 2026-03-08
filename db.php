<?php
// db.php
// Ce fichier gère la connexion à la base de données MySQL en utilisant PDO

// Paramètres de connexion
$host = 'localhost';
$dbname = 'magasin'; // Nom de la base de données
$username = 'brother_kev';
$password = 'kevinmulemberi2547';

try {
    // Création d'une nouvelle instance PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Configuration de PDO pour afficher les erreurs sous forme d'exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Configuration pour récupérer les résultats sous forme de tableau associatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // En cas d'erreur de connexion, on arrête l'exécution et on affiche le message
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
