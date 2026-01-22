-- SCRIPT D'INSTALLATION COMPLET - RESTOLOGIA
-- Ce fichier contient TOUTE la base de données (Structure + Données)
-- À remettre à votre binôme pour l'installation.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0; -- Désactiver vérif clés étrangères pour l'import

-- 1. CRÉATION DE LA BASE DE DONNÉES
CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_db;

-- 2. NETTOYAGE (Si importé sur une base existante)
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS ingredients;
DROP TABLE IF EXISTS plats;
DROP TABLE IF EXISTS tables;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS fournisseurs;
DROP TABLE IF EXISTS users;

-- 3. CRÉATION DES TABLES

-- Utilisateurs (Avec colonnes complètes)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Stocké en clair pour le projet pédagogique
    role ENUM('admin', 'chef', 'serveur') NOT NULL,
    nom_complet VARCHAR(100) DEFAULT NULL
);

-- Catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    couleur VARCHAR(7) DEFAULT '#2c5282'
);

-- Tables du restaurant
CREATE TABLE tables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero INT NOT NULL UNIQUE,
    places INT NOT NULL
);

-- Plats (Menu)
CREATE TABLE plats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    categorie VARCHAR(50), -- Ancienne colonne texte (gardée pour compatibilité)
    categorie_id INT,      -- Nouvelle colonne lien
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

-- Commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    plat_id INT NOT NULL,
    quantite INT DEFAULT 1,
    statut ENUM('en_attente', 'servi', 'paye') DEFAULT 'en_attente',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    groupe INT DEFAULT NULL, -- Pour lier plusieurs commandes d'une même table
    FOREIGN KEY (table_id) REFERENCES tables(id),
    FOREIGN KEY (plat_id) REFERENCES plats(id)
);

-- Fournisseurs
CREATE TABLE fournisseurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    email VARCHAR(100)
);

-- Ingrédients (Stocks)
CREATE TABLE ingredients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    quantite_stock FLOAT NOT NULL DEFAULT 0,
    unite VARCHAR(20) NOT NULL, -- kg, l, pièces
    fournisseur_id INT,
    FOREIGN KEY (fournisseur_id) REFERENCES fournisseurs(id)
);

-- 4. INSERTION DES DONNÉES

-- Utilisateurs
INSERT INTO users (username, password, role, nom_complet) VALUES 
('admin', 'admin123', 'admin', 'Si Mohamed (Gérant)'),
('chef', 'chef123', 'chef', 'Chef Khadija'),
('serveur', 'serv123', 'serveur', 'Omar (Serveur)');

-- Catégories
INSERT INTO categories (id, nom, couleur) VALUES 
(1, 'Entrées', '#48bb78'),
(2, 'Plats Marocains', '#c53030'),
(3, 'Cuisine Internationale', '#2b6cb0'),
(4, 'Desserts', '#ed8936'),
(5, 'Boissons', '#4299e1');

-- Tables
INSERT INTO tables (id, numero, places) VALUES 
(1, 1, 2), (2, 2, 2), (3, 3, 4), (4, 4, 4), (5, 5, 4), 
(6, 6, 6), (7, 7, 6), (8, 8, 8), (9, 10, 2), (10, 11, 4);

-- Plats (Menu Marocain et International)
INSERT INTO plats (id, nom, description, prix, categorie, categorie_id) VALUES
(1, 'Salade Marocaine', 'Tomates, oignons, poivrons grillés, huile d\'olive', 25.00, 'Entrée', 1),
(2, 'Harira', 'Soupe traditionnelle aux pois chiches et lentilles', 30.00, 'Entrée', 1),
(3, 'Briouates Fromage', 'Triangles croustillants farcis au fromage frais', 35.00, 'Entrée', 1),
(4, 'Zaalouk', 'Caviar d\'aubergines aux épices marocaines', 25.00, 'Entrée', 1),
(5, 'Tajine de Poulet', 'Poulet citron confit et olives', 70.00, 'Plat', 2),
(6, 'Tajine de Viande', 'Viande de boeuf aux pruneaux et amandes', 90.00, 'Plat', 2),
(7, 'Couscous Royal', 'Semoule fine, 7 légumes, poulet, viande, merguez', 110.00, 'Plat', 2),
(8, 'Pastilla Poulet', 'Feilleté sucré-salé au poulet et amandes', 85.00, 'Plat', 2),
(9, 'Seffa Medfouna', 'Vermicelles sucrés au poulet et cannelle', 80.00, 'Plat', 2),
(10, 'Rfissa', 'Plat traditionnel au poulet beldi et lentilles', 95.00, 'Plat', 2),
(11, 'Pizza Margherita', 'Sauce tomate, mozzarella, basilic', 50.00, 'Plat', 3),
(12, 'Pizza Fruits de Mer', 'Crevettes, calamars, fromage, origan', 75.00, 'Plat', 3),
(13, 'Burger Restologia', 'Boeuf haché pur, cheddar, oignons caramélisés, frites', 65.00, 'Plat', 3),
(14, 'Pâtes Carbonara', 'Crème fraîche, dinde fumée, parmesan', 60.00, 'Plat', 3),
(15, 'Filet de Boeuf', 'Accompagné de légumes sautés et sauce poivre', 140.00, 'Plat', 3),
(16, 'Orange à la Cannelle', 'Tranches d\'oranges fraiches saupoudrées de cannelle', 20.00, 'Dessert', 4),
(17, 'Salade de Fruits', 'Fruits de saison frais', 30.00, 'Dessert', 4),
(18, 'Fondant au Chocolat', 'Coeur coulant, boule vanille', 45.00, 'Dessert', 4),
(19, 'Thé Gourmand', 'Thé à la menthe avec assortiment de pâtisseries', 40.00, 'Dessert', 4),
(20, 'Thé à la Menthe', 'Thé vert Gunpowder, menthe fraiche', 15.00, 'Boisson', 5),
(21, 'Jus d\'Orange', 'Pressé minute', 20.00, 'Boisson', 5),
(22, 'Jus d\'Avocat', 'Avocat, lait, fruits secs', 35.00, 'Boisson', 5),
(23, 'Eau Minérale', '1.5L', 10.00, 'Boisson', 5),
(24, 'Soda', 'Coca, Sprite, Fanta', 15.00, 'Boisson', 5);

