-- bdd wakdo (recopie depuis bloc2-backend/database.sql pour quelle soit init au lancement)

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


-- catalogue produits (66 articles, IDs alignes avec le JSON cote borne)
INSERT INTO produits (id, nom, prix, image, categorie_id, disponible) VALUES
,  (1, 'Menu Le 280', 8.8, '/data/images/menus/menu-280.png', 1, 1)
  (2, 'Menu Big Tasty', 10.6, '/data/images/menus/menu-big-tasty.png', 1, 1)
  (3, 'Menu Big Tasty Bacon', 10.9, '/data/images/menus/menu-big-tasty-bacon.png', 1, 1)
  (4, 'Menu Big Mac', 8.0, '/data/images/menus/menu-big-mac.png', 1, 1)
  (5, 'Menu CBO', 10.9, '/data/images/menus/menu-cbo.png', 1, 1)
  (6, 'Menu MC Chicken', 9.3, '/data/images/menus/menu-mc-chicken.png', 1, 1)
  (7, 'Menu MC Crispy', 7.2, '/data/images/menus/menu-mc-crispy.png', 1, 1)
  (8, 'Menu MC Fish', 7.2, '/data/images/menus/menu-mc-fish.png', 1, 1)
  (9, 'Menu Royal Bacon', 7.05, '/data/images/menus/menu-royal-bacon.png', 1, 1)
  (10, 'Menu Royal Cheese', 6.4, '/data/images/menus/menu-royal-cheese.png', 1, 1)
  (11, 'Menu Royal Deluxe', 7.4, '/data/images/menus/menu-royal-deluxe.png', 1, 1)
  (12, 'Menu Signature BBQ Beef', 13.5, '/data/images/menus/menu-signature-bbq-2v.png', 1, 1)
  (13, 'Menu Signature Beef BBQ', 11.9, '/data/images/menus/menu-signature-beef.png', 1, 1)
  (14, 'Le 280', 6.8, '/data/images/burgers/280.png', 2, 1)
  (15, 'Big Tasty', 8.6, '/data/images/burgers/big-tasty.png', 2, 1)
  (16, 'Big Tasty Bacon', 8.9, '/data/images/burgers/big-tasty-bacon.png', 2, 1)
  (17, 'Big Mac', 6.0, '/data/images/burgers/big-mac.png', 2, 1)
  (18, 'CBO', 8.9, '/data/images/burgers/cbo.png', 2, 1)
  (19, 'MC Chicken', 7.3, '/data/images/burgers/mc-chicken.png', 2, 1)
  (20, 'MC Crispy', 5.3, '/data/images/burgers/mc-crispy.png', 2, 1)
  (21, 'MC Fish', 4.85, '/data/images/burgers/mc-fish.png', 2, 1)
  (22, 'Royal Bacon', 5.1, '/data/images/burgers/royal-bacon.png', 2, 1)
  (23, 'Royal Cheese', 4.4, '/data/images/burgers/royal-cheese.png', 2, 1)
  (24, 'Royal Deluxe', 5.4, '/data/images/burgers/royal-deluxe.png', 2, 1)
  (25, 'Signature BBQ Beef 2 viandes', 11.4, '/data/images/burgers/signature-bbq-2v.png', 2, 1)
  (26, 'Signature Beef BBQ', 10.3, '/data/images/burgers/signature-beef.png', 2, 1)
  (27, 'Coca Cola', 1.9, '/data/images/boissons/coca.png', 4, 1)
  (28, 'Coca Sans Sucres', 1.9, '/data/images/boissons/coca-zero.png', 4, 1)
  (29, 'Eau', 1.0, '/data/images/boissons/eau.png', 4, 1)
  (30, 'Fanta Orange', 1.9, '/data/images/boissons/fanta.png', 4, 1)
  (31, 'Ice Tea Pêche', 1.9, '/data/images/boissons/ice-tea-peche.png', 4, 1)
  (32, 'Ice Tea Citron', 1.9, '/data/images/boissons/ice-tea-citron.png', 4, 1)
  (33, 'Jus d''Orange', 2.1, '/data/images/boissons/jus-orange.png', 4, 1)
  (34, 'Jus de Pommes Bio', 2.3, '/data/images/boissons/jus-pommes.png', 4, 1)
  (35, 'Petite Frite', 1.45, '/data/images/frites/petite-frite.png', 3, 1)
  (36, 'Moyenne Frite', 2.75, '/data/images/frites/moyenne-frite.png', 3, 1)
  (37, 'Grande Frite', 3.5, '/data/images/frites/grande-frite.png', 3, 1)
  (38, 'Potatoes', 2.15, '/data/images/frites/potatoes.png', 3, 1)
  (39, 'Grande Potatoes', 3.4, '/data/images/frites/grandes-potatoes.png', 3, 1)
  (40, 'Cheeseburger', 2.6, '/data/images/encas/cheeseburger.png', 8, 1)
  (41, 'Croc MCdo', 3.2, '/data/images/encas/croc-mcdo.png', 8, 1)
  (42, 'Nuggets x4', 4.2, '/data/images/encas/nuggets-4.png', 8, 1)
  (43, 'Nuggets x20', 13.0, '/data/images/encas/nuggets-20.png', 8, 1)
  (44, 'Brownie', 2.6, '/data/images/desserts/brownie.png', 6, 1)
  (45, 'Cheesecake Chocolat M&M''s', 3.1, '/data/images/desserts/cheesecake-choco.png', 6, 1)
  (46, 'Cheesecake Fraise', 3.1, '/data/images/desserts/cheesecake-fraise.png', 6, 1)
  (47, 'Cookie', 3.2, '/data/images/desserts/cookie.png', 6, 1)
  (48, 'Donut', 2.6, '/data/images/desserts/donut.png', 6, 1)
  (49, 'Macarons', 2.7, '/data/images/desserts/macarons.png', 6, 1)
  (50, 'MC Fleury', 4.4, '/data/images/desserts/mc-fleury.png', 6, 1)
  (51, 'Muffin', 3.6, '/data/images/desserts/muffin.png', 6, 1)
  (52, 'Sunday', 1.0, '/data/images/desserts/sunday.png', 6, 1)
  (53, 'Classic Barbecue', 0.7, '/data/images/sauces/sauce-bbq.png', 7, 1)
  (54, 'Classic Moutarde', 0.7, '/data/images/sauces/sauce-moutarde.png', 7, 1)
  (55, 'Creamy Deluxe', 0.7, '/data/images/sauces/sauce-creamy.png', 7, 1)
  (56, 'Ketchup', 0.7, '/data/images/sauces/sauce-ketchup.png', 7, 1)
  (57, 'Chinoise', 0.7, '/data/images/sauces/sauce-chinoise.png', 7, 1)
  (58, 'Curry', 0.7, '/data/images/sauces/sauce-curry.png', 7, 1)
  (59, 'Pommes Frites', 0.7, '/data/images/sauces/sauce-pommes-frites.png', 7, 1)
  (60, 'Petite Salade', 3.3, '/data/images/salades/petite-salade.png', 5, 1)
  (61, 'Cesar Classic', 8.8, '/data/images/salades/cesar.png', 5, 1)
  (62, 'Italienne Mozza', 8.8, '/data/images/salades/italienne-mozza.png', 5, 1)
  (63, 'MC Wrap Chèvre', 3.1, '/data/images/wraps/wrap-chevre.png', 9, 1)
  (64, 'MC Wrap Poulet Bacon', 3.3, '/data/images/wraps/wrap-poulet-bacon.png', 9, 1)
  (65, 'P''tit Wrap Chèvre', 2.6, '/data/images/wraps/ptit-wrap-chevre.png', 9, 1)
  (66, 'P''tit Wrap Ranch', 2.6, '/data/images/wraps/ptit-wrap-ranch.png', 9, 1)
;
