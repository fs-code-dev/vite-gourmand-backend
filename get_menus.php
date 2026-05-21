<?php
// SÉCURITÉ CORS : Autorise le Front-End à lire les données des menus
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

// On inclut le fichier de connexion à la base de données
require_once 'db.php';

try {
    // Requête pour récupérer l'intégralité du catalogue des menus
    $query = "SELECT id, title, description, price, theme, regime, image_url FROM menus ORDER BY price ASC";
    
    // On prépare et on exécute la requête avec PDO
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    // On récupère toutes les lignes sous forme de tableau
    $menus = $stmt->fetchAll();
    
    // On renvoie une réponse JSON avec le statut de succès, le nombre de menus et les données elles-mêmes
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "count" => count($menus),
        "data" => $menus
    ]);

} catch (PDOException $e) {
    // En cas d'erreur de la base de données, on renvoie un code 500
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Impossible de récupérer les menus : " . $e->getMessage()
    ]);
}