-- base wakdo_caisse - mendy
-- a importer : mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS wakdo_caisse
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE wakdo_caisse;

-- comptes du staff (3 roles)
CREATE TABLE IF NOT EXISTS salarie (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    matricule  VARCHAR(60) NOT NULL UNIQUE,
    secret     VARCHAR(255) NOT NULL,
    role       ENUM('admin','cuisine','comptoir') NOT NULL,
    cree_le    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- carte (les repas)
CREATE TABLE IF NOT EXISTS repas (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    designation VARCHAR(120) NOT NULL,
    famille    VARCHAR(40) NOT NULL,
    montant    DECIMAL(6,2) NOT NULL,
    photo      VARCHAR(255),
    dispo      TINYINT(1) NOT NULL DEFAULT 1,
    INDEX idx_repas_famille (famille)
) ENGINE=InnoDB;

-- demandes (commandes clients)
-- cycle : creation -> en_main -> au_bar -> distribuee
CREATE TABLE IF NOT EXISTS demande (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    appel        INT NOT NULL,
    style        ENUM('sur_place','emporter') NOT NULL DEFAULT 'sur_place',
    montant_du   DECIMAL(7,2) NOT NULL,
    progres      ENUM('creation','en_main','au_bar','distribuee') NOT NULL DEFAULT 'creation',
    debutee_le   DATETIME DEFAULT CURRENT_TIMESTAMP,
    finie_le     DATETIME DEFAULT NULL,
    INDEX idx_demande_progres (progres)
) ENGINE=InnoDB;

-- lignes de detail
CREATE TABLE IF NOT EXISTS demande_ligne (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    demande_id  INT NOT NULL,
    designation VARCHAR(255) NOT NULL,
    montant     DECIMAL(6,2) NOT NULL,
    quantite    INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_ligne_demande FOREIGN KEY (demande_id) REFERENCES demande(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3 comptes seed (mdp wakdo123)
INSERT INTO salarie (matricule, secret, role) VALUES
    ('admin',    '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'admin'),
    ('cuisine',  '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'cuisine'),
    ('comptoir', '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'comptoir');

-- echantillon de la carte
INSERT INTO repas (designation, famille, montant, photo) VALUES
    ('Menu Le 280',     'menus',    8.80,  '/burgers/280.png'),
    ('Menu Big Tasty',  'menus',    10.60, '/burgers/BIG_TASTY_1_VIANDE.png'),
    ('Le 280',          'burgers',  6.80,  '/burgers/280.png'),
    ('Moyenne Frite',   'frites',   2.75,  '/frites/MOYENNE_FRITE.png'),
    ('Grande Frite',    'frites',   3.50,  '/frites/GRANDE_FRITE.png'),
    ('Coca Cola',       'boissons', 1.90,  '/boissons/coca-cola.png'),
    ('Eau minerale',    'boissons', 1.00,  '/boissons/eau.png'),
    ('Classic Barbecue','sauces',   0.70,  '/sauces/classic-barbecue.png'),
    ('Ketchup',         'sauces',   0.70,  '/sauces/ketchup.png');
