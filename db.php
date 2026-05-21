<?php
// Ce fichier gère la connexion des utilisateurs (admin, employé) en vérifiant leurs identifiants dans la base de données
$host = "localhost";
$dbname = "vite_gourmand";
$username = "root";
$password = ""; // Note de sécurité majeure : Ne jamais laisser le mot de passe vide en production, utilisez des variables d'environnement ou un gestionnaire de secrets pour protéger les informations sensibles

try {
    // On crée une nouvelle connexion PDO à la base de données MySQL
    // On active le protocole de sécurité UTF-8 pour éviter les injections via l'encodage
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        // Sécurité majeure : On demande à PDO de lever des erreurs claires en cas de bug
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Sécurité majeure : On désactive l'émulation des requêtes préparées pour éviter les injections SQL
        PDO::ATTR_EMULATE_PREPARES => false,
        // On récupère les données sous forme de tableau associatif par défaut pour plus de clarté
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    // Si la connexion échoue, on arrête le script proprement sans afficher les mots de passe secrets
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}