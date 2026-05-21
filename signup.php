<?php
// SÉCURITÉ CORS : Autorise le Front-End à envoyer des données pour créer un compte
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// On inclut le fichier de connexion PDO
require_once 'db.php'; 

// On récupère les données envoyées par le formulaire d'inscription (format JSON)
$data = json_decode(file_get_contents("php://input"));

// On vérifie que l'email et le mot de passe ont bien été fournis
if (!empty($data->email) && !empty($data->password)) {
    
    // Nettoyage de sécurité basique des entrées
    $email = htmlspecialchars(strip_tags($data->email));
    
    // Hachage sécurisé du mot de passe avant de le stocker en base de données (jamais de mot de passe en clair !)
    $hashed_password = password_hash($data->password, PASSWORD_DEFAULT);
    
    // Par défaut, un nouvel inscrit possède le rôle 'client'
    $role = 'client';

    try {
        // ÉTAPE 1 : On vérifie si l'email n'existe pas déjà dans la base de données
        $check_query = "SELECT id FROM users WHERE email = :email LIMIT 1";
        $check_stmt = $pdo->prepare($check_query);
        $check_stmt->bindParam(":email", $email);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Cet email est déjà utilisé par un autre compte."]);
            exit();
        }

        // ÉTAPE 2 : Insertion sécurisée du nouvel utilisateur dans la base de données
        $query = "INSERT INTO users (email, password, role) VALUES (:email, :password, :role)";
        $stmt = $pdo->prepare($query);
        
        // Liaison sécurisée des variables pour contrer les injections SQL
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password); // On enregistre le mot de passe HACHÉ, jamais en clair !
        $stmt->bindParam(":role", $role);
        
        // Exécution de la requête
        if ($stmt->execute()) {
            http_response_code(201); // 201 = Created (Succès de création)
            echo json_encode(["status" => "success", "message" => "L'utilisateur a bien été enregistré."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Impossible d'enregistrer l'utilisateur."]);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Erreur technique de serveur : " . $e->getMessage()]);
    }
} else {
    // Données du formulaire incomplètes
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Données incomplètes. Veuillez renseigner un email et un mot de passe."]);
}