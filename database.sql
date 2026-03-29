-- Création de la base de données
CREATE DATABASE IF NOT EXISTS magasin;
USE magasin;

-- Désactiver les vérifications des clés étrangères pour permettre la suppression
SET FOREIGN_KEY_CHECKS = 0;

-- Suppression des tables dans l'ordre inverse des dépendances (Enfant d'abord)
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS famille;
DROP TABLE IF EXISTS administrateur;

-- Réactiver les vérifications pour la création
SET FOREIGN_KEY_CHECKS = 1;

-- Table Administrateur
CREATE TABLE administrateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Mot de passe haché
    email VARCHAR(100)
) ENGINE=InnoDB;

-- Table Famille (Catégories)
CREATE TABLE famille (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Table Produit
CREATE TABLE produit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    designation VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    quantite_stock INT NOT NULL DEFAULT 0,
    famille_id INT,
    image_url VARCHAR(255),
    CONSTRAINT fk_famille FOREIGN KEY (famille_id) REFERENCES famille(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Insertion de données de test (Fixtures)
INSERT INTO administrateur (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@magasin.com'); -- mdp: "password" (hash par défaut de Laravel/Symfony souvent utilisé comme exemple)

INSERT INTO famille (libelle) VALUES 
('Électronique'), ('Vêtements'), ('Alimentation');

INSERT INTO produit (designation, description, prix, quantite_stock, famille_id) VALUES 
('Smartphone X', 'Dernier modèle, 128Go', 599.99, 15, 1),
('Laptop Pro', 'I7, 16Go RAM, SSD 512', 1299.50, 5, 1),
('T-Shirt Coton', '100% Coton bio, Taille M', 19.99, 50, 2);
