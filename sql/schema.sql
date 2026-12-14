-- Base de données de la boutique
DROP DATABASE IF EXISTS boutique;
CREATE DATABASE boutique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boutique;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    est_admin TINYINT(1) NOT NULL DEFAULT 0,
    cree_le DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    cree_le DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE commande_lignes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);

-- Compte admin de test : admin@boutique.test / admin123
INSERT INTO utilisateurs (nom, email, mot_de_passe, est_admin) VALUES
('Admin', 'admin@boutique.test', '$2y$10$qFZu0w0eKFUyS2Ql9joVdO4w2OwGndJkCG1Kq5w068X4dEW4qa73W', 1);

INSERT INTO categories (nom) VALUES ('Vêtements'), ('Accessoires'), ('Maison'), ('Papeterie');

-- Les images sont générées par img.php (emoji + couleur de fond)
INSERT INTO produits (categorie_id, nom, description, prix, stock, image) VALUES
(1, 'T-shirt basique', 'T-shirt 100% coton, coupe droite.', 19.90, 50, 'img.php?e=👕&c=dceee7'),
(1, 'Sweat à capuche', 'Sweat chaud et confortable.', 49.90, 20, 'img.php?e=🧥&c=f6e3d7'),
(2, 'Casquette', 'Casquette réglable brodée.', 24.00, 35, 'img.php?e=🧢&c=dde6f3'),
(2, 'Sac en toile', 'Tote bag robuste pour tous les jours.', 15.00, 60, 'img.php?e=👜&c=f3ead9'),
(3, 'Mug céramique', 'Mug 350 ml, passe au lave-vaisselle.', 12.50, 80, 'img.php?e=☕&c=f3ead9'),
(3, 'Bougie parfumée', 'Bougie à la cire de soja, 40h.', 22.00, 25, 'img.php?e=🕯️&c=f6e3d7'),
(1, 'Jean droit', 'Jean en denim brut, coupe droite intemporelle.', 59.00, 15, 'img.php?e=👖&c=dde6f3'),
(1, 'Robe d''été', 'Robe légère en lin, idéale pour les beaux jours.', 39.90, 12, 'img.php?e=👗&c=f9e0ea'),
(1, 'Écharpe en laine', 'Écharpe douce en laine mérinos.', 29.00, 4, 'img.php?e=🧣&c=f6dcd5'),
(1, 'Baskets blanches', 'Baskets en cuir blanc, semelle confortable.', 79.00, 18, 'img.php?e=👟&c=ecebe8'),
(2, 'Lunettes de soleil', 'Monture en acétate, verres polarisés.', 45.00, 22, 'img.php?e=🕶️&c=e3e0f2'),
(2, 'Montre minimaliste', 'Cadran épuré, bracelet en cuir.', 89.00, 3, 'img.php?e=⌚&c=ecebe8'),
(2, 'Sac à dos', 'Sac à dos 20 L avec poche ordinateur.', 55.00, 14, 'img.php?e=🎒&c=dceee7'),
(3, 'Plante en pot', 'Petite plante verte facile d''entretien.', 18.00, 30, 'img.php?e=🪴&c=dceee7'),
(3, 'Coussin déco', 'Coussin 45×45 cm, housse en coton.', 25.00, 20, 'img.php?e=🛋️&c=e3e0f2'),
(3, 'Plaid douillet', 'Plaid tout doux pour le canapé.', 35.00, 2, 'img.php?e=🧶&c=f9e0ea'),
(4, 'Carnet de notes', 'Carnet A5, 192 pages pointillées.', 9.90, 100, 'img.php?e=📓&c=dde6f3'),
(4, 'Stylo plume', 'Stylo plume en métal brossé.', 27.00, 16, 'img.php?e=🖋️&c=ecebe8'),
(4, 'Agenda 2027', 'Agenda semainier, couverture rigide.', 16.50, 40, 'img.php?e=📅&c=f6dcd5'),
(4, 'Crayons de couleur', 'Boîte de 24 crayons de couleur.', 12.00, 45, 'img.php?e=🖍️&c=f3ead9');