-- Fournisseurs
INSERT INTO fournisseurs (id, nom, telephone, email) VALUES
(1, 'Marché Central', '0522000000', 'contact@marche-central.ma'),
(2, 'Boucherie Atlas', '0661000000', 'boucherie@atlas.ma'),
(3, 'Épices du Souss', '0662000000', 'epices@souss.ma');

-- Ingrédients
INSERT INTO ingredients (nom, quantite_stock, unite, fournisseur_id) VALUES
('Tomates', 50.00, 'kg', 1),
('Oignons', 40.00, 'kg', 1),
('Poulet', 30.00, 'kg', 2),
('Viande Boeuf', 25.00, 'kg', 2),
('Semoule', 20.00, 'kg', 1),
('Huile d\'Olive', 10.00, 'L', 3),
('Pruneaux', 5.00, 'kg', 3),
('Amandes', 3.00, 'kg', 3);

-- Historique Commandes (Hier)
INSERT INTO commandes (table_id, plat_id, quantite, statut, date_creation, groupe) VALUES
(4, 7, 2, 'paye', DATE_SUB(NOW(), INTERVAL 1 DAY), 1), -- Couscous
(4, 5, 1, 'paye', DATE_SUB(NOW(), INTERVAL 1 DAY), 1), -- Tajine
(4, 11, 1, 'paye', DATE_SUB(NOW(), INTERVAL 1 DAY), 1), -- Pizza
(4, 20, 1, 'paye', DATE_SUB(NOW(), INTERVAL 1 DAY), 1), -- Thé
(4, 24, 2, 'paye', DATE_SUB(NOW(), INTERVAL 1 DAY), 1), -- Soda
(2, 6, 1, 'paye', DATE_SUB(NOW(), INTERVAL 1 DAY), 1),
(2, 8, 1, 'paye', DATE_SUB(NOW(), INTERVAL 1 DAY), 1);

-- Historique Commandes (Aujourd'hui)
INSERT INTO commandes (table_id, plat_id, quantite, statut, date_creation, groupe) VALUES
(8, 7, 4, 'paye', DATE_SUB(NOW(), INTERVAL 4 HOUR), 1), -- Couscous
(8, 10, 2, 'paye', DATE_SUB(NOW(), INTERVAL 4 HOUR), 1), -- Rfissa
(8, 2, 6, 'paye', DATE_SUB(NOW(), INTERVAL 5 HOUR), 1), -- Harira
(8, 20, 8, 'paye', DATE_SUB(NOW(), INTERVAL 3 HOUR), 1), -- Thé
(6, 15, 2, 'en_attente', NOW(), 1), -- Boeuf (En cuisine)
(1, 11, 2, 'servi', DATE_SUB(NOW(), INTERVAL 20 MINUTE), 1); -- Pizza (Servie)

SET FOREIGN_KEY_CHECKS = 1;
-- Table des pointages
CREATE TABLE IF NOT EXISTS pointages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date_pointage DATE NOT NULL,
    heure_entree TIME DEFAULT NULL,
    heure_sortie TIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 2. Mise à jour des statuts des tables

ALTER TABLE `tables`
ADD COLUMN  statut 
ENUM('vide', 'occupee', 'reservee') 
DEFAULT 'vide';


-- 3. Mise à jour des statuts des commandes pour le cuisinier
ALTER TABLE commandes MODIFY COLUMN statut ENUM('en_attente', 'en_preparation', 'pret', 'servi', 'paye') DEFAULT 'en_attente';
ALTER TABLE ingredients ADD COLUMN stock_alerte FLOAT NOT NULL DEFAULT 5.0;