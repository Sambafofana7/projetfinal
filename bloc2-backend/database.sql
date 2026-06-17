-- bdd wakdo

CREATE DATABASE IF NOT EXISTS wakdo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wakdo;

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    position INT DEFAULT 0
);

CREATE TABLE produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(6,2) NOT NULL,
    image VARCHAR(200),
    categorie_id INT NOT NULL,
    disponible TINYINT(1) DEFAULT 1,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(80) NOT NULL,
    prenom VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'preparation', 'accueil') NOT NULL DEFAULT 'accueil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_client INT NOT NULL,
    type_commande ENUM('sur_place', 'emporter') NOT NULL,
    total DECIMAL(8,2) NOT NULL,
    statut ENUM('en_attente', 'preparee', 'livree') NOT NULL DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE lignes_commande (
    id INT PRIMARY KEY AUTO_INCREMENT,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(6,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id),
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);

-- cat
INSERT INTO categories (nom, slug, position) VALUES
('Menus', 'menus', 1),
('Burgers', 'burgers', 2),
('Frites', 'frites', 3),
('Boissons', 'boissons', 4),
('Salades', 'salades', 5),
('Desserts', 'desserts', 6),
('Sauces', 'sauces', 7),
('Encas', 'encas', 8),
('Wraps', 'wraps', 9);

-- users de test (mdp : password)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'Wakdo', 'admin@wakdo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Martin', 'Julie', 'prep@wakdo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'preparation'),
('Durand', 'Marc', 'accueil@wakdo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'accueil');
