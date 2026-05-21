--  Création de la Base de Données
CREATE DATABASE IF NOT EXISTS vite_gourmand CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vite_gourmand;

-- Création de la table des Utilisateurs (Rôles, Sécurité)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

--  Création de la table des Menus (Catalogue)
CREATE TABLE IF NOT EXISTS menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(5,2) NOT NULL,
    theme VARCHAR(50) NOT NULL,
    regime VARCHAR(50) DEFAULT 'standard',
    image_url VARCHAR(255)
) ENGINE=InnoDB;

-- Insertion de données initiales pour les tests

INSERT INTO users (email, password, role) VALUES 
('admin@vitegourmand.fr', '$2y$10$3eK8wzR7vG8vG8vG8vG8vOuzWz8Vz8Vz8Vz8Vz8Vz8Vz8Vz8Vz8V.', 'admin'),
('employe@vitegourmand.fr', '$2y$10$3eK8wzR7vG8vG8vG8vG8vOuzWz8Vz8Vz8Vz8Vz8Vz8Vz8Vz8Vz8V.', 'employe'),
('client@test.fr', '$2y$10$3eK8wzR7vG8vG8vG8vG8vOuzWz8Vz8Vz8Vz8Vz8Vz8Vz8Vz8Vz8V.', 'client');

INSERT INTO menus (title, description, price, theme, regime, image_url) VALUES 
('Menu Terroir', 'Entrecôte grillée, frites maison et tarte aux pommes de saison.', 18.50, 'Traditionnel', 'standard', 'menu-terroir.jpg'),
('Menu Vitaminé', 'Salade de quinoa, avocat, agrumes et tofu grillé.', 14.90, 'Fraîcheur', 'vegetarien', 'menu-vitamine.jpg'),
('Menu Gourmet Ocean', 'Pavé de saumon rôti, écrasé de pommes de terre à l''huile de truffe.', 22.00, 'Premium', 'standard', 'menu-ocean.jpg');