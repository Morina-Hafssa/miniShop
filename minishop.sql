-- Création de la base
CREATE DATABASE IF NOT EXISTS minishop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minishop;

-- Table utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client','admin') DEFAULT 'client',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table produits
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0
);

-- Table commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

-- Table lignes_commande
CREATE TABLE lignes_commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id),
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);

-- Utilisateurs de test
-- Mot de passe admin : admin123  / client : client123
-- (hash générés avec password_hash)
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
('Admin',      'admin@minishop.ma',  '$2y$12$y9b4bIPzfkvKx8P5ToFdkecdZ0FM0Nx7aOz2nlLEVcHtaRIwe64Za',  'admin'),
('Ali Client', 'client@minishop.ma', '$2y$12$qux8xUD9HGswfRQqTUJKCeCrCDMlpSkV23dFNOuiE/cc3v/Vhl6Sm', 'client');

-- 8 produits de test
INSERT INTO produits (nom, slug, description, prix, stock) VALUES
('Clé USB 64 Go', 'cle-usb-64-go', 'Clé USB rapide 64 Go USB 3.0 pour stockage de données.', 89.00, 50),
('Souris sans fil', 'souris-sans-fil', 'Souris ergonomique sans fil avec récepteur USB.', 149.00, 30),
('Clavier mécanique', 'clavier-mecanique', 'Clavier mécanique rétroéclairé pour gamers et développeurs.', 499.00, 20),
('Casque Bluetooth', 'casque-bluetooth', 'Casque audio Bluetooth avec réduction de bruit.', 799.00, 15),
('Écran 24 pouces', 'ecran-24-pouces', 'Écran Full HD 24 pouces, dalle IPS, HDMI et VGA.', 1250.00, 10),
('Disque dur externe 1 To', 'disque-dur-externe-1to', 'Disque dur externe portable 1 To USB 3.0.', 650.00, 25),
('Webcam HD', 'webcam-hd', 'Webcam Full HD 1080p avec micro intégré.', 299.00, 40),
('Hub USB 4 ports', 'hub-usb-4-ports', 'Hub USB 3.0 4 ports compact et léger.', 119.00, 60);