<?php
// Ce fichier gère la connexion des utilisateurs (admin, employé) en vérifiant leurs identifiants dans la base de données
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// On inclut le fichier de connexion à la base de données pour pouvoir interagir avec les données des utilisateurs
require_once 'db.php'; 

// On récupère les données envoyées par le formulaire de connexion (format JSON)
$data = json_decode(file_get_contents("php://input"));

// On vérifie que l'email et le mot de passe ont bien été saisis
if (!empty($data->email) && !empty($data->password)) {
    
    $email = htmlspecialchars(strip_tags($data->email)); // Nettoyage de sécurité
    
    try {
        // On prépare une requête SQL sécurisée pour éviter les injections SQL
        // On met un "?" ou un marqueur ":email" à la place de la variable directe
        $query = "SELECT id, email, password, role FROM users WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($query);
        
        // On lie la variable de manière sécurisée
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        // On récupère le résultat
        $user = $stmt->fetch();
        
        // Si l'utilisateur existe et que son mot de passe haché correspond
        if ($user && password_verify($data->password, $user['password'])) {
            
            // Connexion réussie : On renvoie un message de succès et son rôle (admin, client, etc.)
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Connexion réussie.",
                "user" => [
                    "id" => $user['id'],
                    "email" => $user['email'],
                    "role" => $user['role']
                ]
            ]);
        } else {
            // Mauvais identifiants
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Email ou mot de passe incorrect."]);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Erreur technique de serveur."]);
    }
} else {
    // Données incomplètes
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Veuillez remplir tous les champs."]);
}